<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProductImageService
{
    /**
     * Menyimpan foto baru, menghapus foto yang dipilih, lalu menata ulang urutan foto.
     *
     * @param  array<int, UploadedFile>  $uploads
     * @param  array<int, int|string>  $removeIds
     * @param  string|null  $cover  Foto utama: ID foto lama ("12") atau indeks foto baru ("new-0")
     */
    public function sync(Product $product, array $uploads = [], array $removeIds = [], ?string $cover = null): void
    {
        $stored = [];

        try {
            DB::transaction(function () use ($product, $uploads, $removeIds, $cover, &$stored) {
                $removed = $product->images()->whereKey($removeIds)->get();
                ProductImage::whereKey($removed->modelKeys())->delete();

                $images = $product->images()->get()->keyBy(fn (ProductImage $image) => (string) $image->id);

                foreach (array_values($uploads) as $index => $file) {
                    $stored[] = $path = $file->store('products', 'public');
                    $images->put("new-{$index}", $product->images()->make(['path' => $path]));
                }

                // Foto utama di urutan pertama; urutan foto lainnya tetap
                if ($cover !== null && $images->has($cover)) {
                    $images = collect([$images->pull($cover)])->concat($images->values());
                }

                $images->values()->each(fn (ProductImage $image, int $order) => $image->fill(['sort_order' => $order])->save());

                $this->deleteFiles($removed->pluck('path')->all());
            });
        } catch (Throwable $e) {
            Storage::disk('public')->delete($stored);

            throw $e;
        }

        $product->unsetRelation('images')->unsetRelation('coverImage');
    }

    /** Berkas baru dihapus setelah perubahan basis data benar-benar tersimpan. */
    public function deleteFiles(array $paths): void
    {
        if ($paths) {
            DB::afterCommit(fn () => Storage::disk('public')->delete($paths));
        }
    }
}
