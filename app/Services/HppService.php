<?php

namespace App\Services;

use App\Models\BiayaTetap;
use App\Models\Menu;

/**
 * Inti masalah WanMoein: hitung ulang HPP & BEP otomatis tiap harga bahan berubah.
 *
 * HPP per menu   = SUM(jumlah bahan di resep x harga_beli terbaru)
 * BEP (unit)     = total biaya tetap bulanan / (harga jual - HPP)
 * BEP (rupiah)   = BEP unit x harga jual
 *
 * Catatan: BEP per menu ini mengasumsikan SELURUH biaya tetap ditanggung satu menu.
 * Ini penyederhanaan yang disengaja; jelaskan asumsinya saat demo/Q&A.
 */
class HppService
{
    public function hppMenu(Menu $menu): float
    {
        $menu->loadMissing('bahans');

        $total = 0.0;
        foreach ($menu->bahans as $bahan) {
            $total += (float) $bahan->pivot->jumlah * (float) $bahan->harga_beli;
        }

        return round($total, 2);
    }

    public function marginMenu(Menu $menu): float
    {
        return round((float) $menu->harga_jual - $this->hppMenu($menu), 2);
    }

    public function totalBiayaTetap(): float
    {
        return (float) BiayaTetap::sum('nominal_bulanan');
    }

    /** null = BEP tidak bisa dihitung karena margin <= 0 (harga jual tidak menutup HPP). */
    public function bepUnit(Menu $menu): ?int
    {
        $margin = $this->marginMenu($menu);

        if ($margin <= 0) {
            return null;
        }

        return (int) ceil($this->totalBiayaTetap() / $margin);
    }

    public function bepRupiah(Menu $menu): ?float
    {
        $unit = $this->bepUnit($menu);

        return $unit === null ? null : round($unit * (float) $menu->harga_jual, 2);
    }

    /** Ringkasan semua menu aktif, siap ditampilkan di tabel/dashboard. */
    public function ringkasan(): array
    {
        return Menu::with('bahans')->where('aktif', true)->orderBy('nama')->get()
            ->map(fn (Menu $m) => [
                'menu' => $m->nama,
                'harga_jual' => (float) $m->harga_jual,
                'hpp' => $this->hppMenu($m),
                'margin' => $this->marginMenu($m),
                'bep_unit' => $this->bepUnit($m),
                'bep_rupiah' => $this->bepRupiah($m),
            ])->all();
    }
}
