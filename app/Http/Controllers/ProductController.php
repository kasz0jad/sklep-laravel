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
        $search = $request->query('q', '');
        $category = $request->query('kategoria', '');

        $products = Product::query()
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
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Produkt został dodany.');
    }

    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Produkt został zmieniony.');
    }

    public function destroy(Product $product)
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produkt został usunięty.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => ['required', 'regex:/^\d{1,6}(\.\d{1,2})?$/'],
            'stock' => 'required|integer|min:0',
            'category' => ['nullable', Rule::in(Product::CATEGORIES)],
            'image' => ['nullable', 'image', 'max:2048'],
        ]);
    }
}