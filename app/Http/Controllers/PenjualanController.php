<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Penjualan;
use App\Services\PenjualanService;
use App\Support\Pesan;
use Illuminate\Http\Request;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'status' => ['nullable', 'in:diproses,selesai,batal'],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date'],
            'urut' => ['nullable', 'in:tanggal,total,kode'],
            'arah' => ['nullable', 'in:asc,desc'],
        ], Pesan::umum(), Pesan::atribut());

        $query = Penjualan::with('kasir')->withCount('items');

        if ($request->filled('q')) {
            $query->where('kode', 'like', '%'.$request->input('q').'%');
        }
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }
        if ($request->filled('dari')) {
            $query->whereDate('tanggal', '>=', $request->input('dari'));
        }
        if ($request->filled('sampai')) {
            $query->whereDate('tanggal', '<=', $request->input('sampai'));
        }

        $urut = $request->input('urut', 'tanggal');
        $arah = $request->input('arah') === 'asc' ? 'asc' : 'desc';

        return view('penjualan.index', [
            'penjualans' => $query->orderBy($urut, $arah)->orderByDesc('id')->paginate(15)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('penjualan.create', [
            'menus' => Menu::where('aktif', true)->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request, PenjualanService $service)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'qty' => ['required', 'array'],
            'qty.*' => ['nullable', 'integer', 'min:0', 'max:999'],
        ], Pesan::umum(), Pesan::atribut());

        $aktif = Menu::where('aktif', true)->pluck('id')->all();
        $items = [];
        foreach ($data['qty'] as $menuId => $qty) {
            if ((int) $qty > 0 && in_array((int) $menuId, $aktif, true)) {
                $items[] = ['menu_id' => (int) $menuId, 'qty' => (int) $qty];
            }
        }

        $penjualan = $service->buat($request->user(), $data['tanggal'], $items);

        return redirect()->route('penjualan.show', $penjualan)
            ->with('status', 'Transaksi '.$penjualan->kode.' tersimpan dengan status diproses.');
    }

    public function show(Penjualan $penjualan)
    {
        return view('penjualan.show', [
            'penjualan' => $penjualan->load('items.menu', 'kasir'),
        ]);
    }

    public function ubahStatus(Request $request, Penjualan $penjualan, PenjualanService $service)
    {
        $request->validate(['status' => ['required', 'in:selesai,batal']], Pesan::umum(), Pesan::atribut());

        if ($penjualan->status === Penjualan::SELESAI && ! $request->user()->isOwner()) {
            abort(403, 'Hanya Pemilik yang boleh membatalkan transaksi yang sudah selesai.');
        }

        $service->ubahStatus($penjualan, $request->input('status'));

        return back()->with('status', 'Status transaksi '.$penjualan->kode.' menjadi '.$request->input('status').'.');
    }
}
