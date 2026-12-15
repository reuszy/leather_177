<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_dapat_dibuka(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk');
    }

    public function test_pemilik_login_diarahkan_ke_dashboard(): void
    {
        $owner = User::factory()->owner()->create();

        $this->post('/login', ['email' => $owner->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($owner);
        $this->get('/dashboard')->assertOk()->assertSee('Selamat datang');
    }

    public function test_kasir_login_diarahkan_ke_pos(): void
    {
        $cashier = User::factory()->cashier()->create();

        $this->post('/login', ['email' => $cashier->email, 'password' => 'password']);

        $this->get('/dashboard')->assertRedirect(route('pos.create'));
    }

    public function test_login_gagal_dengan_kata_sandi_salah(): void
    {
        $user = User::factory()->create();

        $this->from('/login')
            ->post('/login', ['email' => $user->email, 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);

        $this->assertGuest();
    }

    public function test_login_wajib_mengisi_email_dan_kata_sandi(): void
    {
        $this->post('/login', [])->assertSessionHasErrors(['email', 'password']);
    }

    public function test_kata_sandi_disimpan_dalam_bentuk_hash(): void
    {
        $user = User::factory()->create(['password' => 'rahasia123']);

        $this->assertNotSame('rahasia123', $user->getRawOriginal('password'));
    }

    public function test_logout(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_tamu_tidak_dapat_membuka_halaman_internal(): void
    {
        foreach (['/dashboard', '/pos', '/transaksi', '/admin/produk', '/admin/stok', '/admin/laporan'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }
}
