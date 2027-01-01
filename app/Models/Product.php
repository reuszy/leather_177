<?php

namespace App\Models;

use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['category_id', 'sku', 'name', 'slug', 'description', 'price', 'is_active'])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;

    /** Batas stok yang dianggap menipis. */
    public const LOW_STOCK = 3;

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'stock' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** Semua foto produk, foto utama di urutan pertama. */
    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order')->orderBy('id');
    }

    /** Foto utama yang tampil di kartu katalog, POS, dan daftar produk. */
    public function coverImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->ofMany(['sort_order' => 'min', 'id' => 'min']);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }

    public function saleItems(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true);
    }

    public function scopeSearch(Builder $query, ?string $term): void
    {
        if (filled($term)) {
            $query->where(function (Builder $q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('sku', 'like', "%{$term}%");
            });
        }
    }

    public function imageUrl(): ?string
    {
        return $this->coverImage?->url();
    }

    public function isLowStock(): bool
    {
        return $this->stock > 0 && $this->stock <= self::LOW_STOCK;
    }

    /** Label ketersediaan untuk e-catalog. */
    public function availabilityLabel(): string
    {
        return match (true) {
            $this->stock <= 0 => 'Stok habis',
            $this->isLowStock() => "Stok terbatas ({$this->stock})",
            default => "Tersedia ({$this->stock})",
        };
    }

    public function availabilityBadge(): string
    {
        return match (true) {
            $this->stock <= 0 => 'danger',
            $this->isLowStock() => 'warning',
            default => 'success',
        };
    }

    /** Tautan WhatsApp dengan pesan otomatis berisi nama produk. */
    public function whatsappUrl(): string
    {
        $message = "Halo Leather 177, saya tertarik dengan produk *{$this->name}* (kode {$this->sku}).\n"
            .route('catalog.show', $this->slug)
            ."\nApakah masih tersedia?";

        return whatsapp_url($message);
    }
}
