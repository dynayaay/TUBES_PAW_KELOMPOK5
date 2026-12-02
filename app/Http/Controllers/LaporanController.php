<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Penjualan;
use App\Services\HppService;
use App\Services\LaporanService;
use App\Support\Pesan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function penjualan(Request $request, LaporanService $laporan)
    {
        $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
            'status' => ['nullable', 'in:diproses,selesai,batal'],
        ], Pesan::umum(), Pesan::atribut());

        $dari = $request->input('dari') ?: now()->startOfMonth()->toDateString();
        $sampai = $request->input('sampai') ?: now()->toDateString();

        $query = Penjualan::with('kasir')
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->orderBy('tanggal')->orderBy('id');

        if ($request->input('export') === 'csv') {
            $rows = $query->get()->map(fn ($p) => [
                $p->kode, $p->tanggal->format('Y-m-d'), $p->kasir->name, $p->status, (float) $p->total,
            ]);

            return $this->csv("laporan-penjualan_{$dari}_sd_{$sampai}.csv", ['Kode', 'Tanggal', 'Kasir', 'Status', 'Total'], $rows);
        }

        return view('laporan.penjualan', [
            'dari' => $dari,
            'sampai' => $sampai,
            'ringkasan' => $laporan->ringkasan($dari, $sampai),
            'penjualans' => $query->paginate(20)->withQueryString(),
        ]);
    }

    public function stok(Request $request)
    {
        $query = BahanBaku::query()
            ->when($request->boolean('menipis'), fn ($q) => $q->menipis())
            ->orderBy('nama');

        if ($request->input('export') === 'csv') {
            $rows = $query->get()->map(fn ($b) => [
                $b->nama, $b->satuan, (float) $b->stok, (float) $b->stok_minimum,
                (float) $b->stok <= (float) $b->stok_minimum ? 'Menipis' : 'Aman',
            ]);

            return $this->csv('laporan-stok_'.now()->toDateString().'.csv', ['Bahan', 'Satuan', 'Stok', 'Stok minimum', 'Status'], $rows);
        }

        return view('laporan.stok', ['bahans' => $query->get()]);
    }

    public function hpp(Request $request, HppService $hpp)
    {
        $ringkasan = $hpp->ringkasan();

        if ($request->input('export') === 'csv') {
            $rows = collect($ringkasan)->map(fn ($r) => [
                $r['menu'], $r['harga_jual'], $r['hpp'], $r['margin'],
                $r['bep_unit'] ?? 'Tidak tercapai (margin <= 0)',
                $r['bep_rupiah'] ?? 'Tidak tercapai (margin <= 0)',
            ]);

            return $this->csv('laporan-hpp-bep_'.now()->toDateString().'.csv', ['Menu', 'Harga jual', 'HPP', 'Margin', 'BEP (unit)', 'BEP (rupiah)'], $rows);
        }

        return view('laporan.hpp', [
            'ringkasan' => $ringkasan,
            'biayaTetap' => $hpp->totalBiayaTetap(),
        ]);
    }

    private function csv(string $nama, array $header, iterable $rows)
    {
        return response()->streamDownload(function () use ($header, $rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM agar Excel membaca UTF-8
            fputcsv($out, $header, ',', '"', '\\');
            foreach ($rows as $row) {
                fputcsv($out, is_array($row) ? $row : (array) $row, ',', '"', '\\');
            }
            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
