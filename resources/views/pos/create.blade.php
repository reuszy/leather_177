@extends('layouts.app')

@section('title', 'Kasir (POS)')

@section('content')
@if ($errors->any())
    <div class="alert alert-danger">
        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-triangle-fill"></i> Transaksi belum tersimpan:</div>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-3">
    {{-- Daftar produk --}}
    <div class="col-lg-7 col-xl-8">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row g-2 mb-3">
                    <div class="col-md-7">
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-search"></i></span>
                            <input type="search" id="posSearch" class="form-control" placeholder="Cari nama / kode produk, tekan Enter untuk menambah" autofocus autocomplete="off">
                        </div>
                    </div>
                    <div class="col-md-5">
                        <select id="posCategory" class="form-select" aria-label="Filter kategori">
                            <option value="">Semua kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="pos-products">
                    <div id="posProductList" class="row row-cols-2 row-cols-sm-3 row-cols-xl-4 g-2"></div>
                    <div id="posEmpty" class="text-center text-muted py-5 d-none">Produk tidak ditemukan.</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Keranjang --}}
    <div class="col-lg-5 col-xl-4">
        <form method="POST" action="{{ route('pos.store') }}" id="posForm" class="card border-0 shadow-sm position-sticky" style="top: 72px" novalidate>
            @csrf
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span class="fw-semibold"><i class="bi bi-cart3"></i> Keranjang</span>
                <button type="button" id="posClear" class="btn btn-sm btn-link text-danger p-0">Kosongkan</button>
            </div>

            <ul id="posCart" class="list-group list-group-flush" style="max-height: 40vh; overflow-y: auto"></ul>
            <div id="posCartEmpty" class="text-center text-muted py-4 small">Belum ada barang. Klik produk untuk menambahkan.</div>

            <div class="card-body border-top">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <span class="fs-5">Total</span>
                    <span class="fs-4 fw-bold text-brand" id="posTotal">Rp 0</span>
                </div>

                <div class="mb-2">
                    <label class="form-label small mb-1">Metode Pembayaran</label>
                    <div class="btn-group w-100" role="group">
                        @foreach ($paymentMethods as $method)
                            <input type="radio" class="btn-check" name="payment_method" id="pay-{{ $method->value }}" value="{{ $method->value }}"
                                   @checked(old('payment_method', 'cash') === $method->value)>
                            <label class="btn btn-outline-primary" for="pay-{{ $method->value }}">{{ $method->label() }}</label>
                        @endforeach
                    </div>
                </div>

                <div id="cashFields">
                    <label for="paid_amount" class="form-label small mb-1">Uang Dibayar (Rp)</label>
                    <input type="number" id="paid_amount" name="paid_amount" value="{{ old('paid_amount') }}" min="0" step="1000"
                           class="form-control form-control-lg mb-2" inputmode="numeric">
                    <div class="d-flex flex-wrap gap-1 mb-2" id="quickCash">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-cash="exact">Uang pas</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-cash="50000">50rb</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-cash="100000">100rb</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-cash="500000">500rb</button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-cash="1000000">1jt</button>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Kembalian</span>
                        <span class="fw-bold" id="posChange">Rp 0</span>
                    </div>
                </div>

                <details class="mt-3" @if (old('customer_name') || old('note')) open @endif>
                    <summary class="small text-muted">Nama pelanggan &amp; catatan (opsional)</summary>
                    <input type="text" name="customer_name" value="{{ old('customer_name') }}" maxlength="100" class="form-control form-control-sm mt-2" placeholder="Nama pelanggan">
                    <input type="text" name="note" value="{{ old('note') }}" maxlength="255" class="form-control form-control-sm mt-2" placeholder="Catatan">
                </details>

                <div id="posItemsInputs"></div>

                <button type="submit" id="posSubmit" class="btn btn-primary btn-lg w-100 mt-3" disabled>
                    <i class="bi bi-check2-circle"></i> Simpan Transaksi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const products = @json($products);
    const oldItems = @json(array_values(old('items', [])));

    const byId = new Map(products.map(p => [p.id, p]));
    const cart = new Map(); // product_id -> qty

    const el = (id) => document.getElementById(id);
    const rupiah = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    const escapeHtml = (s) => String(s).replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));

    function filtered() {
        const term = el('posSearch').value.trim().toLowerCase();
        const cat = el('posCategory').value;
        return products.filter(p =>
            (!cat || String(p.category_id) === cat) &&
            (!term || p.name.toLowerCase().includes(term) || p.sku.toLowerCase().includes(term))
        );
    }

    function renderProducts() {
        const list = filtered();
        el('posEmpty').classList.toggle('d-none', list.length > 0);
        el('posProductList').innerHTML = list.map(p => {
            const inCart = cart.get(p.id) || 0;
            const left = p.stock - inCart;
            const disabled = left <= 0;
            const img = p.image
                ? `<img src="${escapeHtml(p.image)}" class="product-thumb rounded-top" alt="">`
                : `<div class="product-thumb-placeholder rounded-top fs-2"><i class="bi bi-bag"></i></div>`;
            return `
                <div class="col">
                    <button type="button" class="card h-100 w-100 text-start pos-product border ${disabled ? 'opacity-50' : ''}"
                            data-id="${p.id}" ${disabled ? 'disabled' : ''}>
                        ${img}
                        <div class="card-body p-2">
                            <div class="small fw-semibold lh-sm">${escapeHtml(p.name)}</div>
                            <div class="small text-muted">${escapeHtml(p.sku)}</div>
                            <div class="fw-bold text-brand small">${rupiah(p.price)}</div>
                            <span class="badge ${left <= 0 ? 'text-bg-danger' : (left <= 3 ? 'text-bg-warning' : 'text-bg-light')}">Sisa ${left}</span>
                        </div>
                    </button>
                </div>`;
        }).join('');
    }

    function total() {
        let sum = 0;
        cart.forEach((qty, id) => sum += byId.get(id).price * qty);
        return sum;
    }

    function isCash() {
        return document.querySelector('input[name="payment_method"]:checked')?.value === 'cash';
    }

    function renderCart() {
        const rows = [];
        const inputs = [];
        let i = 0;
        cart.forEach((qty, id) => {
            const p = byId.get(id);
            rows.push(`
                <li class="list-group-item">
                    <div class="d-flex justify-content-between gap-2">
                        <div class="small fw-semibold">${escapeHtml(p.name)}</div>
                        <button type="button" class="btn btn-sm btn-link text-danger p-0" data-remove="${id}" aria-label="Hapus"><i class="bi bi-x-lg"></i></button>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-1">
                        <div class="input-group input-group-sm" style="width: 120px">
                            <button type="button" class="btn btn-outline-secondary" data-dec="${id}">−</button>
                            <input type="number" class="form-control text-center" value="${qty}" min="1" max="${p.stock}" data-qty="${id}" aria-label="Jumlah">
                            <button type="button" class="btn btn-outline-secondary" data-inc="${id}" ${qty >= p.stock ? 'disabled' : ''}>+</button>
                        </div>
                        <div class="text-end">
                            <div class="small text-muted">${rupiah(p.price)} × ${qty}</div>
                            <div class="fw-semibold">${rupiah(p.price * qty)}</div>
                        </div>
                    </div>
                </li>`);
            inputs.push(`<input type="hidden" name="items[${i}][product_id]" value="${id}"><input type="hidden" name="items[${i}][quantity]" value="${qty}">`);
            i++;
        });

        el('posCart').innerHTML = rows.join('');
        el('posItemsInputs').innerHTML = inputs.join('');
        el('posCartEmpty').classList.toggle('d-none', cart.size > 0);
        el('posTotal').textContent = rupiah(total());
        updatePayment();
        renderProducts();
    }

    function updatePayment() {
        const cash = isCash();
        el('cashFields').classList.toggle('d-none', !cash);
        el('paid_amount').disabled = !cash;

        const t = total();
        const paid = Number(el('paid_amount').value || 0);
        const change = paid - t;
        el('posChange').textContent = cash && paid ? (change >= 0 ? rupiah(change) : 'Kurang ' + rupiah(-change)) : 'Rp 0';
        el('posChange').classList.toggle('text-danger', cash && paid > 0 && change < 0);

        el('posSubmit').disabled = cart.size === 0 || (cash && paid < t);
    }

    function setQty(id, qty) {
        const p = byId.get(id);
        if (!p) return;
        qty = Math.max(0, Math.min(qty, p.stock));
        if (qty === 0) cart.delete(id); else cart.set(id, qty);
        renderCart();
    }

    function add(id) {
        setQty(id, (cart.get(id) || 0) + 1);
    }

    // Event
    el('posProductList').addEventListener('click', (e) => {
        const btn = e.target.closest('[data-id]');
        if (btn) add(Number(btn.dataset.id));
    });
    el('posCart').addEventListener('click', (e) => {
        const t = e.target.closest('button');
        if (!t) return;
        if (t.dataset.inc) add(Number(t.dataset.inc));
        if (t.dataset.dec) setQty(Number(t.dataset.dec), (cart.get(Number(t.dataset.dec)) || 0) - 1);
        if (t.dataset.remove) setQty(Number(t.dataset.remove), 0);
    });
    el('posCart').addEventListener('change', (e) => {
        if (e.target.dataset.qty) setQty(Number(e.target.dataset.qty), parseInt(e.target.value, 10) || 0);
    });
    el('posSearch').addEventListener('input', renderProducts);
    el('posSearch').addEventListener('keydown', (e) => {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        const term = el('posSearch').value.trim().toLowerCase();
        const list = filtered().filter(p => p.stock - (cart.get(p.id) || 0) > 0);
        const exact = list.find(p => p.sku.toLowerCase() === term);
        if (exact || list.length === 1) {
            add((exact || list[0]).id);
            el('posSearch').value = '';
            renderProducts();
        }
    });
    el('posCategory').addEventListener('change', renderProducts);
    el('posClear').addEventListener('click', () => { cart.clear(); renderCart(); });
    document.querySelectorAll('input[name="payment_method"]').forEach(r => r.addEventListener('change', updatePayment));
    el('paid_amount').addEventListener('input', updatePayment);
    el('quickCash').addEventListener('click', (e) => {
        const b = e.target.closest('[data-cash]');
        if (!b) return;
        el('paid_amount').value = b.dataset.cash === 'exact' ? total() : b.dataset.cash;
        updatePayment();
    });
    el('posForm').addEventListener('submit', () => {
        el('posSubmit').disabled = true; // cegah klik ganda
    });

    // Pulihkan keranjang bila validasi gagal
    oldItems.forEach(item => {
        const id = Number(item.product_id);
        if (byId.has(id)) cart.set(id, Math.min(Number(item.quantity) || 1, byId.get(id).stock));
    });
    renderCart();
})();
</script>
@endpush
