@extends('layouts.app')
@section('title', 'Transaksi Baru')

@section('content')
<h1 class="mb-4 text-2xl font-semibold">Transaksi Baru</h1>

<form method="POST" action="{{ route('penjualan.store') }}" data-qty-form
      class="mt-2 max-w-2xl space-y-4 rounded-lg border border-stone-200 bg-white p-5">
    @csrf
    @include('partials.field', ['name' => 'tanggal', 'label' => 'Tanggal', 'type' => 'date', 'value' => now()->toDateString()])

    <div>
        <h2 class="mb-2">Pilih menu</h2>
        <div class="space-y-1">
            @forelse ($menus as $m)
                <div class="qty-row" data-qty-row data-harga="{{ (float) $m->harga_jual }}">
                    <label for="qty_{{ $m->id }}" class="flex-1 text-sm">
                        {{ $m->nama }}
                        <span class="block font-normal text-stone-500">Rp {{ number_format($m->harga_jual, 0, ',', '.') }}</span>
                    </label>
                    <div class="stepper">
                        <button type="button" class="step-btn" data-step="-1" aria-label="Kurangi {{ $m->nama }}">&minus;</button>
                        <input id="qty_{{ $m->id }}" name="qty[{{ $m->id }}]" type="number" min="0" max="999" step="1"
                               inputmode="numeric" value="{{ old('qty.'.$m->id, 0) }}" class="px-2 py-2">
                        <button type="button" class="step-btn" data-step="1" aria-label="Tambah {{ $m->nama }}">+</button>
                    </div>
                    @error('qty.'.$m->id) <span class="text-sm text-red-600">{{ $message }}</span> @enderror
                </div>
            @empty
                <p class="text-sm text-red-600">Belum ada menu aktif. Minta Pemilik menambahkan menu.</p>
            @endforelse
        </div>
        @error('qty') <p class="mt-1 text-sm text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="total-bar" aria-live="polite">
        <span><span data-items>0</span> item</span>
        <strong data-total>Rp 0</strong>
    </div>

    <p class="text-sm text-stone-500">Transaksi tersimpan berstatus <strong>Diproses</strong>. Stok baru berkurang saat Anda menekan Selesaikan.</p>

    <div class="flex gap-3">
        <button class="bg-stone-900 px-4 py-2">Simpan transaksi</button>
        <a href="{{ route('penjualan.index') }}" class="border border-stone-300 px-4 py-2">Batal</a>
    </div>
</form>
@endsection