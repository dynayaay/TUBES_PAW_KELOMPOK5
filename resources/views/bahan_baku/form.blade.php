@extends('layouts.app')
@section('title', $bahan->exists ? 'Edit Bahan Baku' : 'Tambah Bahan Baku')

@section('content')
<h1 class="mb-4 text-2xl font-semibold">{{ $bahan->exists ? 'Edit' : 'Tambah' }} Bahan Baku</h1>

<form method="POST" action="{{ $bahan->exists ? route('bahan-baku.update', $bahan) : route('bahan-baku.store') }}"
      class="max-w-lg space-y-4 rounded-lg border border-stone-200 bg-white p-5">
    @csrf
    @if ($bahan->exists) @method('PUT') @endif

    @include('partials.field', ['name' => 'nama', 'label' => 'Nama bahan', 'value' => $bahan->nama])

    <div>
        <label for="satuan" class="block text-sm font-medium">Satuan dasar</label>
        <select id="satuan" name="satuan" class="mt-1 w-full rounded border border-stone-300 px-3 py-2">
            @foreach (['gram', 'ml', 'pcs'] as $s)
                <option value="{{ $s }}" @selected(old('satuan', $bahan->satuan) === $s)>{{ $s }}</option>
            @endforeach
        </select>
        @error('satuan') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    @include('partials.field', ['name' => 'harga_beli', 'label' => 'Harga beli per 1 satuan (Rp)', 'type' => 'number', 'value' => $bahan->harga_beli])
    @include('partials.field', ['name' => 'stok', 'label' => 'Stok saat ini', 'type' => 'number', 'value' => $bahan->stok ?? 0])
    @include('partials.field', ['name' => 'stok_minimum', 'label' => 'Stok minimum (batas menipis)', 'type' => 'number', 'value' => $bahan->stok_minimum ?? 0])

    <div class="flex gap-3">
        <button class="rounded bg-stone-900 px-4 py-2 text-white hover:bg-stone-700">Simpan</button>
        <a href="{{ route('bahan-baku.index') }}" class="rounded border border-stone-300 px-4 py-2">Batal</a>
    </div>
</form>
@endsection
