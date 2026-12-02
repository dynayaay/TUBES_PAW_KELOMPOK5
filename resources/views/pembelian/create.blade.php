@extends('layouts.app')
@section('title', 'Catat Belanja')

@section('content')
<h1 class="mb-4 text-2xl font-semibold">Catat Belanja Bahan</h1>

<form method="POST" action="{{ route('pembelian.store') }}" class="max-w-lg space-y-4 rounded-lg border border-stone-200 bg-white p-5">
    @csrf
    <div>
        <label for="bahan_baku_id" class="block text-sm font-medium">Bahan baku</label>
        <select id="bahan_baku_id" name="bahan_baku_id" class="mt-1 w-full rounded border border-stone-300 px-3 py-2">
            <option value="">Pilih bahan</option>
            @foreach ($bahans as $b)
                <option value="{{ $b->id }}" @selected((string) old('bahan_baku_id') === (string) $b->id)>
                    {{ $b->nama }} (harga terakhir Rp {{ number_format($b->harga_beli, 0, ',', '.') }}/{{ $b->satuan }})
                </option>
            @endforeach
        </select>
        @error('bahan_baku_id') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    @include('partials.field', ['name' => 'tanggal', 'label' => 'Tanggal belanja', 'type' => 'date', 'value' => now()->toDateString()])
    @include('partials.field', ['name' => 'qty', 'label' => 'Jumlah dibeli (dalam satuan dasar bahan)', 'type' => 'number'])
    @include('partials.field', ['name' => 'harga_satuan', 'label' => 'Harga per 1 satuan dasar (Rp)', 'type' => 'number'])

    <p class="text-sm text-stone-500">Jika harga berbeda dari harga terakhir, harga bahan diperbarui dan HPP/BEP semua menu terkait dihitung ulang otomatis.</p>

    <div class="flex gap-3">
        <button class="rounded bg-stone-900 px-4 py-2 text-white hover:bg-stone-700">Simpan</button>
        <a href="{{ route('pembelian.index') }}" class="rounded border border-stone-300 px-4 py-2">Batal</a>
    </div>
</form>
@endsection
