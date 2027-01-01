@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h1 class="h4 fw-bold mb-0">Selamat datang, {{ auth()->user()->name }}</h1>
        <div class="text-muted">{{ now()->translatedFormat('l, d F Y') }} · {{ $productCount }} produk terdaftar</div>
    </div>
    <a href="{{ route('pos.create') }}" class="btn btn-primary"><i class="bi bi-cart-plus"></i> Transaksi Baru</a>
</div>

@include('partials.stats', ['stats' => [
    'Transaksi hari ini' => $todayCount,
    'Pendapatan hari ini' => rupiah($todayRevenue),
    'Barang terjual hari ini' => $itemsSoldToday,
    'Pendapatan bulan ini' => rupiah($monthRevenue),
]])

<div class="row g-3">
    <div class="col-lg-6">
        <div class="card panel h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Stok Menipis / Habis</span>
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
        <div class="card panel h-100">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span class="fw-semibold">Transaksi Terakhir</span>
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
@endsection
