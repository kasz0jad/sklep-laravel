<?php

/*
 * PLIK: app/Models/OrderItem.php
 *
 * ZAWIERA:
 *   - Tabela order_items: pozycja zamówienia (kopia nazwy i ceny z chwili zakupu + ilość)
 *   - #[Fillable] = pola pozycji zapisywalne masowo
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Tworzenie pozycji: app/Http/Controllers/OrderController.php (store, pętla po produktach)
 *   - Odczyt: relacja items() w app/Models/Order.php
 *   - Kolumny: migracja create_order_items_table
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

// to tylko lista
#[Fillable(['order_id', 'product_id', 'product_name', 'price', 'quantity'])]
class OrderItem extends Model
{
    //
}