@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h4 mb-0">Selamat datang, {{ auth()->user()->name }}</h1>
        <div class="text-muted">{{ now()->translatedFormat('l, d F Y') }}</div>
    </div>
    <a href="{{ route('pos.create') }}" class="btn btn-primary"><i class="bi bi-cart-plus"></i> Transaksi Baru</a>
</div>

<div class="row g-3 mb-4">
    @foreach ([
        ['icon' => 'receipt', 'label' => 'Transaksi Hari Ini', 'value' => $todayCount],
        ['icon' => 'cash-stack', 'label' => 'Pendapatan Hari Ini', 'value' => rupiah($todayRevenue)],
        ['icon' => 'bag-check', 'label' => 'Barang Terjual Hari Ini', 'value' => $itemsSoldToday],
        ['icon' => 'calendar3', 'label' => 'Pendapatan Bulan Ini', 'value' => rupiah($monthRevenue)],
    ] as $stat)
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon flex-shrink-0"><i class="bi bi-{{ $stat['icon'] }}"></i></div>
                    <div style="min-width: 0">
                        <div class="small text-muted">{{ $stat['label'] }}</div>
                        <div class="fs-5 fw-bold text-truncate">{{ $stat['value'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><i class="bi bi-exclamation-triangle text-warning"></i> Stok Menipis / Habis</span>
                <a href="{{ route('admin.stock.index') }}" class="small">Kelola stok</a>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($lowStockProducts as $product)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        <span>{{ $product->name }} <span class="text-muted small">({{ $product->sku }})</span></span>
                        <a href="{{ route('admin.stock.edit', $product) }}" class="badge text-decoration-none text-bg-{{ $product->stock > 0 ? 'warning' : 'danger' }}">
                            Stok {{ $product->stock }}
                        </a>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Semua stok aman.</li>
                @endforelse
            </ul>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><i class="bi bi-clock-history"></i> Transaksi Terakhir</span>
                <a href="{{ route('sales.index') }}" class="small">Lihat semua</a>
            </div>
            <ul class="list-group list-group-flush">
                @forelse ($recentSales as $sale)
                    <a href="{{ route('sales.show', $sale) }}" class="list-group-item list-group-item-action d-flex justify-content-between">
                        <span>
                            <span class="fw-semibold">{{ $sale->invoice_number }}</span>
                            <span class="d-block small text-muted">{{ $sale->created_at->format('d/m/Y H:i') }} · {{ $sale->user->name }}</span>
                        </span>
                        <span class="fw-semibold">{{ rupiah($sale->total) }}</span>
                    </a>
                @empty
                    <li class="list-group-item text-muted">Belum ada transaksi.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<p class="text-muted small mt-3 mb-0">Total produk terdaftar: {{ $productCount }}</p>
@endsection
