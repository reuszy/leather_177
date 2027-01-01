@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 fw-bold mb-0">Laporan Penjualan</h1>
        <div class="text-muted">Periode {{ $from->translatedFormat('d F Y') }} – {{ $to->translatedFormat('d F Y') }}</div>
    </div>
    <button type="button" onclick="window.print()" class="btn btn-outline-primary no-print"><i class="bi bi-printer"></i> Cetak Laporan</button>
</div>

@php
    $today = today()->toDateString();
    $ranges = [
        'Hari ini' => [$today, $today],
        '7 hari' => [today()->subDays(6)->toDateString(), $today],
        'Bulan ini' => [today()->startOfMonth()->toDateString(), $today],
    ];
    // Tanpa pilihan tanggal, laporan menampilkan bulan ini
    $activeRange = request()->hasAny(['dari', 'sampai'])
        ? array_search([$from->toDateString(), $to->toDateString()], $ranges, true)
        : 'Bulan ini';
@endphp
<div class="filter-bar no-print">
    <nav class="category-pills" aria-label="Pilihan periode">
        @foreach ($ranges as $label => $range)
            <a href="{{ route('admin.reports.index', ['dari' => $range[0], 'sampai' => $range[1]]) }}"
               class="category-pill {{ $label === $activeRange ? 'active' : '' }}" @if ($label === $activeRange) aria-current="true" @endif>{{ $label }}</a>
        @endforeach
    </nav>
    <form method="GET" class="filter-dates ms-lg-auto" novalidate>
        <input type="date" name="dari" value="{{ request('dari', $from->toDateString()) }}" class="form-control @error('dari') is-invalid @enderror" aria-label="Dari tanggal">
        <span class="text-muted">–</span>
        <input type="date" name="sampai" value="{{ request('sampai', $to->toDateString()) }}" class="form-control @error('sampai') is-invalid @enderror" aria-label="Sampai tanggal">
        <button class="btn btn-outline-primary">Tampilkan</button>
    </form>
</div>
@if ($errors->hasAny(['dari', 'sampai']))
    <div class="text-danger small mb-3 no-print">{{ $errors->first('dari') ?: $errors->first('sampai') }}</div>
@endif

@include('partials.stats', ['stats' => [
    'Total pendapatan' => rupiah($summary['revenue']),
    'Jumlah transaksi' => number_format($summary['transactions'], 0, ',', '.'),
    'Barang terjual' => number_format($summary['items'], 0, ',', '.'),
    'Rata-rata per transaksi' => rupiah($summary['average']),
]])

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card panel h-100">
            <div class="card-header fw-semibold">Rekap Harian</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Tanggal</th><th class="text-center">Transaksi</th><th class="text-end">Pendapatan</th></tr></thead>
                    <tbody>
                        @forelse ($daily as $row)
                            <tr>
                                <td>{{ \Illuminate\Support\Carbon::parse($row->day)->translatedFormat('D, d M Y') }}</td>
                                <td class="text-center">{{ $row->transactions }}</td>
                                <td class="text-end">{{ rupiah($row->revenue) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">Tidak ada penjualan pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card panel mb-3">
            <div class="card-header fw-semibold">Produk Terlaris</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>#</th><th>Produk</th><th class="text-center">Terjual</th><th class="text-end">Pendapatan</th></tr></thead>
                    <tbody>
                        @forelse ($topProducts as $i => $row)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $row->product_name }}</td>
                                <td class="text-center">{{ $row->qty }}</td>
                                <td class="text-end">{{ rupiah($row->revenue) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card panel">
            <div class="card-header fw-semibold">Per Metode Pembayaran</div>
            <ul class="list-group list-group-flush">
                @forelse ($byPayment as $row)
                    <li class="list-group-item d-flex justify-content-between">
                        <span>{{ $row['label'] }} <span class="text-muted small">({{ $row['transactions'] }} transaksi)</span></span>
                        <span class="fw-semibold">{{ rupiah($row['revenue']) }}</span>
                    </li>
                @empty
                    <li class="list-group-item text-muted">Belum ada data.</li>
                @endforelse
            </ul>
        </div>
    </div>
</div>

<div class="card panel">
    <div class="card-header fw-semibold">Daftar Transaksi</div>
    <div class="table-responsive">
        <table class="table table-hover table-sm align-middle mb-0">
            <thead>
                <tr><th>No. Nota</th><th>Waktu</th><th class="d-none d-md-table-cell">Kasir</th><th class="text-center">Item</th><th class="d-none d-sm-table-cell">Pembayaran</th><th class="text-end">Total</th></tr>
            </thead>
            <tbody>
                @forelse ($transactions as $sale)
                    <tr>
                        <td><a href="{{ route('sales.show', $sale) }}">{{ $sale->invoice_number }}</a></td>
                        <td class="small text-nowrap">{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                        <td class="d-none d-md-table-cell">{{ $sale->user->name }}</td>
                        <td class="text-center">{{ $sale->items_sum_quantity }}</td>
                        <td class="d-none d-sm-table-cell">{{ $sale->payment_method->label() }}</td>
                        <td class="text-end">{{ rupiah($sale->total) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-3">Tidak ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3 no-print">{{ $transactions->links() }}</div>
@endsection
