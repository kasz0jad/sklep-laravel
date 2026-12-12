<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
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
            'password' => 'required|string|min:8',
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
            'password' => 'nullable|string|min:8',
            'role' => ['required', Rule::in(['klient', 'moderator', 'admin'])],
            'phone' => ['nullable', 'regex:/^\d{9}$/'],
        ]);

        // jeżeli hasło zostawione puste "unset($data['password'])" usuwa je z danych (puste pole nie nadpisuje starego hasła pustym tekstem)
        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', 'Dane użytkownika zostały zmienione.');
    }

    // admin nie może usunąć samego siebie
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['delete' => 'Nie możesz usunąć własnego konta.']);
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('success', 'Użytkownik został usunięty.');
    }
}
