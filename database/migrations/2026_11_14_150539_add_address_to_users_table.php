<?php

/*
 * PLIK: database/migrations/2026_11_14_150539_add_address_to_users_table.php
 *
 * ZAWIERA:
 *   - Dodanie zapisanego adresu do users (ulica, numer domu, kod pocztowy, miasto)
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Model: app/Models/User.php
 *   - Użycie: ProfileController.php, OrderController::store (zapis adresu), resources/views/orders/checkout.blade.php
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
        Schema::table('users', function (Blueprint $table) {
            $table->string('street')->nullable();
            $table->string('house_number', 10)->nullable();
            $table->string('postcode', 6)->nullable();
            $table->string('city')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['street', 'house_number', 'postcode', 'city']);
        });
    }
};
