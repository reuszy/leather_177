<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('leather.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin">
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
    <aside class="sidebar d-none d-lg-flex">
        @include('layouts.partials.sidebar')
    </aside>

    <div class="flex-grow-1" style="min-width: 0">
        {{-- Bar atas hanya di HP/tablet --}}
        <header class="site-header sticky-top d-lg-none no-print">
            <div class="d-flex align-items-center justify-content-between px-3 py-2">
                <a class="site-logo brand-logo" href="{{ route('dashboard') }}">
                    <i class="bi bi-bag-fill" aria-hidden="true"></i> {{ config('leather.name') }}
                </a>
                <button class="btn btn-icon fs-4" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMobile" aria-label="Buka menu">
                    <i class="bi bi-list" aria-hidden="true"></i>
                </button>
            </div>
        </header>

        <main class="admin-main">
            @include('layouts.partials.alerts')
            @yield('content')
        </main>
    </div>
</div>

{{-- Sidebar HP/tablet --}}
<div class="offcanvas offcanvas-start sidebar" tabindex="-1" id="sidebarMobile" aria-label="Menu">
    <button type="button" class="btn-close position-absolute top-0 end-0 m-3" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    @include('layouts.partials.sidebar')
</div>

@stack('scripts')
</body>
</html>
