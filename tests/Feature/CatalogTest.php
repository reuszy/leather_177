<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_katalog_dapat_dibuka_tanpa_login_dan_menampilkan_produk_aktif(): void
    {
        $active = Product::factory()->create(['name' => 'Dompet Lipat Pria', 'price' => 145000]);
        $hidden = Product::factory()->inactive()->create(['name' => 'Produk Tersembunyi']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Dompet Lipat Pria')
            ->assertSee('Rp 145.000')
            ->assertSee('wa.me/')
            ->assertDontSee('Produk Tersembunyi');
    }

    public function test_pencarian_dan_filter_kategori(): void
    {
        $tas = Category::factory()->create(['name' => 'Tas', 'slug' => 'tas']);
        Product::factory()->create(['name' => 'Tas Ransel', 'category_id' => $tas->id]);
        Product::factory()->create(['name' => 'Dompet Koin']);

        $this->get('/?q=ransel')->assertSee('Tas Ransel')->assertDontSee('Dompet Koin');
        $this->get('/?kategori=tas')->assertSee('Tas Ransel')->assertDontSee('Dompet Koin');
    }

    public function test_navigasi_halaman_mempertahankan_filter(): void
    {
        $tas = Category::factory()->create(['name' => 'Tas', 'slug' => 'tas']);
        Product::factory()->count(13)->create(['category_id' => $tas->id]);

        $this->get('/?kategori=tas')
            ->assertSee('Halaman berikutnya')
            ->assertSee('kategori=tas&amp;page=2', false)
            ->assertDontSee('Showing');
        $this->get('/?kategori=tas&page=2')->assertOk()->assertSee('Halaman sebelumnya');
    }

    public function test_detail_produk_menampilkan_stok_dan_tautan_whatsapp(): void
    {
        $product = Product::factory()->stock(0)->create(['name' => 'Sofa Kulit']);

        $this->get(route('catalog.show', $product))
            ->assertOk()
            ->assertSee('Sofa Kulit')
            ->assertSee('Stok habis')
            ->assertSee('https://wa.me/'.config('leather.whatsapp'), false);
    }

    public function test_detail_produk_menampilkan_galeri_bila_foto_lebih_dari_satu(): void
    {
        $product = Product::factory()->create();
        $product->images()->create(['path' => 'products/kedua.jpg', 'sort_order' => 1]);

        $this->get(route('catalog.show', $product))->assertSee('products/kedua.jpg')->assertDontSee('data-gallery', false);

        $product->images()->create(['path' => 'products/utama.jpg', 'sort_order' => 0]);

        $this->get(route('catalog.show', $product))
            ->assertSee('data-gallery', false)
            ->assertSeeInOrder(['products/utama.jpg', 'products/kedua.jpg']);
        $this->get('/')->assertSee('products/utama.jpg')->assertDontSee('products/kedua.jpg');
    }

    public function test_detail_produk_nonaktif_tidak_dapat_dibuka(): void
    {
        $product = Product::factory()->inactive()->create();

        $this->get(route('catalog.show', $product))->assertNotFound();
    }

    public function test_katalog_tidak_memiliki_keranjang_atau_checkout(): void
    {
        Product::factory()->create();

        $this->get('/')->assertDontSee('Keranjang')->assertDontSee('Checkout');
    }
}
