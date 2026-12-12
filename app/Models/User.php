<?php

/*
 * PLIK: app/Models/User.php
 *
 * ZAWIERA:
 *   - Tabela users: dane konta, rola, telefon, adres
 *   - #[Fillable] = pola, które można zapisać przez create()/update() (nowa kolumna musi tu być dopisana)
 *   - Automatyczne haszowanie hasła (casts, 'hashed')
 *   - Skróty: isAdmin(), isModerator(), hasAddress()
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Rejestracja: app/Http/Controllers/AuthController.php; konto: ProfileController.php; CRUD admina: Admin/UserController.php
 *   - Sprawdzanie roli: app/Http/Middleware/RoleMiddleware.php i resources/views/layouts/app.blade.php
 *   - Kolumny: migracje create_users_table, add_role_to_users_table, add_phone_column_to_users_table, add_address_to_users_table
 */

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// pola które można zapisać masowo
#[Fillable([
    'name', 'email', 'phone', 'password', 'role',
    'street', 'house_number', 'postcode', 'city',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            // hasło hashuje sie samo ( w bazie $2y$...)
            'password' => 'hashed',
        ];
    }

    // skróty do sprawdzania roli w widokach
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isModerator(): bool
    {
        return $this->role === 'moderator';
    }

    // sprawdza czy zapisano adres i decyduje, czy formularz zamówienia jest wypełniony
    public function hasAddress(): bool
    {
        return $this->house_number && $this->postcode && $this->city;
    }
}