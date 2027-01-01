{{-- Navigasi halaman e-catalog. Jumlah produk sudah tampil di atas daftar, jadi tidak diulang di sini. --}}
@if ($paginator->hasPages())
    <nav class="page-nav" aria-label="Halaman katalog">
        @if ($paginator->onFirstPage())
            <span class="page-nav-item disabled" aria-hidden="true"><i class="bi bi-chevron-left"></i></span>
        @else
            <a class="page-nav-item" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="Halaman sebelumnya"><i class="bi bi-chevron-left" aria-hidden="true"></i></a>
        @endif

        @foreach ($elements as $element)
            @if (is_string($element))
                <span class="page-nav-item disabled" aria-hidden="true">{{ $element }}</span>
            @else
                @foreach ($element as $page => $url)
                    @if ($page === $paginator->currentPage())
                        <span class="page-nav-item active" aria-current="page">{{ $page }}</span>
                    @else
                        <a class="page-nav-item" href="{{ $url }}" aria-label="Halaman {{ $page }}">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        @if ($paginator->hasMorePages())
            <a class="page-nav-item" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="Halaman berikutnya"><i class="bi bi-chevron-right" aria-hidden="true"></i></a>
        @else
            <span class="page-nav-item disabled" aria-hidden="true"><i class="bi bi-chevron-right"></i></span>
        @endif
    </nav>
@endif
