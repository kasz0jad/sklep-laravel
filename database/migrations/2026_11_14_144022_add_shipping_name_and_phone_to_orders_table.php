<?php

/*
 * PLIK: database/migrations/2026_11_14_144022_add_shipping_name_and_phone_to_orders_table.php
 *
 * ZAWIERA:
 *   - Dodanie orders.shipping_name i shipping_phone (z Schema::hasColumn)
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Model: app/Models/Order.php
 *   - Użycie: OrderController::store, Admin/OrderController::update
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
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'shipping_name')) {
                $table->string('shipping_name')->nullable();
            }
            if (! Schema::hasColumn('orders', 'shipping_phone')) {
                $table->string('shipping_phone', 9)->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (Schema::hasColumn('orders', 'shipping_name')) {
                $table->dropColumn('shipping_name');
            }
            if (Schema::hasColumn('orders', 'shipping_phone')) {
                $table->dropColumn('shipping_phone');
            }
        });
    }
};
