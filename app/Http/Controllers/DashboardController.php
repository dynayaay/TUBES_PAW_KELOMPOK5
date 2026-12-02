<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\HargaBahanLog;
use App\Models\Penjualan;
use App\Services\HppService;
use App\Services\LaporanService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request, LaporanService $laporan, HppService $hpp)
    {
        $hariIni = now()->toDateString();

        $data = [
            'hariIni' => $laporan->ringkasan($hariIni, $hariIni),
            'diproses' => Penjualan::where('status', Penjualan::DIPROSES)->count(),
            'stokMenipis' => BahanBaku::menipis()->orderBy('nama')->get(),
        ];

        // Data keuangan HANYA untuk Pemilik
        if ($request->user()->isOwner()) {
            $bulan = $laporan->ringkasan(now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString());
            $biayaTetap = $hpp->totalBiayaTetap();

            $data += [
                'bulan' => $bulan,
                'biayaTetap' => $biayaTetap,
                'bepTercapai' => $biayaTetap > 0 && $bulan['laba'] >= $biayaTetap,
                'sisaKeBep' => max(0, $biayaTetap - $bulan['laba']),
                'hppMenu' => $hpp->ringkasan(),
                'logHarga' => HargaBahanLog::with('bahanBaku')->latest()->limit(5)->get(),
            ];
        }

        return view('dashboard', $data);
    }
}
