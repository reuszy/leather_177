@extends('layouts.public')

@section('title', $product->name)
@section('description', \Illuminate\Support\Str::limit(strip_tags($product->description), 150))

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('catalog.index') }}">Katalog</a></li>
            <li class="breadcrumb-item"><a href="{{ route('catalog.index', ['kategori' => $product->category->slug]) }}">{{ $product->category->name }}</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $product->name }}</li>
        </ol>
    </nav>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="rounded-3 overflow-hidden shadow-sm">
                @include('partials.product-image', ['product' => $product])
            </div>
        </div>
        <div class="col-md-6">
            <div class="text-muted">{{ $product->category->name }} · Kode {{ $product->sku }}</div>
            <h1 class="h3 fw-bold mt-1">{{ $product->name }}</h1>
            <div class="fs-3 fw-bold text-brand mb-2">{{ rupiah($product->price) }}</div>
            <span class="badge fs-6 text-bg-{{ $product->availabilityBadge() }} mb-3">{{ $product->availabilityLabel() }}</span>

            @if ($product->description)
                <h2 class="h6 mt-3">Deskripsi</h2>
                <p class="text-body-secondary" style="white-space: pre-line">{{ $product->description }}</p>
            @endif

            <div class="d-grid gap-2 mt-4">
                <a href="{{ $product->whatsappUrl() }}" target="_blank" rel="noopener" class="btn btn-whatsapp btn-lg">
                    <i class="bi bi-whatsapp"></i> {{ $product->stock > 0 ? 'Pesan via WhatsApp' : 'Tanya Ketersediaan via WhatsApp' }}
                </a>
                <a href="{{ route('catalog.index') }}" class="btn btn-outline-primary">
                    <i class="bi bi-arrow-left"></i> Kembali ke Katalog
                </a>
            </div>
            <p class="small text-muted mt-3 mb-0">
                <i class="bi bi-info-circle"></i> Pemesanan, pembayaran, dan pesanan khusus dilakukan melalui WhatsApp atau langsung di toko.
            </p>
        </div>
    </div>

    @if ($related->isNotEmpty())
        <h2 class="h5 mt-5 mb-3">Produk Lain di {{ $product->category->name }}</h2>
        <div class="row row-cols-2 row-cols-md-4 g-3">
            @foreach ($related as $item)
                <div class="col">
                    <a href="{{ route('catalog.show', $item) }}" class="card h-100 border-0 shadow-sm product-card text-decoration-none text-body overflow-hidden">
                        @include('partials.product-image', ['product' => $item])
                        <div class="card-body p-2 p-md-3">
                            <div class="small">{{ $item->name }}</div>
                            <div class="fw-bold text-brand">{{ rupiah($item->price) }}</div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
