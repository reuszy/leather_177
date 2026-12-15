@extends('layouts.public')

@section('title', $activeCategory?->name ?? 'Katalog Produk')

@section('content')
<section class="hero py-5">
    <div class="container">
        <h1 class="fw-bold mb-2">Produk Kulit Asli dari Cirebon</h1>
        <p class="lead mb-4 opacity-75">Tas, dompet, ikat pinggang, aksesoris, hingga sofa kulit. Pesan atau tanya pesanan khusus langsung lewat WhatsApp.</p>

        <form method="GET" action="{{ route('catalog.index') }}" class="row g-2" role="search">
            @if ($activeCategory)
                <input type="hidden" name="kategori" value="{{ $activeCategory->slug }}">
            @endif
            <div class="col-12 col-md-7">
                <input type="search" name="q" value="{{ request('q') }}" class="form-control form-control-lg" placeholder="Cari produk, misalnya: dompet" aria-label="Cari produk">
            </div>
            <div class="col-8 col-md-3">
                <select name="urut" class="form-select form-select-lg" aria-label="Urutkan">
                    <option value="">Terbaru</option>
                    <option value="termurah" @selected(request('urut') === 'termurah')>Harga termurah</option>
                    <option value="termahal" @selected(request('urut') === 'termahal')>Harga termahal</option>
                </select>
            </div>
            <div class="col-4 col-md-2 d-grid">
                <button class="btn btn-light btn-lg" type="submit"><i class="bi bi-search"></i> Cari</button>
            </div>
        </form>
    </div>
</section>

<div class="container py-4">
    <div class="d-flex gap-2 category-pills pb-2 mb-3">
        <a href="{{ route('catalog.index', request()->only('q', 'urut')) }}"
           class="btn btn-sm rounded-pill {{ $activeCategory ? 'btn-outline-primary' : 'btn-primary' }}">Semua</a>
        @foreach ($categories as $category)
            <a href="{{ route('catalog.index', array_merge(request()->only('q', 'urut'), ['kategori' => $category->slug])) }}"
               class="btn btn-sm rounded-pill {{ $activeCategory?->is($category) ? 'btn-primary' : 'btn-outline-primary' }}">{{ $category->name }}</a>
        @endforeach
    </div>

    <div class="d-flex justify-content-between align-items-baseline mb-3">
        <h2 class="h5 mb-0">{{ $activeCategory?->name ?? 'Semua Produk' }}</h2>
        <span class="text-muted small">{{ $products->total() }} produk</span>
    </div>

    @if ($products->isEmpty())
        <div class="text-center text-muted py-5">
            <i class="bi bi-search fs-1 d-block mb-2"></i>
            Produk tidak ditemukan. Coba kata kunci lain atau
            <a href="{{ whatsapp_url('Halo Leather 177, saya mencari produk: '.request('q')) }}" target="_blank" rel="noopener">tanyakan lewat WhatsApp</a>.
        </div>
    @else
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-3">
            @foreach ($products as $product)
                <div class="col">
                    <div class="card h-100 border-0 shadow-sm product-card overflow-hidden">
                        <a href="{{ route('catalog.show', $product) }}" class="position-relative">
                            @include('partials.product-image', ['product' => $product])
                            @if ($product->stock <= 0)
                                <span class="position-absolute top-0 start-0 m-2 badge bg-danger">Habis</span>
                            @endif
                        </a>
                        <div class="card-body d-flex flex-column p-2 p-md-3">
                            <div class="small text-muted">{{ $product->category->name }}</div>
                            <a href="{{ route('catalog.show', $product) }}" class="text-decoration-none text-body stretched-link-none">
                                <h3 class="h6 mb-1">{{ $product->name }}</h3>
                            </a>
                            <div class="fw-bold text-brand mb-1">{{ rupiah($product->price) }}</div>
                            <span class="badge text-bg-{{ $product->availabilityBadge() }} align-self-start mb-2">{{ $product->availabilityLabel() }}</span>
                            <a href="{{ $product->whatsappUrl() }}" target="_blank" rel="noopener" class="btn btn-whatsapp btn-sm mt-auto">
                                <i class="bi bi-whatsapp"></i> <span class="d-none d-sm-inline">Tanya via</span> WhatsApp
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4 d-flex justify-content-center">
            {{ $products->links() }}
        </div>
    @endif

    <div class="card border-0 bg-cream mt-5">
        <div class="card-body d-md-flex align-items-center justify-content-between gap-3 p-4">
            <div>
                <h2 class="h5 mb-1">Ingin desain khusus?</h2>
                <p class="mb-md-0 text-muted">Leather 177 menerima pesanan khusus (custom order). Diskusikan model, warna, dan ukuran langsung dengan kami.</p>
            </div>
            <a href="{{ whatsapp_url('Halo Leather 177, saya ingin konsultasi pesanan khusus (custom order).') }}" target="_blank" rel="noopener" class="btn btn-whatsapp btn-lg flex-shrink-0">
                <i class="bi bi-whatsapp"></i> Konsultasi Custom Order
            </a>
        </div>
    </div>
</div>
@endsection
