<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\PenjualanItem;
use App\Services\HppService;
use App\Support\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class MenuController extends Controller
{
    public function index(Request $request, HppService $hpp)
    {
        $menus = Menu::with('bahans')
            ->when($request->filled('q'), fn ($q) => $q->where('nama', 'like', '%'.$request->input('q').'%'))
            ->orderBy('nama')
            ->paginate(15)
            ->withQueryString();

        return view('menu.index', compact('menus', 'hpp'));
    }

    public function create()
    {
        return view('menu.form', [
            'menu' => new Menu(['aktif' => true]),
            'bahans' => BahanBaku::orderBy('nama')->get(),
            'resepLama' => collect(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), Pesan::umum(), Pesan::atribut());
        $resep = $this->susunResep($data['resep']);

        DB::transaction(function () use ($data, $resep) {
            $menu = Menu::create([
                'nama' => $data['nama'],
                'harga_jual' => $data['harga_jual'],
                'aktif' => (bool) $data['aktif'],
            ]);
            $menu->bahans()->sync($resep);
        });

        return redirect()->route('menu.index')->with('status', 'Menu dan resep disimpan.');
    }

    public function edit(Menu $menu)
    {
        return view('menu.form', [
            'menu' => $menu,
            'bahans' => BahanBaku::orderBy('nama')->get(),
            'resepLama' => $menu->bahans->pluck('pivot.jumlah', 'id'),
        ]);
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate($this->aturan($menu), Pesan::umum(), Pesan::atribut());
        $resep = $this->susunResep($data['resep']);

        DB::transaction(function () use ($data, $resep, $menu) {
            $menu->update([
                'nama' => $data['nama'],
                'harga_jual' => $data['harga_jual'],
                'aktif' => (bool) $data['aktif'],
            ]);
            $menu->bahans()->sync($resep);
        });

        return redirect()->route('menu.index')->with('status', 'Menu dan resep diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        if (PenjualanItem::where('menu_id', $menu->id)->exists()) {
            return back()->with('error', 'Menu sudah dipakai transaksi. Nonaktifkan saja lewat Edit.');
        }

        $menu->bahans()->detach();
        $menu->delete();

        return back()->with('status', 'Menu dihapus.');
    }

    private function aturan(?Menu $menu = null): array
    {
        return [
            'nama' => ['required', 'string', 'max:100', Rule::unique('menus', 'nama')->ignore($menu?->id)],
            'harga_jual' => ['required', 'numeric', 'min:0'],
            'aktif' => ['required', 'boolean'],
            'resep' => ['required', 'array'],
            'resep.*' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    /** Ubah input resep[bahan_id] => jumlah menjadi format sync(); jumlah kosong/0 diabaikan. */
    private function susunResep(array $resep): array
    {
        $valid = BahanBaku::pluck('id')->all();
        $sync = [];

        foreach ($resep as $bahanId => $jumlah) {
            if ((float) $jumlah > 0 && in_array((int) $bahanId, $valid, true)) {
                $sync[(int) $bahanId] = ['jumlah' => $jumlah];
            }
        }

        if (! $sync) {
            throw ValidationException::withMessages(['resep' => 'Isi jumlah untuk minimal satu bahan baku pada resep.']);
        }

        return $sync;
    }
}
