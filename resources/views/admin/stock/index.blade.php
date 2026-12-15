@extends('layouts.app')

@section('title', 'Stok')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Pengelolaan Stok</h1>
    <a href="{{ route('admin.stock.history') }}" class="btn btn-outline-primary"><i class="bi bi-clock-history"></i> Riwayat Perubahan Stok</a>
</div>

<div class="d-flex flex-wrap gap-2 mb-3">
    <a href="{{ route('admin.stock.index') }}" class="btn btn-sm {{ request('filter') ? 'btn-outline-secondary' : 'btn-secondary' }}">Semua</a>
    <a href="{{ route('admin.stock.index', ['filter' => 'menipis']) }}" class="btn btn-sm {{ request('filter') === 'menipis' ? 'btn-warning' : 'btn-outline-warning' }}">
        Menipis (≤ {{ \App\Models\Product::LOW_STOCK }}) <span class="badge text-bg-light">{{ $lowCount }}</span>
    </a>
    <a href="{{ route('admin.stock.index', ['filter' => 'habis']) }}" class="btn btn-sm {{ request('filter') === 'habis' ? 'btn-danger' : 'btn-outline-danger' }}">
        Habis <span class="badge text-bg-light">{{ $emptyCount }}</span>
    </a>
</div>

<form method="GET" class="row g-2 mb-3">
    <input type="hidden" name="filter" value="{{ request('filter') }}">
    <div class="col-sm-8 col-md-6">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau kode produk">
    </div>
    <div class="col-auto"><button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button></div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Produk</th>
                    <th class="d-none d-md-table-cell">Kategori</th>
                    <th class="text-center">Stok</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $product->name }}</div>
                            <div class="small text-muted">{{ $product->sku }}</div>
                        </td>
                        <td class="d-none d-md-table-cell">{{ $product->category->name }}</td>
                        <td class="text-center">
                            <span class="badge fs-6 text-bg-{{ $product->availabilityBadge() }}">{{ $product->stock }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.stock.edit', $product) }}" class="btn btn-sm btn-primary"><i class="bi bi-pencil-square"></i> <span class="d-none d-sm-inline">Ubah Stok</span></a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Tidak ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $products->links() }}</div>
@endsection
