{{--
PLIK: resources/views/admin/users/edit.blade.php

ZAWIERA:
  - EDYCJA UŻYTKOWNIKA: strona z formularzem (metoda PUT)

GDZIE SZUKAĆ RESZTY (połączone pliki):
  - Pola formularza: resources/views/admin/users/_form.blade.php (wspólne z dodawaniem)
  - Zapis i walidacja: Admin/UserController::update
--}}
@extends('layouts.app')
@section('title', 'Edytuj użytkownika')

@section('content')
<a href="{{ route('admin.users.index') }}" class="back">← Lista użytkowników</a>

<div class="form-card">
    <h1>Edytuj użytkownika #{{ $user->id }}</h1>
    <form method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('PUT')
        @include('admin.users._form')
        <button type="submit" class="btn">Zapisz zmiany</button>
    </form>
</div>
@endsection