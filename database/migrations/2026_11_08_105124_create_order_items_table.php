<?php

/*
 * PLIK: database/migrations/2026_11_08_105124_create_order_items_table.php
 *
 * ZAWIERA:
 *   - Utworzenie tabeli order_items (pozycje zamówień)
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Model: app/Models/OrderItem.php
 *   - Użycie: OrderController::store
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
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->string('product_name');
            $table->decimal('price', 8, 2);
            $table->unsignedInteger('quantity');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
