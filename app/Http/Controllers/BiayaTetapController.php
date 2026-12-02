<?php

namespace App\Http\Controllers;

use App\Models\BiayaTetap;
use App\Support\Pesan;
use Illuminate\Http\Request;

class BiayaTetapController extends Controller
{
    public function index()
    {
        return view('biaya_tetap.index', [
            'biayas' => BiayaTetap::orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('biaya_tetap.form', ['biaya' => new BiayaTetap()]);
    }

    public function store(Request $request)
    {
        BiayaTetap::create($request->validate($this->aturan(), Pesan::umum(), Pesan::atribut()));

        return redirect()->route('biaya-tetap.index')->with('status', 'Biaya tetap ditambahkan.');
    }

    public function edit(BiayaTetap $biayaTetap)
    {
        return view('biaya_tetap.form', ['biaya' => $biayaTetap]);
    }

    public function update(Request $request, BiayaTetap $biayaTetap)
    {
        $biayaTetap->update($request->validate($this->aturan(), Pesan::umum(), Pesan::atribut()));

        return redirect()->route('biaya-tetap.index')->with('status', 'Biaya tetap diperbarui.');
    }

    public function destroy(BiayaTetap $biayaTetap)
    {
        $biayaTetap->delete();

        return back()->with('status', 'Biaya tetap dihapus.');
    }

    private function aturan(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'nominal_bulanan' => ['required', 'numeric', 'min:0'],
        ];
    }
}
