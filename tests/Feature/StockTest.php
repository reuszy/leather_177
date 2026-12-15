<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->owner()->create());
    }

    public function test_barang_masuk_menambah_stok(): void
    {
        $product = Product::factory()->stock(4)->create();

        $this->post("/admin/stok/{$product->id}", ['type' => 'in', 'quantity' => 6, 'note' => 'Kiriman pengrajin'])
            ->assertRedirect(route('admin.stock.edit', $product));

        $this->assertSame(10, $product->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id, 'type' => 'in', 'quantity' => 6, 'stock_before' => 4, 'stock_after' => 10,
        ]);
    }

    public function test_stok_opname_mencatat_selisih(): void
    {
        $product = Product::factory()->stock(10)->create();

        $this->post("/admin/stok/{$product->id}", ['type' => 'adjustment', 'quantity' => 8]);

        $this->assertSame(8, $product->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', ['product_id' => $product->id, 'type' => 'adjustment', 'quantity' => -2]);
    }

    public function test_validasi_jumlah_stok(): void
    {
        $product = Product::factory()->stock(3)->create();

        $this->post("/admin/stok/{$product->id}", ['type' => 'in', 'quantity' => 0])->assertSessionHasErrors('quantity');
        $this->post("/admin/stok/{$product->id}", ['type' => 'adjustment', 'quantity' => -1])->assertSessionHasErrors('quantity');
        $this->post("/admin/stok/{$product->id}", ['type' => 'hapus', 'quantity' => 1])->assertSessionHasErrors('type');

        $this->assertSame(3, $product->fresh()->stock);
    }
}
