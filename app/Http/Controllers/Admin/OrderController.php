<?php

/*
 * PLIK: app/Http/Controllers/Admin/OrderController.php
 *
 * ZAWIERA:
 *   - PANEL ZAMÓWIEŃ (admin): index() = wszystkie zamówienia, show() = szczegóły
 *   - EDYCJA ZAMÓWIENIA: edit() i update() (dane dostawy + status z listy STATUSES)
 *   - ANULOWANIE ('usunięcie'): destroy() = status 'anulowane', towar wraca do magazynu, rekord zostaje w bazie
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Widoki: resources/views/admin/orders/index, show, edit
 *   - Adresy: routes/web.php (Route::resource('orders', AdminOrderController...) w grupie role:admin)
 *   - Modele: app/Models/Order.php, Product.php (zwrot do magazynu)
 *   - Skąd biorą się zamówienia: app/Http/Controllers/OrderController.php (store)
 *   - Jak klient widzi status: resources/views/orders/index i show; kolory statusów: public/css/panel.css (.tag-*)
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    // lista statusów do wyboru w formularzu -> status 'anulowane' nadaje tylko usunięcie, a anulowanego zamówienia nie można już edytować
    public const STATUSES = ['nowe', 'w realizacji', 'wysłane', 'zrealizowane'];

    public function index()
    {
        // "Order::with('user')" dociąga razem z zamówieniem jego właściciela
        $orders = Order::with('user')->latest()->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load('items', 'user');
        return view('admin.orders.show', compact('order'));
    }

    public function edit(Order $order)
    {
        // anulowanego zamówienia nie wolno edytować
        if ($order->status === 'anulowane') {
            return redirect()->route('admin.orders.show', $order)
                ->withErrors(['order' => 'Anulowanego zamówienia nie można edytować.']);
        }

        return view('admin.orders.edit', [
            'order' => $order,
            'statuses' => self::STATUSES,
        ]);
    }

    public function update(Request $request, Order $order)
    {
        // to samo zabezpieczenie przy zapisie (ktoś mógłby wysłać formularz ręcznie)
        if ($order->status === 'anulowane') {
            return redirect()->route('admin.orders.show', $order)
                ->withErrors(['order' => 'Anulowanego zamówienia nie można edytować.']);
        }

        $data = $request->validate([
            'shipping_name' => ['required', 'string', 'max:255', 'regex:/^[\p{L}\s\-]+$/u'],
            'shipping_phone' => ['required', 'regex:/^\d{9}$/'],
            'shipping_street' => ['nullable', 'string', 'max:255', 'regex:/^[\p{L}0-9\s\.\-]+$/u'],
            'shipping_house_number' => ['required', 'regex:/^\d{1,4}[A-Za-z]?(\/\d{1,4}[A-Za-z]?)?$/'],
            'shipping_postcode' => ['required', 'regex:/^\d{2}-\d{3}$/', 'not_in:00-000'],
            'shipping_city' => ['required', 'string', 'max:100', 'regex:/^[\p{L}\s\.\-]+$/u'],
            // status tylko z listy STATUSES
            'status' => ['required', Rule::in(self::STATUSES)],
        ]);

        // zapisuje dane dostawy i status
        $order->update($data);

        return redirect()->route('admin.orders.show', $order)->with('success', 'Zamówienie zostało zmienione.');
    }

    // "Usunięcie" = anulowanie: zamówienie zostaje w bazie, towar wraca do magazynu
    public function destroy(Order $order)
    {
        // transakcja: albo towar wróci do magazynu I status się zmieni, albo nic
        $cancelled = DB::transaction(function () use ($order) {
            // lockForUpdate blokuje zamówienie w transakcji
            $order = Order::whereKey($order->id)->lockForUpdate()->first();

            // jeżeli jest już anulowane - nic nie robi
            if ($order->status === 'anulowane') {
                return false;
            }

            // dla każdej pozycji oddaje towar do magazynu
            foreach ($order->items as $item) {
                if ($item->product_id) {
                    Product::where('id', $item->product_id)->increment('stock', $item->quantity);
                }
            }

            // ustawia status anulowane -> rekord zostaje w bazie a klient widzi swoje zamówienie jako anulowane
            $order->update(['status' => 'anulowane']);

            return true;
        });

        if (! $cancelled) {
            return back()->withErrors(['order' => 'To zamówienie jest już anulowane.']);
        }

        return redirect()->route('admin.orders.index')->with('success', 'Zamówienie zostało anulowane.');
    }
}