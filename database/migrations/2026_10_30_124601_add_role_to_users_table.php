<?php

/*
 * PLIK: database/migrations/2026_10_30_124601_add_role_to_users_table.php
 *
 * ZAWIERA:
 *   - Dodanie kolumny users.role (domyślnie 'klient')
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Model: app/Models/User.php
 *   - Użycie: RoleMiddleware.php, AuthController.php (nadanie roli), Admin/UserController.php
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
            $table->string('role')->default('klient')->after('password');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
        });
    }
};
