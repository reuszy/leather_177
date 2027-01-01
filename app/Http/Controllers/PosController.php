<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Http\Requests\StoreSaleRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\SaleService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PosController extends Controller
{
    public function create(): View
    {
        $products = Product::active()
            ->with(['category:id,name', 'coverImage'])
            ->orderBy('name')
            ->get(['id', 'category_id', 'sku', 'name', 'price', 'stock'])
            ->map(fn (Product $p) => [
                'id' => $p->id,
                'sku' => $p->sku,
                'name' => $p->name,
                'price' => $p->price,
                'stock' => $p->stock,
                'category_id' => $p->category_id,
                'image' => $p->imageUrl(),
            ])
            ->values();

        return view('pos.create', [
            'products' => $products,
            'categories' => Category::whereHas('products', fn ($q) => $q->active())->orderBy('name')->get(['id', 'name']),
            'paymentMethods' => PaymentMethod::cases(),
        ]);
    }

    public function store(StoreSaleRequest $request, SaleService $service): RedirectResponse
    {
        $sale = $service->create(
            cashier: $request->user(),
            items: $request->validated('items'),
            paymentMethod: PaymentMethod::from($request->validated('payment_method')),
            paidAmount: $request->validated('paid_amount') !== null ? (int) $request->validated('paid_amount') : null,
            customerName: $request->validated('customer_name'),
            note: $request->validated('note'),
        );

        return redirect()
            ->route('sales.show', $sale)
            ->with('success', "Transaksi {$sale->invoice_number} berhasil disimpan. Stok telah diperbarui.");
    }
}
