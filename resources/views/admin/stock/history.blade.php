@extends('layouts.app')

@section('title', 'Riwayat Stok')

@section('content')
<a href="{{ route('admin.stock.index') }}" class="small"><i class="bi bi-arrow-left"></i> Kembali ke daftar stok</a>
<h1 class="h4 mt-2 mb-3">Riwayat Perubahan Stok</h1>

<form method="GET" class="row g-2 mb-3">
    <div class="col-12 col-md-3">
        <select name="jenis" class="form-select">
            <option value="">Semua jenis</option>
            @foreach ($types as $type)
                <option value="{{ $type->value }}" @selected(request('jenis') === $type->value)>{{ $type->label() }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-6 col-md-3"><input type="date" name="dari" value="{{ request('dari') }}" class="form-control" aria-label="Dari tanggal"></div>
    <div class="col-6 col-md-3"><input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control" aria-label="Sampai tanggal"></div>
    <div class="col-12 col-md-3 d-grid"><button class="btn btn-outline-primary"><i class="bi bi-funnel"></i> Filter</button></div>
</form>

<div class="card border-0 shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>Waktu</th><th>Produk</th><th>Jenis</th><th class="text-center">Perubahan</th><th class="text-center">Stok</th><th>Oleh</th></tr>
            </thead>
            <tbody>
                @forelse ($movements as $m)
                    <tr>
                        <td class="small text-nowrap">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $m->product->name }} <span class="small text-muted d-block">{{ $m->product->sku }}</span></td>
                        <td>
                            <span class="badge text-bg-{{ $m->type->badge() }}">{{ $m->type->label() }}</span>
                            @if ($m->sale)
                                <a href="{{ route('sales.show', $m->sale) }}" class="small d-block">{{ $m->sale->invoice_number }}</a>
                            @elseif ($m->note)
                                <span class="small text-muted d-block">{{ $m->note }}</span>
                            @endif
                        </td>
                        <td class="text-center fw-semibold {{ $m->quantity >= 0 ? 'text-success' : 'text-danger' }}">{{ $m->quantity > 0 ? '+' : '' }}{{ $m->quantity }}</td>
                        <td class="text-center small text-nowrap">{{ $m->stock_before }} → {{ $m->stock_after }}</td>
                        <td class="small">{{ $m->user?->name ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Tidak ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $movements->links() }}</div>
@endsection
