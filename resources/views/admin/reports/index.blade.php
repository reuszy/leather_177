@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-0">Laporan Penjualan</h1>
        <div class="text-muted">Periode {{ $from->translatedFormat('d F Y') }} – {{ $to->translatedFormat('d F Y') }}</div>
    </div>
    <button type="button" onclick="window.print()" class="btn btn-outline-primary no-print"><i class="bi bi-printer"></i> Cetak Laporan</button>
</div>

<form method="GET" class="row g-2 mb-4 no-print" novalidate>
    <div class="col-6 col-md-3">
        <label class="form-label small mb-1" for="dari">Dari tanggal</label>
        <input type="date" id="dari" name="dari" value="{{ request('dari', $from->toDateString()) }}" class="form-control @error('dari') is-invalid @enderror">
        @error('dari') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-6 col-md-3">
        <label class="form-label small mb-1" for="sampai">Sampai tanggal</label>
        <input type="date" id="sampai" name="sampai" value="{{ request('sampai', $to->toDateString()) }}" class="form-control @error('sampai') is-invalid @enderror">
        @error('sampai') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-12 col-md-6 d-flex align-items-end gap-2 flex-wrap">
        <button class="btn btn-primary"><i class="bi bi-funnel"></i> Tampilkan</button>
        <a class="btn btn-outline-secondary" href="{{ route('admin.reports.index', ['dari' => today()->toDateString(), 'sampai' => today()->toDateString()]) }}">Hari ini</a>
        <a class="btn btn-outline-secondary" href="{{ route('admin.reports.index', ['dari' => today()->subDays(6)->toDateString(), 'sampai' => today()->toDateString()]) }}">7 hari</a>
        <a class="btn btn-outline-secondary" href="{{ route('admin.reports.index') }}">Bulan ini</a>
    </div>
</form>

<div class="row g-3 mb-4">
    @foreach ([
        ['icon' => 'cash-stack', 'label' => 'Total Pendapatan', 'value' => rupiah($summary['revenue'])],
        ['icon' => 'receipt', 'label' => 'Jumlah Transaksi', 'value' => number_format($summary['transactions'], 0, ',', '.')],
        ['icon' => 'bag-check', 'label' => 'Barang Terjual', 'value' => number_format($summary['items'], 0, ',', '.')],
        ['icon' => 'graph-up', 'label' => 'Rata-rata per Transaksi', 'value' => rupiah($summary['average'])],
    ] as $stat)
        <div class="col-6 col-xl-3">
            <div class="card border-0 shadow-sm stat-card h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="icon flex-shrink-0"><i class="bi bi-{{ $stat['icon'] }}"></i></div>
                    <div style="min-width: 0">
                        <div class="small text-muted">{{ $stat['label'] }}</div>
                        <div class="fs-5 fw-bold text-truncate">{{ $stat['value'] }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-white fw-semibold">Rekap Harian</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>Tanggal</th><th class="text-center">Transaksi</th><th class="text-end">Pendapatan</th></tr></thead>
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
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-white fw-semibold">Produk Terlaris</div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead class="table-light"><tr><th>#</th><th>Produk</th><th class="text-center">Terjual</th><th class="text-end">Pendapatan</th></tr></thead>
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
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">Per Metode Pembayaran</div>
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

<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-semibold">Daftar Transaksi</div>
    <div class="table-responsive">
        <table class="table table-hover table-sm align-middle mb-0">
            <thead class="table-light">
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
