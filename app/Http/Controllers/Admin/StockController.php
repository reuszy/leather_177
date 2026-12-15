<?php

namespace App\Http\Controllers\Admin;

use App\Enums\StockMovementType;
use App\Http\Controllers\Controller;
use App\Http\Requests\StockUpdateRequest;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StockController extends Controller
{
    public function __construct(private StockService $stock) {}

    public function index(Request $request): View
    {
        $products = Product::with('category')
            ->search($request->string('q')->trim()->toString())
            ->when($request->input('filter') === 'menipis', fn ($q) => $q->whereBetween('stock', [1, Product::LOW_STOCK]))
            ->when($request->input('filter') === 'habis', fn ($q) => $q->where('stock', 0))
            ->orderBy('stock')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.stock.index', [
            'products' => $products,
            'lowCount' => Product::whereBetween('stock', [1, Product::LOW_STOCK])->count(),
            'emptyCount' => Product::where('stock', 0)->count(),
        ]);
    }

    public function edit(Product $product): View
    {
        $movements = $product->stockMovements()->with('user')->latest('id')->limit(10)->get();

        return view('admin.stock.edit', compact('product', 'movements'));
    }

    public function update(StockUpdateRequest $request, Product $product): RedirectResponse
    {
        $quantity = $request->integer('quantity');
        $note = $request->input('note');

        if ($request->input('type') === 'in') {
            $this->stock->change($product, $quantity, StockMovementType::In, $request->user(), $note ?: 'Barang masuk');
            $message = "Stok {$product->name} bertambah {$quantity}. Stok sekarang: {$product->stock}.";
        } else {
            $movement = $this->stock->adjustTo($product, $quantity, $request->user(), $note ?: 'Stok opname');
            $message = $movement
                ? "Stok {$product->name} disesuaikan menjadi {$quantity} (selisih {$movement->quantity})."
                : "Stok {$product->name} sudah sesuai ({$quantity}). Tidak ada perubahan.";
        }

        return redirect()->route('admin.stock.edit', $product)->with('success', $message);
    }

    public function history(Request $request): View
    {
        $movements = StockMovement::with(['product', 'user', 'sale'])
            ->when($request->filled('jenis'), fn ($q) => $q->where('type', $request->input('jenis')))
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('created_at', '>=', $request->date('dari')))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('created_at', '<=', $request->date('sampai')))
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        return view('admin.stock.history', [
            'movements' => $movements,
            'types' => StockMovementType::cases(),
        ]);
    }
}
