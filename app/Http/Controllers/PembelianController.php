<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\HargaBahanLog;
use App\Models\PembelianBahan;
use App\Services\PembelianService;
use App\Support\Pesan;
use Illuminate\Http\Request;

class PembelianController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
        ], Pesan::umum(), Pesan::atribut());

        $pembelians = PembelianBahan::with('bahanBaku')
            ->when($request->filled('bahan_baku_id'), fn ($q) => $q->where('bahan_baku_id', $request->input('bahan_baku_id')))
            ->when($request->filled('dari'), fn ($q) => $q->whereDate('tanggal', '>=', $request->input('dari')))
            ->when($request->filled('sampai'), fn ($q) => $q->whereDate('tanggal', '<=', $request->input('sampai')))
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->paginate(15)->withQueryString();

        return view('pembelian.index', [
            'pembelians' => $pembelians,
            'bahans' => BahanBaku::orderBy('nama')->get(),
            'logs' => HargaBahanLog::with('bahanBaku')->latest()->limit(10)->get(),
        ]);
    }

    public function create()
    {
        return view('pembelian.create', ['bahans' => BahanBaku::orderBy('nama')->get()]);
    }

    public function store(Request $request, PembelianService $service)
    {
        $data = $request->validate([
            'bahan_baku_id' => ['required', 'exists:bahan_bakus,id'],
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'qty' => ['required', 'numeric', 'min:0.01'],
            'harga_satuan' => ['required', 'numeric', 'min:0'],
        ], Pesan::umum(), Pesan::atribut());

        $bahan = BahanBaku::findOrFail($data['bahan_baku_id']);
        $hargaLama = (float) $bahan->harga_beli;

        $service->catat($request->user(), $bahan->id, (float) $data['qty'], (float) $data['harga_satuan'], $data['tanggal']);

        $pesan = 'Belanja '.$bahan->nama.' tercatat, stok bertambah.';
        if (round($hargaLama, 2) !== round((float) $data['harga_satuan'], 2)) {
            $pesan .= ' Harga berubah dari Rp '.number_format($hargaLama, 0, ',', '.')
                .' ke Rp '.number_format((float) $data['harga_satuan'], 0, ',', '.')
                .' per '.$bahan->satuan.'. HPP dan BEP dihitung ulang otomatis.';
        }

        return redirect()->route('pembelian.index')->with('status', $pesan);
    }
}
