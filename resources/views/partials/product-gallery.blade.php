{{-- Galeri foto di halaman detail: geser (swipe), tombol panah, dan thumbnail. Variabel: $product (relasi images) --}}
@php $count = $product->images->count(); @endphp

@if ($count <= 1)
    <div class="rounded-3 overflow-hidden shadow-sm">
        @include('partials.product-image', ['product' => $product])
    </div>
@else
    <div data-gallery>
        <div id="productGallery" class="carousel slide rounded-3 overflow-hidden shadow-sm" aria-label="Foto {{ $product->name }}">
            <div class="carousel-inner">
                @foreach ($product->images as $image)
                    <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                        <img src="{{ $image->url() }}" alt="{{ $product->name }} (foto {{ $loop->iteration }} dari {{ $count }})"
                             class="product-thumb d-block" @unless ($loop->first) loading="lazy" @endunless>
                    </div>
                @endforeach
            </div>
            <button class="carousel-control-prev gallery-control" type="button" data-bs-target="#productGallery" data-bs-slide="prev">
                <span class="gallery-arrow"><i class="bi bi-chevron-left" aria-hidden="true"></i></span>
                <span class="visually-hidden">Foto sebelumnya</span>
            </button>
            <button class="carousel-control-next gallery-control" type="button" data-bs-target="#productGallery" data-bs-slide="next">
                <span class="gallery-arrow"><i class="bi bi-chevron-right" aria-hidden="true"></i></span>
                <span class="visually-hidden">Foto berikutnya</span>
            </button>
            <span class="gallery-counter" aria-live="polite"><span data-gallery-current>1</span>/{{ $count }}</span>
        </div>

        <div class="gallery-thumbs mt-2">
            @foreach ($product->images as $image)
                <button type="button" class="gallery-thumb {{ $loop->first ? 'active' : '' }}" @if ($loop->first) aria-current="true" @endif
                        data-bs-target="#productGallery" data-bs-slide-to="{{ $loop->index }}" aria-label="Lihat foto {{ $loop->iteration }}">
                    <img src="{{ $image->url() }}" alt="" loading="lazy">
                </button>
            @endforeach
        </div>
    </div>
@endif
