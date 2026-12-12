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
        $cart = session('cart', []);
        $products = Product::whereIn('id', array_keys($cart))->get();

        $items = $products->map(fn ($p) => [
            'product' => $p,
            'quantity' => $cart[$p->id],
            'subtotal' => $p->price * $cart[$p->id],
        ]);
        $total = $items->sum('subtotal');

        return view('cart.index', compact('items', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate(['quantity' => 'required|integer|min:1']);

        $cart = session('cart', []);
        $quantity = ($cart[$product->id] ?? 0) + (int) $request->quantity;

        if ($quantity > $product->stock) {
            return back()->withErrors(['quantity' => 'Brak wystarczającej ilości w magazynie.']);
        }

        $cart[$product->id] = $quantity;
        session(['cart' => $cart]);

        return back()->with('success', 'Dodano do koszyka.');
    }

    public function remove(Product $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return redirect()->route('cart.index');
    }
}