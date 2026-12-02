<?php

namespace Tests\Feature;

use App\Models\BahanBaku;
use App\Models\HargaBahanLog;
use App\Models\Menu;
use App\Models\Penjualan;
use App\Models\User;
use App\Services\PembelianService;
use App\Services\PenjualanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AlurTransaksiTest extends TestCase
{
    use RefreshDatabase;

    private User $staf;
    private BahanBaku $kopi;
    private Menu $menu;

    protected function setUp(): void
    {
        parent::setUp();

        $this->staf = User::create(['name' => 'Staf', 'email' => 's@test.local', 'password' => 'password', 'role' => 'staff']);
        $this->kopi = BahanBaku::create(['nama' => 'Kopi', 'satuan' => 'gram', 'harga_beli' => 200, 'stok' => 100, 'stok_minimum' => 10]);
        $this->menu = Menu::create(['nama' => 'Latte', 'harga_jual' => 22000, 'aktif' => true]);
        $this->menu->bahans()->attach([$this->kopi->id => ['jumlah' => 18]]);
    }

    public function test_selesai_mengurangi_stok_dan_batal_mengembalikan(): void
    {
        $svc = app(PenjualanService::class);
        $p = $svc->buat($this->staf, '2026-01-01', [['menu_id' => $this->menu->id, 'qty' => 2]]);

        $this->assertSame('TRX-20260101-0001', $p->kode);
        $this->assertEquals(44000, $p->total);
        $this->assertSame(Penjualan::DIPROSES, $p->status);
        $this->assertEquals(100, $this->kopi->fresh()->stok); // belum berubah

        $svc->ubahStatus($p, Penjualan::SELESAI);
        $this->assertEquals(64, $this->kopi->fresh()->stok); // 100 - 2x18

        $svc->ubahStatus($p, Penjualan::BATAL);
        $this->assertEquals(100, $this->kopi->fresh()->stok);
    }

    public function test_selesai_ditolak_jika_stok_tidak_cukup(): void
    {
        $svc = app(PenjualanService::class);
        $p = $svc->buat($this->staf, '2026-01-01', [['menu_id' => $this->menu->id, 'qty' => 10]]); // butuh 180 > 100

        $ditolak = false;
        try {
            $svc->ubahStatus($p, Penjualan::SELESAI);
        } catch (ValidationException $e) {
            $ditolak = true;
        }

        $this->assertTrue($ditolak);
        $this->assertEquals(100, $this->kopi->fresh()->stok);
        $this->assertSame(Penjualan::DIPROSES, $p->fresh()->status);
    }

    public function test_status_batal_tidak_bisa_diubah_lagi(): void
    {
        $svc = app(PenjualanService::class);
        $p = $svc->buat($this->staf, '2026-01-01', [['menu_id' => $this->menu->id, 'qty' => 1]]);
        $svc->ubahStatus($p, Penjualan::BATAL);

        $ditolak = false;
        try {
            $svc->ubahStatus($p, Penjualan::SELESAI);
        } catch (ValidationException $e) {
            $ditolak = true;
        }

        $this->assertTrue($ditolak);
    }

    public function test_belanja_menambah_stok_dan_mencatat_perubahan_harga(): void
    {
        app(PembelianService::class)->catat($this->staf, $this->kopi->id, 50, 250, '2026-01-02');

        $kopi = $this->kopi->fresh();
        $this->assertEquals(150, $kopi->stok);
        $this->assertEquals(250, $kopi->harga_beli);
        $this->assertSame(1, HargaBahanLog::count());
    }

    public function test_snapshot_hpp_tidak_berubah_saat_harga_naik(): void
    {
        $p = app(PenjualanService::class)->buat($this->staf, '2026-01-01', [['menu_id' => $this->menu->id, 'qty' => 1]]);
        $this->kopi->update(['harga_beli' => 500]);

        $this->assertEquals(3600, $p->items()->first()->hpp_satuan); // 18 x 200, bukan 18 x 500
    }
}
