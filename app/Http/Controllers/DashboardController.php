<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        // Kasir langsung diarahkan ke halaman POS
        if ($request->user()->isCashier()) {
            return redirect()->route('pos.create');
        }

        $today = Sale::whereDate('created_at', today());
        $month = Sale::whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()]);

        return view('dashboard', [
            'todayCount' => (clone $today)->count(),
            'todayRevenue' => (clone $today)->sum('total'),
            'monthRevenue' => $month->sum('total'),
            'itemsSoldToday' => SaleItem::whereHas('sale', fn ($q) => $q->whereDate('created_at', today()))->sum('quantity'),
            'productCount' => Product::count(),
            'lowStockProducts' => Product::where('stock', '<=', Product::LOW_STOCK)
                ->orderBy('stock')
                ->limit(8)
                ->get(),
            'recentSales' => Sale::with('user')->latest()->limit(5)->get(),
        ]);
    }
}
