{{-- Gambar produk atau placeholder bila belum ada foto. Variabel: $product, $class (opsional) --}}
@if ($product->imageUrl())
    <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="{{ $class ?? 'product-thumb' }}" loading="lazy">
@else
    <div class="{{ ($class ?? 'product-thumb') === 'product-thumb' ? 'product-thumb-placeholder' : 'table-thumb product-thumb-placeholder fs-5' }}" role="img" aria-label="{{ $product->name }}">
        <i class="bi bi-bag"></i>
    </div>
@endif
