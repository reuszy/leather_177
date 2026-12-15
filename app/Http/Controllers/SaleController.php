<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class SaleController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $sales = Sale::with('user')
            ->withSum('items', 'quantity')
            ->when($user->isCashier(), fn ($q) => $q->where('user_id', $user->id))
            ->when($request->filled('q'), fn ($q) => $q->where(function ($q) use ($request) {
                $term = '%'.$request->input('q').'%';
                $q->where('invoice_number', 'like', $term)->orWhere('customer_name', 'like', $term);
            }))
            ->when($request->filled('tanggal'), fn ($q) => $q->whereDate('created_at', $request->date('tanggal')))
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('sales.index', compact('sales'));
    }

    public function show(Sale $sale): View
    {
        Gate::authorize('view', $sale);

        $sale->load('items', 'user');

        return view('sales.show', compact('sale'));
    }
}
