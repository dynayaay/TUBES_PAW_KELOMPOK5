@extends('layouts.app')
@section('title', $menu->exists ? 'Edit Menu' : 'Tambah Menu')

@section('content')
<h1 class="mb-4 text-2xl font-semibold">{{ $menu->exists ? 'Edit' : 'Tambah' }} Menu</h1>

<form method="POST" action="{{ $menu->exists ? route('menu.update', $menu) : route('menu.store') }}"
      class="max-w-2xl space-y-4 rounded-lg border border-stone-200 bg-white p-5">
    @csrf
    @if ($menu->exists) @method('PUT') @endif

    @include('partials.field', ['name' => 'nama', 'label' => 'Nama menu', 'value' => $menu->nama])
    @include('partials.field', ['name' => 'harga_jual', 'label' => 'Harga jual (Rp)', 'type' => 'number', 'value' => $menu->harga_jual])

    <label class="flex items-center gap-2 text-sm">
        <input type="hidden" name="aktif" value="0">
        <input type="checkbox" name="aktif" value="1" @checked((string) old('aktif', $menu->aktif ? '1' : '0') === '1')>
        Menu aktif (muncul di form transaksi)
    </label>

    <div>
        <h2 class="mb-1 font-medium">Resep (jumlah bahan per 1 porsi)</h2>
        <p class="mb-2 text-sm text-stone-500">Kosongkan bahan yang tidak dipakai. Jumlah memakai satuan dasar bahan.</p>
        @error('resep') <p class="mb-2 text-sm text-red-600">{{ $message }}</p> @enderror
        <div class="space-y-2">
            @forelse ($bahans as $b)
                <div class="flex items-center gap-3">
                    <label for="resep_{{ $b->id }}" class="w-1/2 text-sm">{{ $b->nama }}</label>
                    <input id="resep_{{ $b->id }}" name="resep[{{ $b->id }}]" type="number" step="any" min="0"
                           value="{{ old('resep.'.$b->id, $resepLama[$b->id] ?? '') }}"
                           class="w-32 rounded border border-stone-300 px-3 py-2">
                    <span class="text-sm text-stone-500">{{ $b->satuan }}</span>
                    @error('resep.'.$b->id) <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
            @empty
                <p class="text-sm text-red-600">Belum ada bahan baku. Tambahkan bahan baku dulu.</p>
            @endforelse
        </div>
    </div>

    <div class="flex gap-3">
        <button class="rounded bg-stone-900 px-4 py-2 text-white hover:bg-stone-700">Simpan</button>
        <a href="{{ route('menu.index') }}" class="rounded border border-stone-300 px-4 py-2">Batal</a>
    </div>
</form>
@endsection
