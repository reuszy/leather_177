@extends('layouts.public')

@section('title', $activeCategory?->name ?? 'Katalog Produk')

@section('content')
<div class="container pt-4">
    @if (request()->filled('q'))
        <h1 class="h4 fw-bold mb-3">Hasil pencarian “{{ request('q') }}”</h1>
    @elseif ($activeCategory)
        <h1 class="h4 fw-bold mb-3">{{ $activeCategory->name }}</h1>
    @else
        <h1 class="h4 fw-bold mb-1">Produk Kulit Asli dari Cirebon</h1>
        <p class="text-muted mb-3">Furnitur dan kerajinan kulit, siap pesan atau dibuat khusus sesuai kebutuhan Anda.</p>
    @endif

    <div class="catalog-toolbar mb-4">
        <nav class="category-pills" aria-label="Kategori produk">
            <a href="{{ route('catalog.index', request()->only('q', 'urut')) }}"
               class="category-pill {{ $activeCategory ? '' : 'active' }}" @unless ($activeCategory) aria-current="true" @endunless>Semua</a>
            @foreach ($categories as $category)
                <a href="{{ route('catalog.index', array_merge(request()->only('q', 'urut'), ['kategori' => $category->slug])) }}"
                   class="category-pill {{ $activeCategory?->is($category) ? 'active' : '' }}" @if ($activeCategory?->is($category)) aria-current="true" @endif>{{ $category->name }}</a>
            @endforeach
        </nav>

        <form method="GET" action="{{ route('catalog.index') }}" class="catalog-sort">
            @foreach (array_filter(request()->only('q', 'kategori')) as $name => $value)
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
            @endforeach
            <span class="text-muted small text-nowrap">{{ $products->total() }} produk</span>
            <select name="urut" class="form-select form-select-sm" aria-label="Urutkan produk" data-autosubmit>
                <option value="">Terbaru</option>
                <option value="termurah" @selected(request('urut') === 'termurah')>Harga termurah</option>
                <option value="termahal" @selected(request('urut') === 'termahal')>Harga termahal</option>
            </select>
            <noscript><button class="btn btn-sm btn-primary" type="submit">Urutkan</button></noscript>
        </form>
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
                                <h2 class="h6 mb-1">{{ $product->name }}</h2>
                            </a>
                            <div class="fw-bold text-brand mb-1">{{ rupiah($product->price) }}</div>
                            <span class="badge text-bg-{{ $product->availabilityBadge() }} align-self-start mb-2">{{ $product->availabilityLabel() }}</span>
                            <a href="{{ $product->whatsappUrl() }}" target="_blank" rel="noopener" class="btn btn-whatsapp btn-sm mt-auto">
                                <i class="bi bi-whatsapp"></i> <span class="d-none d-sm-inline">Tanya Produk</span>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{ $products->onEachSide(1)->links('partials.catalog-pagination') }}
    @endif

    <aside class="custom-order">
        <p class="mb-0">
            <strong>Ingin desain khusus?</strong>
            <span class="text-muted">Diskusikan model, warna, dan ukurannya dengan kami.</span>
        </p>
        <a href="{{ whatsapp_url('Halo Leather 177, saya ingin konsultasi pesanan khusus (custom order).') }}" target="_blank" rel="noopener" class="btn btn-whatsapp rounded-pill site-contact">
            <i class="bi bi-whatsapp" aria-hidden="true"></i> Konsultasi Custom Order
        </a>
    </aside>
</div>
@endsection
