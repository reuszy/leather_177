@extends('layouts.app')

@section('title', 'Kategori')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h1 class="h4 mb-0">Kategori Produk</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah Kategori</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-sm-8 col-md-6">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama kategori">
    </div>
    <div class="col-auto"><button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button></div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Nama</th>
                    <th class="d-none d-md-table-cell">Deskripsi</th>
                    <th class="text-center">Jumlah Produk</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($categories as $category)
                    <tr>
                        <td class="fw-semibold">{{ $category->name }}</td>
                        <td class="d-none d-md-table-cell text-muted small">{{ \Illuminate\Support\Str::limit($category->description, 80) }}</td>
                        <td class="text-center">{{ $category->products_count }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-primary" title="Ubah"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline"
                                  data-confirm="Hapus kategori &quot;{{ $category->name }}&quot;?">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $categories->links() }}</div>
@endsection
