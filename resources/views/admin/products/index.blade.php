@extends('layouts.app')

@section('title', 'Produk')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Daftar Produk</h1>
    <a href="{{ route('admin.products.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Produk</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-12 col-md-5">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama atau kode produk">
    </div>
    <div class="col-6 col-md-3">
        <select name="kategori" class="form-select">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('kategori') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-6 col-md-2">
        <select name="status" class="form-select">
            <option value="">Semua status</option>
            <option value="aktif" @selected(request('status') === 'aktif')>Tampil</option>
            <option value="nonaktif" @selected(request('status') === 'nonaktif')>Disembunyikan</option>
        </select>
    </div>
    <div class="col-12 col-md-2 d-grid"><button class="btn btn-outline-primary"><i class="bi bi-funnel"></i> Filter</button></div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Produk</th>
                    <th class="d-none d-md-table-cell">Kategori</th>
                    <th class="text-end">Harga</th>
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
                                </div>
                            </div>
                        </td>
                        <td class="d-none d-md-table-cell">{{ $product->category->name }}</td>
                        <td class="text-end text-nowrap">{{ rupiah($product->price) }}</td>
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
                            <a href="{{ route('admin.stock.edit', $product) }}" class="btn btn-sm btn-outline-secondary" title="Kelola stok"><i class="bi bi-boxes"></i></a>
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary" title="Ubah"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="d-inline"
                                  data-confirm="Hapus produk &quot;{{ $product->name }}&quot;?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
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
