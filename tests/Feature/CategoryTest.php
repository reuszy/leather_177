<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->owner()->create());
    }

    public function test_tambah_kategori(): void
    {
        $this->post('/admin/kategori', ['name' => 'Tas Kulit', 'description' => 'Aneka tas'])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['name' => 'Tas Kulit', 'slug' => 'tas-kulit']);
    }

    public function test_nama_kategori_wajib_dan_unik(): void
    {
        Category::factory()->create(['name' => 'Tas Kulit', 'slug' => 'tas-kulit']);

        $this->post('/admin/kategori', ['name' => ''])->assertSessionHasErrors('name');
        $this->post('/admin/kategori', ['name' => 'Tas Kulit'])->assertSessionHasErrors('name');
    }

    public function test_ubah_kategori(): void
    {
        $category = Category::factory()->create();

        $this->put("/admin/kategori/{$category->id}", ['name' => 'Dompet Kulit'])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertSame('dompet-kulit', $category->fresh()->slug);
    }

    public function test_hapus_kategori_kosong(): void
    {
        $category = Category::factory()->create();

        $this->delete("/admin/kategori/{$category->id}")->assertRedirect();

        $this->assertModelMissing($category);
    }

    public function test_kategori_yang_masih_dipakai_tidak_dapat_dihapus(): void
    {
        $product = Product::factory()->create();

        $this->delete("/admin/kategori/{$product->category_id}")->assertSessionHas('error');

        $this->assertModelExists($product->category);
    }
}
