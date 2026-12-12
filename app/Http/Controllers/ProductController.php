<?php

/*
 * PLIK: app/Http/Controllers/ProductController.php
 *
 * ZAWIERA:
 *   - SKLEP dla klienta i gości: shop() = lista produktów, wyszukiwarka (ochrona przed SQL Injection), filtr kategorii
 *   - DODANIE PRODUKTU: create() pokazuje formularz, store() zapisuje (także zdjęcie)
 *   - EDYCJA PRODUKTU: edit() i update() (wymiana zdjęcia)
 *   - USUNIĘCIE PRODUKTU: destroy() (kasuje też zdjęcie)
 *   - LISTA PRODUKTÓW dla moderatora / admina: index()
 *   - REGUŁY WALIDACJI produktu (regex ceny, kategoria, zdjęcie): validated() na dole
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Widoki: resources/views/products/shop.blade.php (sklep), index, create, edit, _form (pola formularza)
 *   - Adresy: routes/web.php ('/' = sklep, 'produkty/...' = CRUD, tylko role:moderator,admin)
 *   - Model, kategorie i pola zapisywalne: app/Models/Product.php (CATEGORIES, #[Fillable])
 *   - Kolumny: migracje create_products_table i add_image_and_category_to_products_table
 *   - Zdjęcia: zapis w storage/app/public/products, dostęp przez public/storage (php artisan storage:link)
 *   - Menu kategorii i wyszukiwarka w nagłówku: resources/views/layouts/app.blade.php
 *   - Dodanie do koszyka: app/Http/Controllers/CartController.php
 */

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    // Sklep (podgląd, filtr kategorii i wyszukiwarka)
    public function shop(Request $request)
    {
        // q i kategoria pochodzą z adresu, np. /?q=bluza&kategoria=Kobieta
        $search = $request->query('q', '');
        $category = $request->query('kategoria', '');

        $products = Product::query()
            // when(warunek, ...) dodaje filtr tylko gdy warunek jest prawdziwy; where() używa zapytania z parametrami = ochrona przed SQL Injection
            ->when($search !== '', fn ($q) => $q->where('name', 'like', '%' . $search . '%'))
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->orderBy('name')
            ->get();

        return view('products.shop', compact('products', 'search', 'category'));
    }

    public function index()
    {
        $products = Product::orderBy('id')->get();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        return view('products.create');
    }

    public function store(Request $request)
    {
        // walidacja w jednym miejscu (metoda validated() na dole) - ta sama przy dodawaniu i edycji
        $data = $this->validated($request);

        // jeśli dodano zdjęcie: plik ląduje w storage/app/public/products, a do bazy trafia tylko jego ścieżka
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // zapisują się tylko pola z #[Fillable] w modelu Product (nowe pole trzeba tam dopisać!)
        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Produkt został dodany.');
    }

    public function edit(Product $product)
    {
        // $product znaleziony automatycznie po {product} z adresu (route model binding)
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            if ($product->image) {
                // przy nowym zdjęciu kasuje stare z dysku
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        // aktualizuje rekord w bazie
        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produkt został zmieniony.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        // usuwa produkt z bazy (w starych zamówieniach zostaje kopia nazwy i ceny z order_items)
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produkt został usunięty.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            // regex: 1-6 cyfr, opcjonalnie kropka i 1-2 cyfry po niej (np. 19.99)
            'price' => ['required', 'regex:/^\d{1,6}(\.\d{1,2})?$/'],
            'stock' => 'required|integer|min:0',
            // tylko kategoria z listy Product::CATEGORIES
            'category' => ['nullable', Rule::in(Product::CATEGORIES)],
            // musi być obrazem, maksymalnie 2 MB (max:2048 = KB)
            'image' => ['nullable', 'image', 'max:2048'],
        ]);
    }
}