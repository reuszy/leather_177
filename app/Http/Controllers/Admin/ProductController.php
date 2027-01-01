<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StockMovementType;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\ProductImageService;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private StockService $stock, private ProductImageService $images) {}

    public function index(Request $request): View
    {
        $products = Product::with(['category', 'coverImage'])
            ->search($request->string('q')->trim()->toString())
            ->when($request->filled('kategori'), fn ($q) => $q->where('category_id', $request->integer('kategori')))
            ->when($request->input('status') === 'aktif', fn ($q) => $q->where('is_active', true))
            ->when($request->input('status') === 'nonaktif', fn ($q) => $q->where('is_active', false))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('admin.products.index', compact('products', 'categories'));
    }

    public function create(): View
    {
        return view('admin.products.form', [
            'product' => new Product(['is_active' => true]),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {
            $product = Product::create($request->productData());
            $this->images->sync($product, $request->file('images', []), cover: $request->validated('cover'));

            $initial = $request->integer('stock');
            if ($initial > 0) {
                $this->stock->change($product, $initial, StockMovementType::Initial, $request->user(), 'Stok awal');
            }
        });

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        DB::transaction(function () use ($request, $product) {
            $product->update($request->productData());
            $this->images->sync(
                $product,
                $request->file('images', []),
                $request->validated('remove_images') ?? [],
                $request->validated('cover'),
            );
        });

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        // Produk yang sudah pernah terjual tidak dihapus agar riwayat & laporan tetap utuh
        if ($product->saleItems()->exists()) {
            return back()->with('error', "Produk \"{$product->name}\" sudah memiliki riwayat penjualan sehingga tidak dapat dihapus. Nonaktifkan produk agar tidak tampil di katalog.");
        }

        $paths = $product->images()->pluck('path')->all();
        $product->delete();
        $this->images->deleteFiles($paths);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
