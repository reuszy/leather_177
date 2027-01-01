<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Katalog Produk') — {{ config('leather.name') }}</title>
    <meta name="description" content="@yield('description', 'E-catalog Leather 177 Cirebon: tas kulit, dompet kulit, ikat pinggang, aksesoris, dan mebel kulit.')">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex flex-column min-vh-100">
    <header class="site-header sticky-top">
        <div class="container site-header-inner">
            <a class="site-logo brand-logo" href="{{ route('catalog.index') }}">
                <i class="bi bi-bag-fill" aria-hidden="true"></i> {{ config('leather.name') }}
            </a>

            <form method="GET" action="{{ route('catalog.index') }}" class="site-search" role="search">
                {{-- Pencarian di halaman katalog tetap memakai kategori dan urutan yang sedang dipilih --}}
                @if (request()->routeIs('catalog.index'))
                    @foreach (array_filter(request()->only('kategori', 'urut')) as $name => $value)
                        <input type="hidden" name="{{ $name }}" value="{{ $value }}">
                    @endforeach
                @endif
                <i class="bi bi-search" aria-hidden="true"></i>
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk, misalnya: sofa" aria-label="Cari produk" enterkeyhint="search">
            </form>

            <a class="btn btn-whatsapp rounded-pill site-contact" href="{{ whatsapp_url('Halo Leather 177, saya ingin bertanya tentang produk.') }}" target="_blank" rel="noopener">
                <i class="bi bi-whatsapp" aria-hidden="true"></i> Hubungi Kami
            </a>
        </div>
    </header>

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <footer class="bg-dark text-white-50 py-4 mt-5">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="text-white fw-semibold mb-1">{{ config('leather.name') }}</div>
                    <div class="small">Produk kulit asli buatan pengrajin Cirebon.</div>
                    <div class="small"><i class="bi bi-geo-alt"></i> {{ config('leather.address') }}</div>
                    <div class="small"><i class="bi bi-clock"></i> {{ config('leather.opening_hours') }}</div>
                </div>
                <div class="col-md-6 text-md-end small">
                    <div>Pemesanan dan pesanan khusus (custom order) melalui WhatsApp.</div>
                    <a class="link-light" href="{{ whatsapp_url() }}" target="_blank" rel="noopener">
                        <i class="bi bi-whatsapp"></i> +{{ config('leather.whatsapp') }}
                    </a>
                    <div class="mt-2"><a class="link-secondary" href="{{ route('login') }}">Masuk staf</a></div>
                </div>
            </div>
            <div class="small text-center mt-3">&copy; {{ date('Y') }} {{ config('leather.name') }}</div>
        </div>
    </footer>
</body>
</html>
