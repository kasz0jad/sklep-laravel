<?php

/*
 * PLIK: app/Http/Controllers/CartController.php
 *
 * ZAWIERA:
 *   - KOSZYK w sesji [id_produktu => ilość]: index() = podgląd i suma
 *   - DODANIE DO KOSZYKA: add() (z kontrolą stanu magazynu)
 *   - USUNIĘCIE Z KOSZYKA: remove()
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Widok koszyka: resources/views/cart/index.blade.php
 *   - Przycisk 'Dodaj do koszyka': resources/views/products/shop.blade.php (trasa cart.add)
 *   - Licznik koszyka w nagłówku: resources/views/layouts/app.blade.php
 *   - Adresy: routes/web.php (/koszyk...)
 *   - Dalszy ciąg (złożenie zamówienia, czyszczenie koszyka): app/Http/Controllers/OrderController.php (checkout, store)
 */

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        // koszyk = tablica [id_produktu => ilość] zapisana w SESJI (nie w bazie, działa też dla gościa)
        $cart = session('cart', []);
        // jednym zapytaniem pobiera z bazy tylko produkty z koszyka
        $products = Product::whereIn('id', array_keys($cart))->get();

        $items = $products->map(fn ($p) => [
            'product' => $p,
            'quantity' => $cart[$p->id],
            'subtotal' => $p->price * $cart[$p->id],
        ]);
        // suma całego koszyka
        $total = $items->sum('subtotal');

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        // ilość musi być liczbą całkowitą, co najmniej 1
        $request->validate(['quantity' => 'required|integer|min:1']);

        $cart = session('cart', []);
        // ile już jest w koszyku (albo 0) + ile dodajemy teraz
        $quantity = ($cart[$product->id] ?? 0) + (int) $request->quantity;

        // nie pozwala włożyć więcej, niż jest w magazynie
        if ($quantity > $product->stock) {
            return back()->withErrors(['quantity' => 'Brak wystarczającej ilości w magazynie.']);
        }

        $cart[$product->id] = $quantity;
        // WAŻNE: zapis z powrotem do sesji - bez tej linii zmiana koszyka by przepadła
        session(['cart' => $cart]);

        return back()->with('success', 'Dodano do koszyka.');
    }

    public function remove(Product $product)
    {
        $cart = session('cart', []);
        // usuwa jeden produkt z tablicy koszyka
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return redirect()->route('cart.index');
    }
}