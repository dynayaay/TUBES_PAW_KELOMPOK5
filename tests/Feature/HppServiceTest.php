<?php

namespace Tests\Feature;

use App\Models\BahanBaku;
use App\Models\BiayaTetap;
use App\Models\Menu;
use App\Services\HppService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HppServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_hpp_dan_bep_berubah_otomatis_saat_harga_bahan_naik(): void
    {
        $kopi = BahanBaku::create(['nama' => 'Kopi', 'satuan' => 'gram', 'harga_beli' => 200, 'stok' => 1000, 'stok_minimum' => 0]);
        $susu = BahanBaku::create(['nama' => 'Susu', 'satuan' => 'ml', 'harga_beli' => 20, 'stok' => 1000, 'stok_minimum' => 0]);
        $menu = Menu::create(['nama' => 'Latte', 'harga_jual' => 22000, 'aktif' => true]);
        $menu->bahans()->attach([$kopi->id => ['jumlah' => 18], $susu->id => ['jumlah' => 150]]);
        BiayaTetap::create(['nama' => 'Sewa', 'nominal_bulanan' => 5000000]);

        $svc = new HppService();

        // 18*200 + 150*20 = 6600 ; margin 15400 ; 5.000.000/15.400 = 324,67 -> 325
        $this->assertEquals(6600, $svc->hppMenu($menu->fresh()));
        $this->assertSame(325, $svc->bepUnit($menu->fresh()));

        $kopi->update(['harga_beli' => 250]);

        // 18*250 + 3000 = 7500 ; margin 14500 ; 5.000.000/14.500 = 344,83 -> 345
        $this->assertEquals(7500, $svc->hppMenu($menu->fresh()));
        $this->assertSame(345, $svc->bepUnit($menu->fresh()));
    }

    public function test_bep_null_jika_margin_tidak_positif(): void
    {
        $kopi = BahanBaku::create(['nama' => 'Kopi', 'satuan' => 'gram', 'harga_beli' => 1000, 'stok' => 0, 'stok_minimum' => 0]);
        $menu = Menu::create(['nama' => 'Rugi', 'harga_jual' => 5000, 'aktif' => true]);
        $menu->bahans()->attach([$kopi->id => ['jumlah' => 10]]);

        $this->assertNull((new HppService())->bepUnit($menu->fresh()));
    }
}
