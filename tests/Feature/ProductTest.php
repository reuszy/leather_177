<?php

namespace Tests\Feature;

use App\Enums\PaymentMethod;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\User;
use App\Services\SaleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    protected function setUp(): void
    {
        parent::setUp();
        $this->owner = User::factory()->owner()->create();
        $this->actingAs($this->owner);
    }

    private function payload(array $override = []): array
    {
        return array_merge([
            'category_id' => Category::factory()->create()->id,
            'sku' => 'tas-001',
            'name' => 'Tas Selempang Kulit',
            'description' => 'Kulit sapi asli',
            'price' => 350000,
            'stock' => 5,
            'is_active' => '1',
        ], $override);
    }

    public function test_tambah_produk_dengan_gambar_dan_stok_awal(): void
    {
        Storage::fake('public');

        $this->post('/admin/produk', $this->payload([
            'images' => [UploadedFile::fake()->image('tas.jpg', 600, 600)],
        ]))->assertRedirect(route('admin.products.index'));

        $product = Product::firstOrFail();
        $this->assertSame('TAS-001', $product->sku);
        $this->assertSame(5, $product->stock);
        Storage::disk('public')->assertExists($product->coverImage->path);
        $this->assertDatabaseHas('stock_movements', ['product_id' => $product->id, 'type' => 'initial', 'quantity' => 5]);
    }

    public function test_validasi_produk(): void
    {
        $this->post('/admin/produk', $this->payload(['name' => '', 'price' => -1, 'sku' => 'ab c', 'category_id' => 999]))
            ->assertSessionHasErrors(['name', 'price', 'sku', 'category_id']);

        Product::factory()->create(['sku' => 'TAS-001']);
        $this->post('/admin/produk', $this->payload())->assertSessionHasErrors('sku');
    }

    public function test_file_bukan_gambar_ditolak(): void
    {
        $this->post('/admin/produk', $this->payload([
            'images' => [UploadedFile::fake()->create('virus.pdf', 100, 'application/pdf')],
        ]))->assertSessionHasErrors('images.0');
    }

    /** Produk dengan sejumlah foto yang berkasnya benar-benar ada di disk tiruan. */
    private function productWithPhotos(int $count): Product
    {
        Storage::fake('public');
        $product = Product::factory()->create();

        for ($i = 0; $i < $count; $i++) {
            $product->images()->create([
                'path' => UploadedFile::fake()->image("foto{$i}.jpg")->store('products', 'public'),
                'sort_order' => $i,
            ]);
        }

        return $product;
    }

    private function updatePayload(Product $product, array $override = []): array
    {
        return array_merge($product->only('category_id', 'sku', 'name', 'price') + ['is_active' => '1'], $override);
    }

    public function test_tambah_produk_dengan_banyak_foto_dan_memilih_foto_utama(): void
    {
        Storage::fake('public');

        $this->post('/admin/produk', $this->payload([
            'images' => [
                UploadedFile::fake()->image('depan.jpg'),
                UploadedFile::fake()->image('samping.png'),
                UploadedFile::fake()->image('dalam.webp'),
            ],
            'cover' => 'new-1',
        ]))->assertSessionHasNoErrors();

        $images = Product::firstOrFail()->images;
        $this->assertSame([0, 1, 2], $images->pluck('sort_order')->all());
        $this->assertStringEndsWith('.png', $images->first()->path);
        Storage::disk('public')->assertExists($images->pluck('path')->all());
    }

    public function test_ubah_foto_produk_hapus_tambah_dan_ganti_foto_utama(): void
    {
        $product = $this->productWithPhotos(3);
        [$first, $second, $third] = $product->images->all();

        $this->put("/admin/produk/{$product->id}", $this->updatePayload($product, [
            'images' => [UploadedFile::fake()->image('baru.png')],
            'remove_images' => [$first->id],
            'cover' => (string) $third->id,
        ]))->assertSessionHasNoErrors();

        $images = $product->images()->get();
        $this->assertCount(3, $images);
        $this->assertSame([$third->id, $second->id], $images->take(2)->modelKeys());
        $this->assertStringEndsWith('.png', $images->last()->path);
        $this->assertTrue($product->refresh()->coverImage->is($third));
        Storage::disk('public')->assertMissing($first->path);
        Storage::disk('public')->assertExists($images->pluck('path')->all());
    }

    public function test_ubah_produk_tanpa_mengubah_foto(): void
    {
        $product = $this->productWithPhotos(2);
        $before = $product->images->modelKeys();

        $this->put("/admin/produk/{$product->id}", $this->updatePayload($product))->assertSessionHasNoErrors();

        $this->assertSame($before, $product->images()->get()->modelKeys());
    }

    public function test_jumlah_foto_dibatasi(): void
    {
        $max = ProductImage::MAX_PER_PRODUCT;
        $product = $this->productWithPhotos($max);
        $url = "/admin/produk/{$product->id}";
        $new = ['images' => [UploadedFile::fake()->image('baru.jpg')]];

        $this->put($url, $this->updatePayload($product, $new))->assertSessionHasErrors('images');
        $this->assertSame($max, $product->images()->count());

        $this->put($url, $this->updatePayload($product, $new + ['remove_images' => [$product->images->first()->id]]))
            ->assertSessionHasNoErrors();
        $this->assertSame($max, $product->images()->count());

        $this->post('/admin/produk', $this->payload([
            'images' => array_fill(0, $max + 1, UploadedFile::fake()->image('a.jpg')),
        ]))->assertSessionHasErrors('images');
    }

    public function test_foto_produk_lain_tidak_dapat_dihapus(): void
    {
        $product = $this->productWithPhotos(1);
        $other = Product::factory()->create();

        $this->put("/admin/produk/{$other->id}", $this->updatePayload($other, [
            'remove_images' => [$product->images->first()->id],
        ]))->assertSessionHasErrors('remove_images.0');

        $this->assertSame(1, $product->images()->count());
    }

    public function test_hapus_produk_ikut_menghapus_semua_foto(): void
    {
        $product = $this->productWithPhotos(2);
        $paths = $product->images->pluck('path')->all();

        $this->delete("/admin/produk/{$product->id}")->assertRedirect();

        $this->assertDatabaseCount('product_images', 0);
        Storage::disk('public')->assertMissing($paths);
    }

    public function test_ubah_produk_tidak_mengubah_stok(): void
    {
        $product = Product::factory()->stock(7)->create();

        $this->put("/admin/produk/{$product->id}", [
            'category_id' => $product->category_id,
            'sku' => $product->sku,
            'name' => 'Nama Baru',
            'price' => 99000,
            'is_active' => '0',
        ])->assertRedirect(route('admin.products.index'));

        $product->refresh();
        $this->assertSame('Nama Baru', $product->name);
        $this->assertSame(99000, $product->price);
        $this->assertFalse($product->is_active);
        $this->assertSame(7, $product->stock);
    }

    public function test_hapus_produk(): void
    {
        $product = Product::factory()->create();

        $this->delete("/admin/produk/{$product->id}")->assertRedirect();

        $this->assertModelMissing($product);
    }

    public function test_produk_yang_sudah_terjual_tidak_dapat_dihapus(): void
    {
        $product = Product::factory()->create();
        app(SaleService::class)->create($this->owner, [['product_id' => $product->id, 'quantity' => 1]], PaymentMethod::Qris);

        $this->delete("/admin/produk/{$product->id}")->assertSessionHas('error');

        $this->assertModelExists($product);
    }
}
