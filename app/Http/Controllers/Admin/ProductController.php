<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::orderByRaw("CASE type WHEN 'gitar' THEN 1 WHEN 'aksesoris' THEN 2 ELSE 3 END")
            ->orderBy('price')
            ->get();

        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        return view('admin.products.form', ['product' => new Product()]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateProduct($request);
        Product::create($validated);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.form', compact('product'));
    }

    public function update(Request $request, Product $product)
    {
        $validated = $this->validateProduct($request);
        $product->update($validated);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function validateProduct(Request $request): array
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'in:gitar,aksesoris,jasa'],
            'series_line' => ['nullable', 'in:classic,premium'],
            'wood_spec' => ['nullable', 'string', 'max:120'],
            'price' => ['required', 'integer', 'min:0'],
            'stock_qty' => ['required', 'integer', 'min:0'],
            'stock_status' => ['required', 'in:ready_stock,menipis,po'],
            'soundcheck_url' => ['nullable', 'url', 'max:255'],
            'artisan_source' => ['nullable', 'string', 'max:100'],
            'photo_url' => ['nullable', 'url', 'max:255'],
            'is_bundle_item' => ['nullable', 'boolean'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $validated['is_bundle_item'] = (bool) ($validated['is_bundle_item'] ?? false);
        return $validated;
    }
}
