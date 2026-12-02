<?php

namespace App\Services;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\Penjualan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenjualanService
{
    public function __construct(private HppService $hpp)
    {
    }

    /** @param array<int, array{menu_id:int, qty:int}> $items */
    public function buat(User $user, string $tanggal, array $items): Penjualan
    {
        if (count($items) === 0) {
            throw ValidationException::withMessages(['items' => 'Minimal satu menu harus dipilih.']);
        }

        return DB::transaction(function () use ($user, $tanggal, $items) {
            $urut = Penjualan::whereDate('tanggal', $tanggal)->count() + 1;

            $penjualan = Penjualan::create([
                'kode' => 'TRX-'.date('Ymd', strtotime($tanggal)).'-'.str_pad((string) $urut, 4, '0', STR_PAD_LEFT),
                'user_id' => $user->id,
                'tanggal' => $tanggal,
                'status' => Penjualan::DIPROSES,
                'total' => 0,
            ]);

            $total = 0;
            foreach ($items as $row) {
                $menu = Menu::with('bahans')->findOrFail($row['menu_id']);
                $penjualan->items()->create([
                    'menu_id' => $menu->id,
                    'qty' => $row['qty'],
                    'harga_satuan' => $menu->harga_jual,
                    'hpp_satuan' => $this->hpp->hppMenu($menu),
                ]);
                $total += (float) $menu->harga_jual * (int) $row['qty'];
            }

            $penjualan->update(['total' => $total]);

            return $penjualan->load('items');
        });
    }

    public function ubahStatus(Penjualan $penjualan, string $statusBaru): Penjualan
    {
        return DB::transaction(function () use ($penjualan, $statusBaru) {
            $p = Penjualan::with('items.menu.bahans')->lockForUpdate()->findOrFail($penjualan->id);

            $boleh = [
                Penjualan::DIPROSES => [Penjualan::SELESAI, Penjualan::BATAL],
                Penjualan::SELESAI => [Penjualan::BATAL],
                Penjualan::BATAL => [],
            ];

            if (! in_array($statusBaru, $boleh[$p->status] ?? [], true)) {
                throw ValidationException::withMessages([
                    'status' => "Status tidak bisa diubah dari {$p->status} ke {$statusBaru}.",
                ]);
            }

            if ($p->status === Penjualan::DIPROSES && $statusBaru === Penjualan::SELESAI) {
                $this->geserStok($p, -1);
            } elseif ($p->status === Penjualan::SELESAI && $statusBaru === Penjualan::BATAL) {
                $this->geserStok($p, +1);
            }

            $p->update(['status' => $statusBaru]);

            return $p;
        });
    }

    /** arah -1 = kurangi stok (transaksi selesai), +1 = kembalikan stok (selesai dibatalkan). */
    private function geserStok(Penjualan $p, int $arah): void
    {
        $kebutuhan = [];
        foreach ($p->items as $item) {
            foreach ($item->menu->bahans as $bahan) {
                $kebutuhan[$bahan->id] = ($kebutuhan[$bahan->id] ?? 0) + ((float) $bahan->pivot->jumlah * $item->qty);
            }
        }

        if (! $kebutuhan) {
            return;
        }

        $bahans = BahanBaku::whereIn('id', array_keys($kebutuhan))->lockForUpdate()->get()->keyBy('id');

        foreach ($kebutuhan as $id => $jumlah) {
            $bahan = $bahans[$id];
            $baru = (float) $bahan->stok + ($arah * $jumlah);

            if ($baru < 0) {
                throw ValidationException::withMessages([
                    'status' => "Stok {$bahan->nama} tidak cukup (tersedia {$bahan->stok} {$bahan->satuan}, dibutuhkan {$jumlah} {$bahan->satuan}).",
                ]);
            }

            $bahan->update(['stok' => $baru]);
        }
    }
}
