<?php

/*
 * PLIK: app/Http/Controllers/ProfileController.php
 *
 * ZAWIERA:
 *   - KONTO KLIENTA: edit() pokazuje formularz z danymi, update() zapisuje zmianę danych, hasła (opcjonalnie) i adresu dostawy
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Formularz: resources/views/profile/edit.blade.php
 *   - Adresy: routes/web.php (/profil, profile.edit, profile.update)
 *   - Model i kolumny: app/Models/User.php, migracje add_phone_column_to_users_table i add_address_to_users_table
 *   - Zapisany adres jest podpowiadany w kasie: resources/views/orders/checkout.blade.php (i OrderController::store zapisuje go przy 'zapisz adres')
 *   - Link 'Konto': resources/views/layouts/app.blade.php
 */

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('profile.edit', ['user' => auth()->user()]);
    }

    public function update(Request $request)
    {
        // zalogowany użytkownik - edytuje tylko SWOJE dane (id nie pochodzi z formularza)
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[\p{L}\s\-]+$/u'],
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'regex:/^\d{9}$/'],
            // hasło opcjonalne: puste = bez zmiany
            'password' => 'nullable|string|min:8|confirmed',

            // adres jest opcjonalny, ale jeśli podasz część, musisz podać wymagane pola
            'street' => ['nullable', 'string', 'max:255', 'regex:/^[\p{L}0-9\s\.\-]+$/u'],
            // required_with = pole wymagane, gdy wypełniono którekolwiek z wymienionych pól adresu
            'house_number' => ['nullable', 'required_with:street,postcode,city', 'regex:/^\d{1,4}[A-Za-z]?(\/\d{1,4}[A-Za-z]?)?$/'],
            'postcode' => ['nullable', 'required_with:street,house_number,city', 'regex:/^\d{2}-\d{3}$/', 'not_in:00-000'],
            'city' => ['nullable', 'required_with:street,house_number,postcode', 'string', 'max:100', 'regex:/^[\p{L}\s\.\-]+$/u'],
        ]);

        // puste hasło nie nadpisuje starego
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return back()->with('success', 'Twoje dane zostały zapisane.');
    }
}