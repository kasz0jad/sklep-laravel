{{--
PLIK: resources/views/admin/users/_form.blade.php

ZAWIERA:
  - Wspólne pola formularza użytkownika (dodawanie i edycja): imię, e-mail, telefon, hasło, rola (<select>)

GDZIE SZUKAĆ RESZTY (połączone pliki):
  - Wstawiany przez @include w admin/users/create i edit
  - Reguły walidacji i lista dozwolonych ról: Admin/UserController (Rule::in) - nowa rola = dopisz w obu miejscach
  - Pola zapisywalne: app/Models/User.php (#[Fillable])
--}}
<div class="field">
    <label>Imię</label>
    <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}">
</div>
<div class="field">
    <label>E-mail</label>
    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}">
</div>
<div class="field">
    <label>Telefon (9 cyfr, opcjonalnie)</label>
    <input type="text" name="phone" value="{{ old('phone', $user->phone ?? '') }}">
</div>
<div class="field">
    <label>Hasło {{ isset($user) ? '(puste = bez zmiany)' : '(min. 8 znaków)' }}</label>
    {{-- hasła nie odtwarzamy po błędzie (brak old) ze względów bezpieczeństwa --}}
    <input type="password" name="password">
</div>
<div class="field">
    <label>Rola</label>
    {{-- lista ról musi się zgadzać z Rule::in w Admin/UserController --}}
    <select name="role">
        @foreach (['klient', 'moderator', 'admin'] as $role)
            <option value="{{ $role }}" @selected(old('role', $user->role ?? 'klient') === $role)>{{ $role }}</option>
        @endforeach
    </select>
</div>