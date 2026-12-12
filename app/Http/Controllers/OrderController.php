<?php

/*
 * PLIK: app/Http/Controllers/OrderController.php
 *
 * ZAWIERA:
 *   - ZAMÓWIENIA KLIENTA: index() = lista swoich zamówień, show() = podgląd (tylko własnego, inaczej 403)
 *   - KASA: checkout() = podsumowanie koszyka i formularz adresu (dostępne też dla gości)
 *   - SKŁADANIE ZAMÓWIENIA: store() = walidacja adresu (regex), transakcja, kontrola i zmniejszenie magazynu, status 'nowe' (starsze 'nowe' -> 'w realizacji'), opcjonalny zapis adresu do konta
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Widoki: resources/views/orders/checkout.blade.php, index.blade.php, show.blade.php
 *   - Koszyk (źródło danych): app/Http/Controllers/CartController.php (sesja 'cart')
 *   - Modele: app/Models/Order.php, OrderItem.php, Product.php (magazyn), User.php (zapis adresu)
 *   - Kolumny: migracje create_orders_table, create_order_items_table, add_address_fields_to_orders_table, add_shipping_name_and_phone_to_orders_table
 *   - Adresy: routes/web.php (/kasa publiczna; /zamowienia tylko role:klient)
 *   - Zamówienia od strony admina (podgląd, zmiana statusu, anulowanie): app/Http/Controllers/Admin/OrderController.php
 */

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class OrderController extends Controller
{
    public function index()
    {
        // Pobiera zamówienia tylko zalogowanego użytkownika
        $orders = Order::where('user_id', auth()->id())->latest()->get();
        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        // Blokada - jeśli zamówienie nie jest użytkownika (nr zamówienia w adresie) -> daje error 403
        abort_unless($order->user_id === auth()->id(), 403);

        // dociąga pozycje zamówienia (relacja items() w modelu Order)
        $order->load('items');
        return view('orders.show', compact('order'));
    }

    // Kasa: dostępna także dla gości (gość zobaczy wybór logowania)
    public function checkout()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Koszyk jest pusty.']);
        }

        $products = Product::whereIn('id', array_keys($cart))->get();
        $items = $products->map(fn ($p) => [
            'product' => $p,
            'quantity' => $cart[$p->id],
            'subtotal' => $p->price * $cart[$p->id],
        ]);
        $total = $items->sum('subtotal');

        // gość po zalogowaniu lub rejestracji wróci do kasy
        if (! auth()->check()) {
            session(['url.intended' => route('checkout')]);
        }

        return view('orders.checkout', compact('items', 'total'));
    }

    public function store(Request $request)
    {
        // reguły adresu dostawy; te same wzorce (regex) są w ProfileController i Admin/OrderController
        $shipping = $request->validate([
            // imie i nazwisko - litery (także polskie), spacje, myślnik
            'shipping_name' => ['required', 'string', 'max:255', 'regex:/^[\p{L}\s\-]+$/u'],
            // telefon - dokładnie 9 cyfr (dodać /^(\+48)?\d{9}$/ jeśli ma byc również kierunkowy)
            'shipping_phone' => ['required', 'regex:/^\d{9}$/'],
            'shipping_street' => ['nullable', 'string', 'max:255', 'regex:/^[\p{L}0-9\s\.\-]+$/u'],
            // numer domu - cyfry + litery + ukośnik, np. 12, 12A, 12/5
            'shipping_house_number' => ['required', 'regex:/^\d{1,4}[A-Za-z]?(\/\d{1,4}[A-Za-z]?)?$/'],
            // kod pocztowy - format 00-000 ale nie samo '00-000'
            'shipping_postcode' => ['required', 'regex:/^\d{2}-\d{3}$/', 'not_in:00-000'],
            // miasto - litery, spacje, kropka, myślnik
            'shipping_city' => ['required', 'string', 'max:100', 'regex:/^[\p{L}\s\.\-]+$/u'],
            'save_address' => ['nullable', 'boolean'],
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->withErrors(['cart' => 'Koszyk jest pusty.']);
        }

        try {
            // zasada "wszystko albo nic" -> jeżeli poleci wyjątek, baza cofa wszystkie zmiany (cały wątek! (aż do catch))
            $order = DB::transaction(function () use ($cart, $shipping) {
                // lockForUpdate blokuje wiersze produktów na czas transakcji, gdyby np. dwie osoby upowały ostatnią sztukę
                $products = Product::whereIn('id', array_keys($cart))->lockForUpdate()->get();

                if ($products->isEmpty()) {
                    throw new RuntimeException('Koszyk jest pusty.');
                }

                // suma liczona z AKTUALNYCH cen z bazy (nie ufamy danym z przeglądarki)
                $total = 0;
                foreach ($products as $p) {
                    if ($cart[$p->id] > $p->stock) {
                        // jeżeli ktoś chce więcej, niż jest na magazynie - wyjątek cofa transakcję, a catch wraca do koszyka z komunikatem
                        throw new RuntimeException("Brak wystarczającej ilości: {$p->name}");
                    }
                    $total += $p->price * $cart[$p->id];
                }

                // poprzednie zamówienia tego klienta przestają być "nowe"
                Order::where('user_id', auth()->id())
                    ->where('status', 'nowe')
                    ->update(['status' => 'w realizacji']);

                // zamówienie ze statusem 'nowe' i adresem dostawy
                $order = Order::create([
                    'user_id' => auth()->id(),
                    'total' => $total,
                    'status' => 'nowe',
                    'shipping_name' => $shipping['shipping_name'],
                    'shipping_phone' => $shipping['shipping_phone'],
                    'shipping_street' => $shipping['shipping_street'] ?? null,
                    'shipping_house_number' => $shipping['shipping_house_number'],
                    'shipping_postcode' => $shipping['shipping_postcode'],
                    'shipping_city' => $shipping['shipping_city'],
                ]);

                // pętla dla każdego produktu tworzy OrderItem i zmniejsza stan magazynu
                foreach ($products as $p) {
                    $qty = $cart[$p->id];
                    // pozycja zamówienia: kopiujemy nazwę i cenę, żeby późniejsza zmiana produktu nie zmieniła starych zamówień
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $p->id,
                        'product_name' => $p->name,
                        'price' => $p->price,
                        'quantity' => $qty,
                    ]);
                    // zmniejsza stan magazynu o zamówioną ilość
                    $p->decrement('stock', $qty);
                }

                return $order;
            });
        // tu trafiają błędy zgłoszone przez throw w transakcji (transakcja jest już cofnięta)
        } catch (RuntimeException $e) {
            return redirect()->route('cart.index')->withErrors(['cart' => $e->getMessage()]);
        }

        // jeżeli zaznaczona opcja save_address -> adres zapisuje sięteż w koncie użytkownika
       if ($request->boolean('save_address')) {
            $request->user()->update([
                'phone' => $shipping['shipping_phone'],
                'street' => $shipping['shipping_street'] ?? null,
                'house_number' => $shipping['shipping_house_number'],
                'postcode' => $shipping['shipping_postcode'],
                'city' => $shipping['shipping_city'],
            ]);
        }

        // czyści koszyk sesji i przekierowuje do podglądu zamówienia
        session()->forget('cart');

        return redirect()->route('orders.show', $order)->with('success', 'Zamówienie zostało złożone.');
    }
}