<?php

/*
 * PLIK: database/migrations/2026_11_14_132153_add_image_and_category_to_products_table.php
 *
 * ZAWIERA:
 *   - Dodanie products.image (zdjęcie) i products.category
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Model: app/Models/Product.php
 *   - Użycie: ProductController.php, resources/views/products/_form.blade.php i shop.blade.php
 *   - Uruchamianie: php artisan migrate (stan: php artisan migrate:status). Nowa kolumna = NOWA migracja, nie edytuj uruchomionej.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('image')->nullable()->after('stock');
            $table->string('category')->nullable()->after('image');
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['image', 'category']);
        });
    }
};
