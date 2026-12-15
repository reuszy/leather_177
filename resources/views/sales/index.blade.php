@extends('layouts.app')

@section('title', 'Riwayat Transaksi')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h1 class="h4 mb-0">Riwayat Transaksi</h1>
        @if (auth()->user()->isCashier())
            <div class="small text-muted">Menampilkan transaksi yang Anda catat.</div>
        @endif
    </div>
    <a href="{{ route('pos.create') }}" class="btn btn-primary"><i class="bi bi-cart-plus"></i> Transaksi Baru</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-12 col-md-5">
        <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari no. nota atau nama pelanggan">
    </div>
    <div class="col-8 col-md-3">
        <input type="date" name="tanggal" value="{{ request('tanggal') }}" class="form-control" aria-label="Tanggal">
    </div>
    <div class="col-4 col-md-2 d-grid"><button class="btn btn-outline-primary"><i class="bi bi-search"></i> Cari</button></div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No. Nota</th>
                    <th>Waktu</th>
                    <th class="d-none d-md-table-cell">Kasir</th>
                    <th class="text-center d-none d-sm-table-cell">Item</th>
                    <th class="d-none d-md-table-cell">Pembayaran</th>
                    <th class="text-end">Total</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sales as $sale)
                    <tr>
                        <td class="fw-semibold">{{ $sale->invoice_number }}
                            @if ($sale->customer_name) <div class="small text-muted fw-normal">{{ $sale->customer_name }}</div> @endif
                        </td>
                        <td class="small text-nowrap">{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                        <td class="d-none d-md-table-cell">{{ $sale->user->name }}</td>
                        <td class="text-center d-none d-sm-table-cell">{{ $sale->items_sum_quantity }}</td>
                        <td class="d-none d-md-table-cell">{{ $sale->payment_method->label() }}</td>
                        <td class="text-end text-nowrap">{{ rupiah($sale->total) }}</td>
                        <td class="text-end"><a href="{{ route('sales.show', $sale) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-receipt"></i> <span class="d-none d-sm-inline">Nota</span></a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $sales->links() }}</div>
@endsection
