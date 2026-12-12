<?php

/*
 * PLIK: database/migrations/2026_11_08_143036_add_phone_column_to_users_table.php
 *
 * ZAWIERA:
 *   - Dodanie users.phone (9 znaków), tylko jeśli kolumny jeszcze nie ma (Schema::hasColumn)
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Model: app/Models/User.php
 *   - Użycie: AuthController.php, ProfileController.php, Admin/UserController.php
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
        if (! Schema::hasColumn('users', 'phone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('phone', 9)->nullable()->after('email');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'phone')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('phone');
            });
        }
    }
};
