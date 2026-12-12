{{--
PLIK: resources/views/products/create.blade.php

ZAWIERA:
  - DODANIE PRODUKTU: strona z formularzem (enctype multipart = wysyłanie zdjęcia)

GDZIE SZUKAĆ RESZTY (połączone pliki):
  - Pola formularza (z podglądem zdjęcia): resources/views/products/_form.blade.php
  - Zapis, walidacja i zapis zdjęcia: ProductController::store
  - Pole w bazie: app/Models/Product.php (#[Fillable])
--}}
@extends('layouts.app')
@section('title', 'Dodaj produkt')

@section('content')
<a href="{{ route('products.index') }}" class="back">← Lista produktów</a>
<div class="form-card wide">
    <h1>Dodaj produkt</h1>
    <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">
        @csrf
        @include('products._form')
        <button type="submit" class="btn">Zapisz produkt</button>
    </form>
</div>
@endsection