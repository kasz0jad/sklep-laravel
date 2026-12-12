<?php

/*
 * PLIK: app/Models/Product.php
 *
 * ZAWIERA:
 *   - Tabela products
 *   - CATEGORIES = jedna lista kategorii sklepu (walidacja, formularz i menu z niej korzystają)
 *   - #[Fillable] = pola produktu zapisywalne masowo
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - CRUD i sklep: app/Http/Controllers/ProductController.php
 *   - Select kategorii: resources/views/products/_form.blade.php; menu kategorii: resources/views/layouts/app.blade.php
 *   - Zmniejszanie magazynu przy zamówieniu: app/Http/Controllers/OrderController.php (store)
 *   - Kolumny: migracje create_products_table i add_image_and_category_to_products_table
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'description', 'price', 'stock', 'image', 'category'])]
class Product extends Model
{
    public const CATEGORIES = ['Kobieta', 'Mężczyzna', 'Dzieci', 'Dom', 'Akcesoria'];
}
