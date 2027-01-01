<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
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

        $this->post('/login', ['username' => $owner->username, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($owner);
        $this->get('/dashboard')->assertOk()->assertSee('Selamat datang');
    }

    public function test_kasir_login_diarahkan_ke_pos(): void
    {
        $cashier = User::factory()->cashier()->create();

        $this->post('/login', ['username' => $cashier->username, 'password' => 'password']);

        $this->get('/dashboard')->assertRedirect(route('pos.create'));
    }

    public function test_login_dengan_email_tetap_dapat_dipakai(): void
    {
        $user = User::factory()->create(['username' => null]);

        $this->post('/login', ['username' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_seeder_akun_dapat_dijalankan_berulang(): void
    {
        $this->seed(UserSeeder::class);
        $this->seed(UserSeeder::class);

        $this->assertSame(2, User::count());
    }

    public function test_login_gagal_dengan_kata_sandi_salah(): void
    {
        $user = User::factory()->create();

        $this->from('/login')
            ->post('/login', ['username' => $user->username, 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['username' => 'Username atau kata sandi salah.']);

        $this->assertGuest();
    }

    public function test_login_wajib_mengisi_username_dan_kata_sandi(): void
    {
        $this->post('/login', [])->assertSessionHasErrors(['username', 'password']);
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
