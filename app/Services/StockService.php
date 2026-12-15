<?php

namespace App\Services;

use App\Enums\StockMovementType;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Satu-satunya pintu untuk mengubah stok produk.
 * Setiap perubahan dicatat di tabel stock_movements agar dapat ditelusuri.
 */
class StockService
{
    /**
     * Tambah atau kurangi stok sebesar $quantity (positif = bertambah, negatif = berkurang).
     * Harus dipanggil di dalam DB::transaction bila digabung dengan operasi lain.
     */
    public function change(
        Product $product,
        int $quantity,
        StockMovementType $type,
        ?User $user = null,
        ?string $note = null,
        ?int $saleId = null,
    ): StockMovement {
        return DB::transaction(function () use ($product, $quantity, $type, $user, $note, $saleId) {
            // Kunci baris produk agar dua transaksi bersamaan tidak membuat stok minus
            $locked = Product::whereKey($product->getKey())->lockForUpdate()->firstOrFail();

            $before = $locked->stock;
            $after = $before + $quantity;

            if ($after < 0) {
                throw new InsufficientStockException($locked, $quantity * -1);
            }

            $locked->forceFill(['stock' => $after])->save();
            $product->setRawAttributes($locked->getAttributes(), true);

            return StockMovement::create([
                'product_id' => $locked->id,
                'user_id' => $user?->id,
                'sale_id' => $saleId,
                'type' => $type,
                'quantity' => $quantity,
                'stock_before' => $before,
                'stock_after' => $after,
                'note' => $note,
            ]);
        });
    }

    /** Stok opname: set stok menjadi jumlah fisik yang dihitung. */
    public function adjustTo(Product $product, int $physicalStock, User $user, ?string $note = null): ?StockMovement
    {
        if ($physicalStock < 0) {
            throw new InvalidArgumentException('Stok fisik tidak boleh negatif.');
        }

        return DB::transaction(function () use ($product, $physicalStock, $user, $note) {
            $current = Product::whereKey($product->getKey())->lockForUpdate()->value('stock');
            $difference = $physicalStock - $current;

            if ($difference === 0) {
                return null;
            }

            return $this->change($product, $difference, StockMovementType::Adjustment, $user, $note);
        });
    }
}
