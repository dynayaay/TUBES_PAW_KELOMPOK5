<?php

namespace App\Http\Controllers;

use App\Models\BahanBaku;
use App\Models\HargaBahanLog;
use App\Models\PembelianBahan;
use App\Support\Pesan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BahanBakuController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'urut' => ['nullable', 'in:nama,stok,harga_beli'],
            'arah' => ['nullable', 'in:asc,desc'],
        ], Pesan::umum(), Pesan::atribut());

        $query = BahanBaku::query();

        if ($request->filled('q')) {
            $query->where('nama', 'like', '%'.$request->input('q').'%');
        }
        if ($request->boolean('menipis')) {
            $query->menipis();
        }

        $urut = $request->input('urut', 'nama');
        if ($urut === 'harga_beli' && ! $request->user()->isOwner()) {
            $urut = 'nama'; // staf tidak boleh melihat/mengurutkan harga beli
        }
        $arah = $request->input('arah') === 'desc' ? 'desc' : 'asc';

        return view('bahan_baku.index', [
            'bahans' => $query->orderBy($urut, $arah)->paginate(15)->withQueryString(),
        ]);
    }

    public function create()
    {
        return view('bahan_baku.form', ['bahan' => new BahanBaku()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), Pesan::umum(), Pesan::atribut());
        BahanBaku::create($data);

        return redirect()->route('bahan-baku.index')->with('status', 'Bahan baku ditambahkan.');
    }

    public function edit(BahanBaku $bahanBaku)
    {
        return view('bahan_baku.form', ['bahan' => $bahanBaku]);
    }

    public function update(Request $request, BahanBaku $bahanBaku)
    {
        $data = $request->validate($this->aturan($bahanBaku), Pesan::umum(), Pesan::atribut());

        $hargaLama = (float) $bahanBaku->harga_beli;
        $bahanBaku->update($data);

        if (round($hargaLama, 2) !== round((float) $data['harga_beli'], 2)) {
            HargaBahanLog::create([
                'bahan_baku_id' => $bahanBaku->id,
                'harga_lama' => $hargaLama,
                'harga_baru' => $data['harga_beli'],
                'user_id' => $request->user()->id,
            ]);
        }

        return redirect()->route('bahan-baku.index')->with('status', 'Bahan baku diperbarui.');
    }

    public function destroy(BahanBaku $bahanBaku)
    {
        if ($bahanBaku->menus()->exists() || PembelianBahan::where('bahan_baku_id', $bahanBaku->id)->exists()) {
            return back()->with('error', 'Bahan sudah dipakai di resep atau riwayat belanja, tidak bisa dihapus.');
        }

        $bahanBaku->delete();

        return back()->with('status', 'Bahan baku dihapus.');
    }

    private function aturan(?BahanBaku $bahan = null): array
    {
        return [
            'nama' => ['required', 'string', 'max:100', Rule::unique('bahan_bakus', 'nama')->ignore($bahan?->id)],
            'satuan' => ['required', 'in:gram,ml,pcs'],
            'harga_beli' => ['required', 'numeric', 'min:0'],
            'stok' => ['required', 'numeric', 'min:0'],
            'stok_minimum' => ['required', 'numeric', 'min:0'],
        ];
    }
}
