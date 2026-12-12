<?php

/*
 * PLIK: app/Http/Controllers/Admin/UserController.php
 *
 * ZAWIERA:
 *   - CRUD UŻYTKOWNIKÓW (admin): index() = lista, show() = podgląd
 *   - DODANIE UŻYTKOWNIKA: create() i store()
 *   - EDYCJA UŻYTKOWNIKA: edit() i update() (puste hasło = bez zmiany hasła)
 *   - USUNIĘCIE UŻYTKOWNIKA: destroy() (nie można usunąć siebie)
 *   - Lista dozwolonych ról: Rule::in([...]) w store() i update()
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Widoki: resources/views/admin/users/index, show, create, edit i _form (pola formularza i lista ról w <select>)
 *   - Adresy: routes/web.php (Route::resource('users', ...) w grupie role:admin, prefix /admin)
 *   - Model i pola zapisywalne: app/Models/User.php
 *   - Rejestracja zwykłego klienta (bez wyboru roli): app/Http/Controllers/AuthController.php
 *   - Skrót do panelu: resources/views/admin/index.blade.php
 */

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        // READ: wszyscy użytkownicy posortowani po id
        $users = User::orderBy('id')->get();
        return view('admin.users.index', compact('users'));
    }

    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        // imię z regexem, email musi być poprawny i unikalny w tabeli users, hasło co najmniej 8 znaków, rola tylko z listy, telefob opcjonalnie 9 cyfr
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[\p{L}\s\-]+$/u'],
            'email' => 'required|email|unique:users,email',
            // hasło zahaszuje się samo (cast 'hashed' w modelu User)
            'password' => 'required|string|min:8',
            // rola tylko z listy - nową rolę dopisz tutaj, w update() i w resources/views/admin/users/_form.blade.php
            'role' => ['required', Rule::in(['klient', 'moderator', 'admin'])],
            'phone' => ['nullable', 'regex:/^\d{9}$/'],
        ]);

        // zapisuje użytkownika
        User::create($data);

        return redirect()->route('admin.users.index')->with('success', 'Użytkownik został dodany.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255', 'regex:/^[\p{L}\s\-]+$/u'],
            // "Rule::unique('users', 'email')->ignore($user->id)" oznacza: email musi być unikalny z wyjątkiem tego użytkownika (przy edycji, np. numeru telefonu - zapisuje też email i bez tego uznało by za duplikat w bazie)
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            // przy edycji hasło jest opcjonalne
            'password' => 'nullable|string|min:8',
            // ta sama lista ról co w store()
            'role' => ['required', Rule::in(['klient', 'moderator', 'admin'])],
            'phone' => ['nullable', 'regex:/^\d{9}$/'],
        ]);

        // jeżeli hasło zostawione puste "unset($data['password'])" usuwa je z danych (puste pole nie nadpisuje starego hasła pustym tekstem)
        if (empty($data['password'])) {
            unset($data['password']);
        }

        // zapisuje zmiany (pola z #[Fillable] w User)
        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Dane użytkownika zostały zmienione.');
    }

    // admin nie może usunąć samego siebie
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['delete' => 'Nie możesz usunąć własnego konta.']);
        }

        // DELETE: usuwa użytkownika; jego zamówienia znikają razem z nim (cascadeOnDelete w migracji orders)
        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Użytkownik został usunięty.');
    }
}
