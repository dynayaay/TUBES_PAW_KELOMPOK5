<?php

namespace App\Services;

use App\Models\BahanBaku;
use App\Models\HargaBahanLog;
use App\Models\PembelianBahan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class PembelianService
{
    /**
     * Catat belanja bahan: tambah stok, dan jika harga berubah -> update harga terbaru + simpan log.
     * Karena HPP dihitung dari harga_beli terbaru, HPP & BEP otomatis ikut berubah.
     */
    public function catat(User $user, int $bahanId, float $qty, float $hargaSatuan, string $tanggal): PembelianBahan
    {
        return DB::transaction(function () use ($user, $bahanId, $qty, $hargaSatuan, $tanggal) {
            $bahan = BahanBaku::lockForUpdate()->findOrFail($bahanId);

            $pembelian = PembelianBahan::create([
                'bahan_baku_id' => $bahan->id,
                'user_id' => $user->id,
                'tanggal' => $tanggal,
                'qty' => $qty,
                'harga_satuan' => $hargaSatuan,
            ]);

            if (round((float) $bahan->harga_beli, 2) !== round($hargaSatuan, 2)) {
                HargaBahanLog::create([
                    'bahan_baku_id' => $bahan->id,
                    'harga_lama' => $bahan->harga_beli,
                    'harga_baru' => $hargaSatuan,
                    'user_id' => $user->id,
                ]);
                $bahan->harga_beli = $hargaSatuan;
            }

            $bahan->stok = (float) $bahan->stok + $qty;
            $bahan->save();

            return $pembelian;
        });
    }
}
