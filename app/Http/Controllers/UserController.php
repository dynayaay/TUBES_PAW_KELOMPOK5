<?php

namespace App\Http\Controllers;

use App\Models\PembelianBahan;
use App\Models\Penjualan;
use App\Models\User;
use App\Support\Pesan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::query()
            ->when($request->filled('q'), function ($q) use ($request) {
                $kata = '%'.$request->input('q').'%';
                $q->where(fn ($w) => $w->where('name', 'like', $kata)->orWhere('email', 'like', $kata));
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('pengguna.index', compact('users'));
    }

    public function create()
    {
        return view('pengguna.form', ['pengguna' => new User(['role' => User::STAFF])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), Pesan::umum(), $this->atribut());
        User::create($data);

        return redirect()->route('pengguna.index')->with('status', 'Pengguna ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('pengguna.form', ['pengguna' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate($this->aturan($user), Pesan::umum(), $this->atribut());

        if ($user->id === $request->user()->id && $data['role'] !== User::OWNER) {
            return back()->withInput()->with('error', 'Anda tidak bisa menurunkan peran akun Anda sendiri.');
        }

        if (empty($data['password'])) {
            unset($data['password']); // kosong = password tidak diubah
        }

        $user->update($data);

        return redirect()->route('pengguna.index')->with('status', 'Pengguna diperbarui.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri.');
        }

        if (Penjualan::where('user_id', $user->id)->exists() || PembelianBahan::where('user_id', $user->id)->exists()) {
            return back()->with('error', 'Pengguna ini punya riwayat transaksi, tidak bisa dihapus.');
        }

        $user->delete();

        return back()->with('status', 'Pengguna dihapus.');
    }

    private function aturan(?User $user = null): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8'],
            'role' => ['required', 'in:owner,staff'],
        ];
    }

    private function atribut(): array
    {
        return Pesan::atribut() + ['name' => 'Nama'];
    }
}
