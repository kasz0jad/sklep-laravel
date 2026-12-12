<?php

/*
 * PLIK: app/Http/Controllers/AuthController.php
 *
 * ZAWIERA:
 *   - REJESTRACJA: showRegister() pokazuje formularz, register() waliduje, zapisuje użytkownika z rolą 'klient' i loguje go
 *   - LOGOWANIE: showLogin() i login() (sprawdzenie e-maila i hasła)
 *   - WYLOGOWANIE: logout()
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Formularze: resources/views/auth/register.blade.php i auth/login.blade.php
 *   - Adresy: routes/web.php (/register, /login, /logout); po zalogowaniu trasa /dashboard wybiera panel wg roli (też w routes/web.php)
 *   - Zapis i haszowanie hasła: app/Models/User.php (#[Fillable], cast 'hashed')
 *   - Przycisk 'Wyloguj': resources/views/layouts/app.blade.php
 *   - Treść komunikatów błędów: lang/pl/validation.php
 */

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[\p{L}\s\-]+$/u'],
            'email' => 'required|email|unique:users,email',
            'phone' => ['nullable', 'regex:/^\d{9}$/'],
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'role' => 'klient',
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/dashboard');
        }

        return back()->withErrors([
            'email' => 'Nieprawidłowy e-mail lub hasło.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }
}