<?php

/*
 * PLIK: database/migrations/2026_11_08_105123_create_orders_table.php
 *
 * ZAWIERA:
 *   - Utworzenie tabeli orders (właściciel, suma, status)
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Model: app/Models/Order.php
 *   - Kolejne kolumny: migracje add_address_fields_to_orders i add_shipping_name_and_phone_to_orders
 *   - Użycie: OrderController.php, Admin/OrderController.php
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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('total', 10, 2);
            $table->string('status')->default('nowe');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
