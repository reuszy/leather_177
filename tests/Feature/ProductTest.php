<?php

namespace Tests\Feature;

use App\Enums\PaymentMethod;
use App\Models\Category;
use App\Models\Product;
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
            'image' => UploadedFile::fake()->image('tas.jpg', 600, 600),
        ]))->assertRedirect(route('admin.products.index'));

        $product = Product::firstOrFail();
        $this->assertSame('TAS-001', $product->sku);
        $this->assertSame(5, $product->stock);
        Storage::disk('public')->assertExists($product->image);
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
            'image' => UploadedFile::fake()->create('virus.pdf', 100, 'application/pdf'),
        ]))->assertSessionHasErrors('image');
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
