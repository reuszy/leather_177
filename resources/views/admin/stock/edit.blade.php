@extends('layouts.app')

@section('title', 'Ubah Stok')

@section('content')
<a href="{{ route('admin.stock.index') }}" class="small"><i class="bi bi-arrow-left"></i> Kembali ke daftar stok</a>
<h1 class="h4 mt-2 mb-3">Ubah Stok: {{ $product->name }}</h1>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-body d-flex align-items-center gap-3">
                @include('partials.product-image', ['product' => $product, 'class' => 'table-thumb'])
                <div>
                    <div class="small text-muted">{{ $product->sku }} · {{ $product->category->name }}</div>
                    <div>Stok saat ini</div>
                    <div class="fs-2 fw-bold text-{{ $product->availabilityBadge() }}">{{ $product->stock }}</div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.stock.update', $product) }}" novalidate>
                    @csrf
                    @php $type = old('type', 'in'); @endphp
                    <div class="mb-3">
                        <label class="form-label">Jenis Perubahan</label>
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="type" id="typeIn" value="in" @checked($type === 'in')>
                            <label class="form-check-label" for="typeIn">
                                <strong>Barang masuk</strong>
                                <span class="d-block small text-muted">Menambah stok, misalnya hasil produksi atau kiriman pengrajin.</span>
                            </label>
                        </div>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="radio" name="type" id="typeAdj" value="adjustment" @checked($type === 'adjustment')>
                            <label class="form-check-label" for="typeAdj">
                                <strong>Stok opname (penyesuaian)</strong>
                                <span class="d-block small text-muted">Isi dengan jumlah stok fisik hasil hitung. Sistem akan mencatat selisihnya.</span>
                            </label>
                        </div>
                        @error('type') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="quantity" class="form-label" id="quantityLabel">Jumlah</label>
                        <input type="number" id="quantity" name="quantity" value="{{ old('quantity') }}" min="0"
                               class="form-control form-control-lg @error('quantity') is-invalid @enderror" required>
                        @error('quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="note" class="form-label">Keterangan</label>
                        <input type="text" id="note" name="note" value="{{ old('note') }}" maxlength="255"
                               class="form-control @error('note') is-invalid @enderror" placeholder="Opsional, misalnya: kiriman pengrajin">
                        @error('note') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-save"></i> Simpan Perubahan Stok</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold">10 Perubahan Stok Terakhir</div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr><th>Waktu</th><th>Jenis</th><th class="text-center">Perubahan</th><th class="text-center">Stok</th><th class="d-none d-md-table-cell">Oleh</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($movements as $m)
                            <tr>
                                <td class="small text-nowrap">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                                <td>
                                    <span class="badge text-bg-{{ $m->type->badge() }}">{{ $m->type->label() }}</span>
                                    @if ($m->note) <div class="small text-muted">{{ $m->note }}</div> @endif
                                </td>
                                <td class="text-center fw-semibold {{ $m->quantity >= 0 ? 'text-success' : 'text-danger' }}">{{ $m->quantity > 0 ? '+' : '' }}{{ $m->quantity }}</td>
                                <td class="text-center small text-nowrap">{{ $m->stock_before }} → {{ $m->stock_after }}</td>
                                <td class="small d-none d-md-table-cell">{{ $m->user?->name ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">Belum ada perubahan stok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (() => {
        const label = document.getElementById('quantityLabel');
        const update = () => {
            const adj = document.getElementById('typeAdj').checked;
            label.textContent = adj ? 'Jumlah stok fisik saat ini' : 'Jumlah barang masuk';
        };
        document.querySelectorAll('input[name="type"]').forEach(el => el.addEventListener('change', update));
        update();
    })();
</script>
@endpush
