@extends('layouts.app')

@section('title', $product->exists ? 'Ubah Produk' : 'Tambah Produk')

@section('content')
<h1 class="h4 mb-3">{{ $product->exists ? 'Ubah Produk' : 'Tambah Produk' }}</h1>

@if ($categories->isEmpty())
    <div class="alert alert-warning">
        Belum ada kategori. <a href="{{ route('admin.categories.create') }}">Tambah kategori</a> terlebih dahulu.
    </div>
@endif

<form method="POST" enctype="multipart/form-data" novalidate
      action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}">
    @csrf
    @if ($product->exists) @method('PUT') @endif

    <div class="row g-3">
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <label for="name" class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" maxlength="150"
                                   class="form-control @error('name') is-invalid @enderror" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label for="sku" class="form-label">Kode Produk <span class="text-danger">*</span></label>
                            <input type="text" id="sku" name="sku" value="{{ old('sku', $product->sku) }}" maxlength="30"
                                   class="form-control text-uppercase @error('sku') is-invalid @enderror @error('slug') is-invalid @enderror" placeholder="TAS-001" required>
                            @error('sku')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @else
                                @error('slug') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                            <select id="category_id" name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                <option value="">— Pilih kategori —</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="price" class="form-label">Harga Jual (Rp) <span class="text-danger">*</span></label>
                            <input type="number" id="price" name="price" value="{{ old('price', $product->price) }}" min="0" step="500"
                                   class="form-control @error('price') is-invalid @enderror" required>
                            @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        @if ($product->exists)
                            <div class="col-12">
                                <div class="alert alert-light border mb-0 small">
                                    <i class="bi bi-info-circle"></i> Stok saat ini: <strong>{{ $product->stock }}</strong>.
                                    Untuk menambah atau menyesuaikan stok, gunakan menu
                                    <a href="{{ route('admin.stock.edit', $product) }}">Kelola Stok</a> agar perubahan tercatat.
                                </div>
                            </div>
                        @else
                            <div class="col-md-6">
                                <label for="stock" class="form-label">Stok Awal <span class="text-danger">*</span></label>
                                <input type="number" id="stock" name="stock" value="{{ old('stock', 0) }}" min="0"
                                       class="form-control @error('stock') is-invalid @enderror" required>
                                @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        @endif

                        <div class="col-12">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea id="description" name="description" rows="5" maxlength="5000"
                                      class="form-control @error('description') is-invalid @enderror"
                                      placeholder="Bahan, ukuran, warna, cara perawatan, dll.">{{ old('description', $product->description) }}</textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <label for="image" class="form-label">Gambar Produk</label>
                    <img id="imagePreview" src="{{ $product->imageUrl() }}" alt="Pratinjau"
                         class="img-fluid rounded mb-2 {{ $product->imageUrl() ? '' : 'd-none' }}">
                    <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp" data-preview="#imagePreview"
                           class="form-control @error('image') is-invalid @enderror">
                    @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    <div class="form-text">JPG, PNG, atau WEBP, maksimal 2 MB.</div>
                    @if ($product->image)
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="remove_image" value="1" id="remove_image">
                            <label class="form-check-label" for="remove_image">Hapus gambar saat ini</label>
                        </div>
                    @endif
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <input type="hidden" name="is_active" value="0">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="is_active"
                               @checked(old('is_active', $product->is_active))>
                        <label class="form-check-label" for="is_active">Tampilkan di e-catalog</label>
                    </div>
                    <div class="form-text">Produk yang disembunyikan juga tidak muncul di kasir (POS).</div>
                </div>
            </div>

            <div class="d-grid gap-2">
                <button type="submit" class="btn btn-primary"><i class="bi bi-save"></i> Simpan Produk</button>
                <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </div>
    </div>
</form>
@endsection
