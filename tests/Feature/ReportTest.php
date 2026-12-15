<?php

namespace Tests\Feature;

use App\Enums\PaymentMethod;
use App\Models\Product;
use App\Models\User;
use App\Services\SaleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_laporan_menampilkan_ringkasan_sesuai_periode(): void
    {
        $owner = User::factory()->owner()->create();
        $product = Product::factory()->stock(10)->create(['name' => 'Ikat Pinggang Formal', 'price' => 175000]);
        $service = app(SaleService::class);

        $service->create($owner, [['product_id' => $product->id, 'quantity' => 2]], PaymentMethod::Qris);

        Carbon::setTestNow(now()->subMonths(2));
        $service->create($owner, [['product_id' => $product->id, 'quantity' => 1]], PaymentMethod::Qris);
        Carbon::setTestNow();

        $this->actingAs($owner)
            ->get('/admin/laporan?dari='.today()->toDateString().'&sampai='.today()->toDateString())
            ->assertOk()
            ->assertSee('Rp 350.000')
            ->assertSee('Ikat Pinggang Formal')
            ->assertDontSee('Rp 525.000');
    }

    public function test_tanggal_akhir_tidak_boleh_sebelum_tanggal_awal(): void
    {
        $this->actingAs(User::factory()->owner()->create())
            ->get('/admin/laporan?dari=2026-11-10&sampai=2026-11-01')
            ->assertSessionHasErrors('sampai');
    }
}
