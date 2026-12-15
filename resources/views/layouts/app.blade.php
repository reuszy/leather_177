<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('leather.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
@php
    $user = auth()->user();
    $menu = [
        ['route' => 'dashboard', 'active' => 'dashboard', 'icon' => 'speedometer2', 'label' => 'Dashboard', 'owner' => true],
        ['route' => 'pos.create', 'active' => 'pos.*', 'icon' => 'cart-check', 'label' => 'Kasir (POS)', 'owner' => false],
        ['route' => 'sales.index', 'active' => 'sales.*', 'icon' => 'receipt', 'label' => 'Riwayat Transaksi', 'owner' => false],
        ['route' => 'admin.products.index', 'active' => 'admin.products.*', 'icon' => 'box-seam', 'label' => 'Produk', 'owner' => true],
        ['route' => 'admin.categories.index', 'active' => 'admin.categories.*', 'icon' => 'tags', 'label' => 'Kategori', 'owner' => true],
        ['route' => 'admin.stock.index', 'active' => 'admin.stock.*', 'icon' => 'boxes', 'label' => 'Stok', 'owner' => true],
        ['route' => 'admin.reports.index', 'active' => 'admin.reports.*', 'icon' => 'bar-chart-line', 'label' => 'Laporan Penjualan', 'owner' => true],
    ];
@endphp

<div class="d-flex">
    {{-- Sidebar desktop --}}
    <aside class="sidebar d-none d-lg-flex flex-column flex-shrink-0 p-3 text-white">
        @include('layouts.partials.sidebar')
    </aside>

    <div class="flex-grow-1 d-flex flex-column min-vh-100" style="min-width: 0">
        <nav class="navbar bg-white border-bottom px-3 sticky-top">
            <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile" aria-label="Buka menu">
                <i class="bi bi-list"></i>
            </button>
            <span class="fw-semibold d-none d-sm-inline">@yield('title', 'Dashboard')</span>
            <div class="dropdown ms-auto">
                <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="bi bi-person-circle"></i>
                    <span class="d-none d-sm-inline">{{ $user->name }}</span>
                    <span class="badge bg-cream text-brand">{{ $user->role->label() }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="{{ route('catalog.index') }}" target="_blank"><i class="bi bi-shop"></i> Lihat E-Catalog</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right"></i> Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>

        <main class="p-3 p-md-4 flex-grow-1">
            @include('layouts.partials.alerts')
            @yield('content')
        </main>
    </div>
</div>

{{-- Sidebar HP/tablet --}}
<div class="offcanvas offcanvas-start sidebar text-white" tabindex="-1" id="sidebarMobile">
    <div class="offcanvas-header">
        <button type="button" class="btn-close btn-close-white ms-auto" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column pt-0">
        @include('layouts.partials.sidebar')
    </div>
</div>

@stack('scripts')
</body>
</html>
