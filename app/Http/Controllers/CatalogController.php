<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::whereHas('products', fn ($q) => $q->active())
            ->orderBy('name')
            ->get();

        $activeCategory = $request->filled('kategori')
            ? $categories->firstWhere('slug', $request->string('kategori')->toString())
            : null;

        $products = Product::active()
            ->with(['category', 'coverImage'])
            ->search($request->string('q')->trim()->toString())
            ->when($activeCategory, fn ($q) => $q->where('category_id', $activeCategory->id))
            ->when($request->input('urut') === 'termurah', fn ($q) => $q->orderBy('price'))
            ->when($request->input('urut') === 'termahal', fn ($q) => $q->orderByDesc('price'))
            ->orderByRaw('stock = 0') // produk yang habis ditaruh di belakang
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('catalog.index', compact('categories', 'activeCategory', 'products'));
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load(['category', 'images']);

        $related = Product::active()
            ->with('coverImage')
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('catalog.show', compact('product', 'related'));
    }
}
