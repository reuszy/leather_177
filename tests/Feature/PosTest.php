<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosTest extends TestCase
{
    use RefreshDatabase;

    private User $cashier;

    protected function setUp(): void
    {
        parent::setUp();
        $this->cashier = User::factory()->cashier()->create();
        $this->actingAs($this->cashier);
    }

    public function test_transaksi_tunai_mengurangi_stok_dan_membuat_nota(): void
    {
        $tas = Product::factory()->stock(5)->create(['price' => 300000]);
        $dompet = Product::factory()->stock(10)->create(['price' => 50000]);

        $response = $this->post('/pos', [
            'items' => [
                ['product_id' => $tas->id, 'quantity' => 2],
                ['product_id' => $dompet->id, 'quantity' => 3],
            ],
            'payment_method' => 'cash',
            'paid_amount' => 800000,
        ]);

        $sale = Sale::firstOrFail();
        $response->assertRedirect(route('sales.show', $sale));

        $this->assertSame(750000, $sale->total);
        $this->assertSame(50000, $sale->change_amount);
        $this->assertSame($this->cashier->id, $sale->user_id);
        $this->assertMatchesRegularExpression('/^INV-\d{8}-0001$/', $sale->invoice_number);

        // Selisih stok = 0 unit
        $this->assertSame(3, $tas->fresh()->stock);
        $this->assertSame(7, $dompet->fresh()->stock);
        $this->assertDatabaseHas('stock_movements', ['product_id' => $tas->id, 'type' => 'sale', 'quantity' => -2, 'sale_id' => $sale->id]);

        $this->get(route('sales.show', $sale))->assertOk()->assertSee($sale->invoice_number)->assertSee('Rp 750.000');
    }

    public function test_harga_selalu_diambil_dari_database(): void
    {
        $product = Product::factory()->stock(5)->create(['price' => 200000]);

        $this->post('/pos', [
            'items' => [['product_id' => $product->id, 'quantity' => 1, 'price' => 1]],
            'payment_method' => 'qris',
        ]);

        $this->assertSame(200000, Sale::firstOrFail()->total);
    }

    public function test_transaksi_ditolak_bila_stok_tidak_cukup(): void
    {
        $product = Product::factory()->stock(1)->create();

        $this->post('/pos', [
            'items' => [['product_id' => $product->id, 'quantity' => 2]],
            'payment_method' => 'transfer',
        ])->assertSessionHasErrors('items');

        $this->assertSame(1, $product->fresh()->stock);
        $this->assertSame(0, Sale::count());
    }

    public function test_uang_tunai_kurang_ditolak(): void
    {
        $product = Product::factory()->stock(5)->create(['price' => 100000]);

        $this->post('/pos', [
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
            'payment_method' => 'cash',
            'paid_amount' => 50000,
        ])->assertSessionHasErrors('paid_amount');

        $this->assertSame(5, $product->fresh()->stock);
    }

    public function test_keranjang_kosong_ditolak(): void
    {
        $this->post('/pos', ['payment_method' => 'cash', 'paid_amount' => 0])->assertSessionHasErrors('items');
    }

    public function test_produk_nonaktif_tidak_dapat_dijual(): void
    {
        $product = Product::factory()->inactive()->create();

        $this->post('/pos', [
            'items' => [['product_id' => $product->id, 'quantity' => 1]],
            'payment_method' => 'qris',
        ])->assertSessionHasErrors('items');
    }

    public function test_nomor_nota_berurutan(): void
    {
        $product = Product::factory()->stock(5)->create();

        foreach (range(1, 2) as $i) {
            $this->post('/pos', ['items' => [['product_id' => $product->id, 'quantity' => 1]], 'payment_method' => 'qris']);
        }

        $this->assertStringEndsWith('-0002', Sale::latest('id')->first()->invoice_number);
    }

    public function test_kasir_tidak_dapat_melihat_nota_kasir_lain(): void
    {
        $other = User::factory()->cashier()->create();
        $product = Product::factory()->create();
        $this->actingAs($other)->post('/pos', ['items' => [['product_id' => $product->id, 'quantity' => 1]], 'payment_method' => 'qris']);
        $sale = Sale::firstOrFail();

        $this->actingAs($this->cashier)->get(route('sales.show', $sale))->assertForbidden();
        $this->actingAs(User::factory()->owner()->create())->get(route('sales.show', $sale))->assertOk();
    }
}
