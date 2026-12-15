@extends('layouts.app')

@section('title', 'Nota '.$sale->invoice_number)

@section('content')
<div class="d-flex flex-wrap gap-2 mb-3 no-print">
    <a href="{{ route('pos.create') }}" class="btn btn-primary"><i class="bi bi-cart-plus"></i> Transaksi Baru</a>
    <button type="button" onclick="window.print()" class="btn btn-outline-primary"><i class="bi bi-printer"></i> Cetak Nota</button>
    <a href="{{ route('sales.index') }}" class="btn btn-outline-secondary"><i class="bi bi-list"></i> Riwayat Transaksi</a>
</div>

<div class="card border shadow-sm receipt mx-auto">
    <div class="card-body">
        <div class="text-center mb-2">
            <div class="fw-bold fs-5">{{ strtoupper(config('leather.name')) }}</div>
            <div class="small">{{ config('leather.address') }}</div>
            <div class="small">WA +{{ config('leather.whatsapp') }}</div>
        </div>
        <hr class="border-dark border-dashed my-2" style="border-top-style: dashed">

        <table class="w-100 small">
            <tr><td>No. Nota</td><td class="text-end">{{ $sale->invoice_number }}</td></tr>
            <tr><td>Tanggal</td><td class="text-end">{{ $sale->created_at->format('d/m/Y H:i') }}</td></tr>
            <tr><td>Kasir</td><td class="text-end">{{ $sale->user->name }}</td></tr>
            @if ($sale->customer_name)
                <tr><td>Pelanggan</td><td class="text-end">{{ $sale->customer_name }}</td></tr>
            @endif
        </table>
        <hr class="my-2" style="border-top-style: dashed">

        @foreach ($sale->items as $item)
            <div>{{ $item->product_name }}</div>
            <div class="d-flex justify-content-between mb-1">
                <span>{{ $item->quantity }} × {{ number_format($item->price, 0, ',', '.') }}</span>
                <span>{{ number_format($item->subtotal, 0, ',', '.') }}</span>
            </div>
        @endforeach
        <hr class="my-2" style="border-top-style: dashed">

        <div class="d-flex justify-content-between fw-bold"><span>TOTAL</span><span>{{ rupiah($sale->total) }}</span></div>
        <div class="d-flex justify-content-between"><span>Bayar ({{ $sale->payment_method->label() }})</span><span>{{ rupiah($sale->paid_amount) }}</span></div>
        <div class="d-flex justify-content-between"><span>Kembali</span><span>{{ rupiah($sale->change_amount) }}</span></div>

        @if ($sale->note)
            <hr class="my-2" style="border-top-style: dashed">
            <div class="small">Catatan: {{ $sale->note }}</div>
        @endif

        <hr class="my-2" style="border-top-style: dashed">
        <div class="text-center small">
            Terima kasih telah berbelanja<br>di {{ config('leather.name') }}
        </div>
    </div>
</div>
@endsection
