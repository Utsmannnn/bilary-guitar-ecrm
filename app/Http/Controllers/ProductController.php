<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::query();

        if ($request->filled('type') && in_array($request->type, ['gitar', 'aksesoris', 'jasa'], true)) {
            $query->where('type', $request->type);
        }

        if ($request->filled('series_line') && in_array($request->series_line, ['classic', 'premium'], true)) {
            $query->where('series_line', $request->series_line);
        }

        if ($request->filled('q')) {
            $term = trim((string) $request->q);
            $query->where(function ($sub) use ($term) {
                $sub->where('name', 'like', "%{$term}%")
                    ->orWhere('wood_spec', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%");
            });
        }

        $products = $query->orderByRaw("CASE type WHEN 'gitar' THEN 1 WHEN 'aksesoris' THEN 2 ELSE 3 END")
            ->orderBy('price')
            ->get();

        return view('products.index', compact('products'));
    }

    public function show(Product $product)
    {
        // Rekomendasi cross-selling (item bundel aksesori)
        $bundleItems = Product::where('type', 'aksesoris')
            ->where('is_bundle_item', true)
            ->get();

        // Rekomendasi up-selling (seri gitar harga lebih tinggi atau opsi pickup preamp)
        $upsellItems = collect();
        if ($product->type === 'gitar') {
            $upsellItems = Product::where('id', '!=', $product->id)
                ->where(function ($q) use ($product) {
                    $q->where(function ($sub) use ($product) {
                        $sub->where('type', 'gitar')->where('price', '>', $product->price);
                    })->orWhere('name', 'like', '%Preamp%');
                })
                ->orderBy('price')
                ->take(3)
                ->get();
        }

        return view('products.show', compact('product', 'bundleItems', 'upsellItems'));
    }
}
