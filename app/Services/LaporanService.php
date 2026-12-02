<?php

namespace App\Services;

use App\Models\Penjualan;
use Illuminate\Support\Facades\DB;

class LaporanService
{
    /**
     * Ringkasan transaksi berstatus SELESAI pada rentang tanggal (Y-m-d).
     * omzet = SUM(qty x harga_satuan), laba kotor = SUM(qty x (harga_satuan - hpp_satuan)).
     * Memakai snapshot HPP saat transaksi dibuat, jadi laporan lama tidak berubah saat harga bahan naik.
     */
    public function ringkasan(string $dari, string $sampai): array
    {
        $row = DB::table('penjualan_items as i')
            ->join('penjualans as p', 'p.id', '=', 'i.penjualan_id')
            ->where('p.status', Penjualan::SELESAI)
            ->whereBetween('p.tanggal', [$dari, $sampai])
            ->selectRaw('COALESCE(SUM(i.qty * i.harga_satuan), 0) as omzet')
            ->selectRaw('COALESCE(SUM(i.qty * (i.harga_satuan - i.hpp_satuan)), 0) as laba')
            ->first();

        $jumlah = Penjualan::where('status', Penjualan::SELESAI)
            ->whereBetween('tanggal', [$dari, $sampai])
            ->count();

        return [
            'omzet' => (float) $row->omzet,
            'laba' => (float) $row->laba,
            'jumlah' => $jumlah,
        ];
    }
}
