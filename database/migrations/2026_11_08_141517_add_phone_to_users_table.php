<?php

/*
 * PLIK: database/migrations/2026_11_08_141517_add_phone_to_users_table.php
 *
 * ZAWIERA:
 *   - PUSTA migracja (up() nic nie robi) - zostawiona, bo już została uruchomiona. Nie ruszać.
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Telefon dodaje dopiero migracja add_phone_column_to_users_table.php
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
        //
    }

    public function down(): void
    {
        //
    }
};
