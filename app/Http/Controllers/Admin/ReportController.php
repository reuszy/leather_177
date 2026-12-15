<?php

namespace App\Http\Controllers\Admin;

use App\Enums\PaymentMethod;
use App\Http\Controllers\Controller;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ], [], ['dari' => 'tanggal awal', 'sampai' => 'tanggal akhir']);

        $from = $request->filled('dari') ? Carbon::parse($request->input('dari'))->startOfDay() : now()->startOfMonth();
        $to = $request->filled('sampai') ? Carbon::parse($request->input('sampai'))->endOfDay() : now()->endOfDay();

        $sales = Sale::whereBetween('created_at', [$from, $to]);

        $summary = [
            'transactions' => (clone $sales)->count(),
            'revenue' => (int) (clone $sales)->sum('total'),
            'items' => (int) SaleItem::whereHas('sale', fn ($q) => $q->whereBetween('created_at', [$from, $to]))->sum('quantity'),
        ];
        $summary['average'] = $summary['transactions'] ? intdiv($summary['revenue'], $summary['transactions']) : 0;

        // Rekap harian
        $daily = (clone $sales)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as transactions, SUM(total) as revenue')
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        // Rekap per metode pembayaran
        $byPayment = (clone $sales)
            ->selectRaw('payment_method, COUNT(*) as transactions, SUM(total) as revenue')
            ->groupBy('payment_method')
            ->get()
            ->map(fn ($row) => [
                'label' => PaymentMethod::from($row->getRawOriginal('payment_method'))->label(),
                'transactions' => $row->transactions,
                'revenue' => (int) $row->revenue,
            ]);

        // Produk terlaris
        $topProducts = SaleItem::query()
            ->join('sales', 'sales.id', '=', 'sale_items.sale_id')
            ->whereBetween('sales.created_at', [$from, $to])
            ->select('sale_items.product_id', DB::raw('MAX(sale_items.product_name) as product_name'))
            ->selectRaw('SUM(sale_items.quantity) as qty, SUM(sale_items.subtotal) as revenue')
            ->groupBy('sale_items.product_id')
            ->orderByDesc('qty')
            ->limit(10)
            ->get();

        $transactions = (clone $sales)->with('user')->withSum('items', 'quantity')->latest()->paginate(15)->withQueryString();

        return view('admin.reports.index', compact('from', 'to', 'summary', 'daily', 'byPayment', 'topProducts', 'transactions'));
    }
}
