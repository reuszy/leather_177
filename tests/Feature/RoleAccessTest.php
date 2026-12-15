<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/** Kasir hanya boleh memakai modul POS; ditolak di sisi server (HTTP 403). */
class RoleAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_kasir_ditolak_mengakses_produk_kategori_stok_dan_laporan(): void
    {
        $cashier = User::factory()->cashier()->create();
        $product = Product::factory()->create();

        $this->actingAs($cashier);

        $this->get('/admin/produk')->assertForbidden();
        $this->get('/admin/produk/create')->assertForbidden();
        $this->post('/admin/produk', [])->assertForbidden();
        $this->delete("/admin/produk/{$product->id}")->assertForbidden();
        $this->get('/admin/kategori')->assertForbidden();
        $this->post('/admin/kategori', ['name' => 'X'])->assertForbidden();
        $this->get('/admin/stok')->assertForbidden();
        $this->post("/admin/stok/{$product->id}", ['type' => 'in', 'quantity' => 5])->assertForbidden();
        $this->get('/admin/laporan')->assertForbidden();

        $this->assertSame(10, $product->fresh()->stock);
        $this->assertDatabaseMissing('categories', ['name' => 'X']);
    }

    public function test_kasir_dapat_membuka_pos_dan_riwayat(): void
    {
        $this->actingAs(User::factory()->cashier()->create());

        $this->get('/pos')->assertOk();
        $this->get('/transaksi')->assertOk();
    }

    public function test_pemilik_dapat_membuka_semua_halaman(): void
    {
        $this->actingAs(User::factory()->owner()->create());
        Category::factory()->create();

        foreach (['/dashboard', '/pos', '/transaksi', '/admin/produk', '/admin/produk/create', '/admin/kategori', '/admin/stok', '/admin/stok/riwayat', '/admin/laporan'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_menu_pemilik_tidak_tampil_untuk_kasir(): void
    {
        $this->actingAs(User::factory()->cashier()->create())
            ->get('/pos')
            ->assertDontSee('Laporan Penjualan')
            ->assertDontSee(route('admin.products.index'));
    }
}
