@extends('layouts.app')

@section('title', 'Stok')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 fw-bold mb-0">Pengelolaan Stok</h1>
    <a href="{{ route('admin.stock.history') }}" class="btn btn-outline-primary">Riwayat Perubahan</a>
</div>

<div class="filter-bar">
    <nav class="category-pills" aria-label="Filter stok">
        @foreach ([
            '' => 'Semua',
            'menipis' => 'Menipis (≤ '.\App\Models\Product::LOW_STOCK.'): '.$lowCount,
            'habis' => 'Habis: '.$emptyCount,
        ] as $value => $label)
            @php $active = (string) request('filter') === $value; @endphp
            <a href="{{ route('admin.stock.index', array_filter(['filter' => $value])) }}"
               class="category-pill {{ $active ? 'active' : '' }}" @if ($active) aria-current="true" @endif>{{ $label }}</a>
        @endforeach
    </nav>
    <form method="GET" class="filter-search ms-lg-auto">
        <input type="hidden" name="filter" value="{{ request('filter') }}">
        <div class="search-field">
            <i class="bi bi-search" aria-hidden="true"></i>
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau kode produk" aria-label="Cari nama atau kode produk">
        </div>
        <button class="btn btn-outline-primary">Cari</button>
    </form>
</div>

<div class="card panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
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
                            <span class="badge text-bg-{{ $product->availabilityBadge() }}">{{ $product->stock }}</span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.stock.edit', $product) }}" class="btn btn-sm btn-outline-primary text-nowrap">Ubah Stok</a>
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
