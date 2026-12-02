@extends('layouts.app')
@section('title', $pengguna->exists ? 'Edit Pengguna' : 'Tambah Pengguna')

@section('content')
<h1 class="mb-4 text-2xl font-semibold">{{ $pengguna->exists ? 'Edit' : 'Tambah' }} Pengguna</h1>

<form method="POST" action="{{ $pengguna->exists ? route('pengguna.update', $pengguna) : route('pengguna.store') }}"
      class="max-w-lg space-y-4 rounded-lg border border-stone-200 bg-white p-5">
    @csrf
    @if ($pengguna->exists) @method('PUT') @endif

    @include('partials.field', ['name' => 'name', 'label' => 'Nama', 'value' => $pengguna->name])
    @include('partials.field', ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'value' => $pengguna->email])
    @include('partials.field', ['name' => 'password', 'label' => $pengguna->exists ? 'Password baru (kosongkan jika tidak diubah)' : 'Password (min. 8 karakter)', 'type' => 'password'])

    <div>
        <label for="role" class="block text-sm font-medium">Peran</label>
        <select id="role" name="role" class="mt-1 w-full rounded border border-stone-300 px-3 py-2">
            <option value="staff" @selected(old('role', $pengguna->role) === 'staff')>Staf (transaksi dan stok)</option>
            <option value="owner" @selected(old('role', $pengguna->role) === 'owner')>Pemilik (semua data)</option>
        </select>
        @error('role') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="flex gap-3">
        <button class="rounded bg-stone-900 px-4 py-2 text-white hover:bg-stone-700">Simpan</button>
        <a href="{{ route('pengguna.index') }}" class="rounded border border-stone-300 px-4 py-2">Batal</a>
    </div>
</form>
@endsection
