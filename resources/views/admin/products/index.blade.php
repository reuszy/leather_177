@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 fw-bold mb-0">Daftar Produk</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
</div>

<form method="GET" class="filter-bar">
    <div class="search-field">
        <i class="bi bi-search" aria-hidden="true"></i>
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau kode produk" aria-label="Cari nama atau kode produk">
    </div>
    <select name="kategori" class="form-select" aria-label="Kategori" data-autosubmit>
        <option value="">Semua kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(request('kategori') == $category->id)>{{ $category->name }}</option>
        @endforeach
    </select>
    <select name="status" class="form-select" aria-label="Status" data-autosubmit>
        <option value="">Semua status</option>
        <option value="aktif" @selected(request('status') === 'aktif')>Tampil</option>
        <option value="nonaktif" @selected(request('status') === 'nonaktif')>Disembunyikan</option>
    </select>
    <button class="btn btn-outline-primary">Cari</button>
</form>

<div class="card panel">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th class="d-none d-md-table-cell">Kategori</th>
                    <th class="text-end d-none d-sm-table-cell">Harga</th>
                    <th class="text-center">Stok</th>
                    <th class="text-center d-none d-sm-table-cell">Katalog</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @include('partials.product-image', ['product' => $product, 'class' => 'table-thumb'])
                                <div>
                                    <div class="fw-semibold">{{ $product->name }}</div>
                                    <div class="small text-muted">{{ $product->sku }}</div>
                                    <div class="small d-sm-none">{{ rupiah($product->price) }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="d-none d-md-table-cell">{{ $product->category->name }}</td>
                        <td class="text-end d-none d-sm-table-cell">{{ rupiah($product->price) }}</td>
                        <td class="text-center">
                            <span class="badge text-bg-{{ $product->availabilityBadge() }}">{{ $product->stock }}</span>
                        </td>
                        <td class="text-center d-none d-sm-table-cell">
                            @if ($product->is_active)
                                <span class="badge text-bg-success">Tampil</span>
                            @else
                                <span class="badge text-bg-secondary">Disembunyikan</span>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.stock.edit', $product) }}" class="btn btn-icon" title="Kelola stok" aria-label="Kelola stok {{ $product->name }}"><i class="bi bi-boxes"></i></a>
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-icon" title="Ubah" aria-label="Ubah {{ $product->name }}"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="d-inline"
                                  data-confirm="Hapus produk &quot;{{ $product->name }}&quot;?">
                                @csrf @method('DELETE')
                                <button class="btn btn-icon text-danger" title="Hapus" aria-label="Hapus {{ $product->name }}"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Produk tidak ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $products->links() }}</div>
@endsection
