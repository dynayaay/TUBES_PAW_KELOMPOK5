<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AksesPeranTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    private function user(string $role): User
    {
        return User::create([
            'name' => ucfirst($role),
            'email' => $role.'@test.local',
            'password' => 'password',
            'role' => $role,
        ]);
    }

    public function test_tamu_dialihkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_login_salah_ditolak(): void
    {
        $this->user('owner');
        $this->post('/login', ['email' => 'owner@test.local', 'password' => 'salah'])
            ->assertSessionHasErrors('email');
    }

    public function test_staf_ditolak_di_halaman_pemilik(): void
    {
        $this->actingAs($this->user('staff'));

        foreach (['/menu', '/biaya-tetap', '/pengguna', '/pembelian', '/laporan/hpp', '/laporan/penjualan', '/bahan-baku/create'] as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_staf_boleh_transaksi_dan_stok(): void
    {
        $this->actingAs($this->user('staff'));

        foreach (['/dashboard', '/penjualan', '/penjualan/create', '/bahan-baku'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_pemilik_boleh_semua_halaman(): void
    {
        $this->actingAs($this->user('owner'));

        foreach (['/dashboard', '/penjualan', '/bahan-baku', '/bahan-baku/create', '/menu', '/menu/create',
                  '/biaya-tetap', '/biaya-tetap/create', '/pengguna', '/pengguna/create', '/pembelian',
                  '/pembelian/create', '/laporan/penjualan', '/laporan/stok', '/laporan/hpp'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
