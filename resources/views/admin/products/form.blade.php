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
                <div class="card-body" data-product-photos data-max="{{ \App\Models\ProductImage::MAX_PER_PRODUCT }}">
                    <label for="images" class="form-label">Foto Produk</label>
                    @php
                        $photoErrors = collect([$errors->get('images'), $errors->get('images.*'), $errors->get('remove_images.*')])->flatten()->unique();
                        $removed = (array) old('remove_images', []);
                        $cover = old('cover', $product->images->first()?->id);
                    @endphp

                    <div class="photo-grid mb-2" data-photo-grid>
                        @foreach ($product->images as $image)
                            <div class="photo-tile">
                                <input type="checkbox" class="btn-check" name="remove_images[]" value="{{ $image->id }}" id="remove_{{ $image->id }}"
                                       autocomplete="off" @checked(in_array((string) $image->id, $removed))>
                                <img src="{{ $image->url() }}" alt="Foto {{ $loop->iteration }}">
                                <label class="photo-remove" for="remove_{{ $image->id }}" title="Hapus / batal hapus foto">
                                    <i class="bi bi-trash" aria-hidden="true"></i><span class="visually-hidden">Hapus foto {{ $loop->iteration }}</span>
                                </label>
                                <label class="photo-cover">
                                    <input type="radio" name="cover" value="{{ $image->id }}" autocomplete="off" @checked((string) $cover === (string) $image->id)> Utama
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <template>
                        <div class="photo-tile">
                            <img src="" alt="Foto baru">
                            <button type="button" class="photo-remove" data-photo-remove title="Batalkan foto ini">
                                <i class="bi bi-x-lg" aria-hidden="true"></i><span class="visually-hidden">Batalkan foto ini</span>
                            </button>
                            <label class="photo-cover"><input type="radio" name="cover" value=""> Utama</label>
                        </div>
                    </template>

                    <input type="file" id="images" name="images[]" multiple accept="image/jpeg,image/png,image/webp"
                           class="form-control {{ $photoErrors->isNotEmpty() ? 'is-invalid' : '' }}">
                    @foreach ($photoErrors as $message)
                        <div class="invalid-feedback">{{ $message }}</div>
                    @endforeach
                    <div class="small text-danger" data-photo-notice role="status"></div>
                    <div class="form-text">
                        Maksimal {{ \App\Models\ProductImage::MAX_PER_PRODUCT }} foto (JPG, PNG, atau WEBP). Bisa pilih beberapa foto sekaligus; foto berukuran besar diperkecil otomatis.
                        Foto bertanda <strong>Utama</strong> tampil di daftar katalog.
                    </div>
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
