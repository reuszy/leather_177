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

    <footer class="site-footer mt-5">
        <div class="container">
            <div class="site-footer-main">
                <div>
                    <a class="site-logo brand-logo" href="{{ route('catalog.index') }}">
                        <i class="bi bi-bag-fill" aria-hidden="true"></i> {{ config('leather.name') }}
                    </a>
                    <p class="mb-0 mt-1">Produk kulit asli buatan pengrajin Cirebon.</p>
                </div>
                <ul class="site-footer-info">
                    <li><i class="bi bi-geo-alt" aria-hidden="true"></i> {{ config('leather.address') }}</li>
                    <li><i class="bi bi-clock" aria-hidden="true"></i> {{ config('leather.opening_hours') }}</li>
                    <li>
                        <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener" aria-label="WhatsApp +{{ config('leather.whatsapp') }}">
                            <i class="bi bi-whatsapp" aria-hidden="true"></i> +{{ config('leather.whatsapp') }}
                        </a>
                    </li>
                </ul>
            </div>
            <div class="site-footer-bottom">
                <span>&copy; {{ date('Y') }} {{ config('leather.name') }}</span>
                <a href="{{ route('login') }}">Masuk staf</a>
            </div>
        </div>
    </footer>
</body>
</html>
