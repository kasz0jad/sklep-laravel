{{--
PLIK: resources/views/admin/index.blade.php

ZAWIERA:
  - Strona startowa panelu admina (skróty: użytkownicy, produkty, zamówienia)

GDZIE SZUKAĆ RESZTY (połączone pliki):
  - Adres: routes/web.php (/admin, role:admin)
  - Użytkownicy: Admin/UserController.php, resources/views/admin/users/*
  - Zamówienia: Admin/OrderController.php, resources/views/admin/orders/*
  - Produkty: ProductController.php
--}}
@extends('layouts.app')
@section('title', 'Panel administratora')

@section('content')
<h1>Panel administratora</h1>
<p class="muted">Witaj, {{ auth()->user()->name }}!</p>

<div class="tiles">
    <a href="{{ route('admin.users.index') }}" class="tile">
        <h3>Użytkownicy</h3>
        <p>Dodawanie, edycja i usuwanie kont</p>
    </a>
    <a href="{{ route('admin.orders.index') }}" class="tile">
        <h3>Zamówienia</h3>
        <p>Podgląd, edycja i anulowanie zamówień</p>
    </a>
    <a href="{{ route('products.index') }}" class="tile">
        <h3>Produkty</h3>
        <p>Zarządzanie asortymentem</p>
    </a>
    <a href="{{ route('shop') }}" class="tile">
        <h3>Sklep</h3>
        <p>Podgląd strony dla klientów</p>
    </a>
</div>
@endsection