@extends('layouts.app')
@section('title', $biaya->exists ? 'Edit Biaya Tetap' : 'Tambah Biaya Tetap')

@section('content')
<h1 class="mb-4 text-2xl font-semibold">{{ $biaya->exists ? 'Edit' : 'Tambah' }} Biaya Tetap</h1>

<form method="POST" action="{{ $biaya->exists ? route('biaya-tetap.update', $biaya) : route('biaya-tetap.store') }}"
      class="max-w-lg space-y-4 rounded-lg border border-stone-200 bg-white p-5">
    @csrf
    @if ($biaya->exists) @method('PUT') @endif

    @include('partials.field', ['name' => 'nama', 'label' => 'Nama biaya', 'value' => $biaya->nama])
    @include('partials.field', ['name' => 'nominal_bulanan', 'label' => 'Nominal per bulan (Rp)', 'type' => 'number', 'value' => $biaya->nominal_bulanan])

    <div class="flex gap-3">
        <button class="rounded bg-stone-900 px-4 py-2 text-white hover:bg-stone-700">Simpan</button>
        <a href="{{ route('biaya-tetap.index') }}" class="rounded border border-stone-300 px-4 py-2">Batal</a>
    </div>
</form>
@endsection
