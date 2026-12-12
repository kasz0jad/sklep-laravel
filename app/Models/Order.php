<?php

/*
 * PLIK: app/Models/Order.php
 *
 * ZAWIERA:
 *   - Tabela orders: właściciel, suma, status, dane dostawy
 *   - Relacje: items() = pozycje zamówienia, user() = właściciel
 *   - #[Fillable] = pola zamówienia zapisywalne masowo
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Tworzenie zamówienia: app/Http/Controllers/OrderController.php (store)
 *   - Zmiana statusu i anulowanie: app/Http/Controllers/Admin/OrderController.php
 *   - Pozycje: app/Models/OrderItem.php
 *   - Kolumny: migracje create_orders_table, add_address_fields_to_orders_table, add_shipping_name_and_phone_to_orders_table
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

// pola zamówienia zapisywalne przez create()/update()
#[Fillable([
    'user_id', 'total', 'status',
    'shipping_name', 'shipping_phone', 'shipping_address',
    'shipping_street', 'shipping_house_number', 'shipping_postcode', 'shipping_city',
])]
class Order extends Model
{
    // jedno zamówienie ma wiele pozycji
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // zamówienie nalezy do jednego użytkownika
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}