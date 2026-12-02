@extends('layouts.app')
@section('title', 'Bahan Baku & Stok')

@section('content')
@php $owner = auth()->user()->isOwner(); @endphp
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Bahan Baku &amp; Stok</h1>
    @if ($owner)
        <a href="{{ route('bahan-baku.create') }}" class="rounded bg-stone-900 px-4 py-2 text-sm text-white hover:bg-stone-700">+ Bahan baku</a>
    @endif
</div>

<form method="GET" class="mb-4 flex flex-wrap items-end gap-3">
    <div>
        <label for="q" class="block text-sm">Cari nama</label>
        <input id="q" name="q" value="{{ request('q') }}" class="rounded border border-stone-300 px-3 py-2">
    </div>
    <div>
        <label for="urut" class="block text-sm">Urutkan</label>
        <select id="urut" name="urut" class="rounded border border-stone-300 px-3 py-2">
            <option value="nama" @selected(request('urut', 'nama') === 'nama')>Nama</option>
            <option value="stok" @selected(request('urut') === 'stok')>Stok</option>
            @if ($owner)<option value="harga_beli" @selected(request('urut') === 'harga_beli')>Harga beli</option>@endif
        </select>
    </div>
    <div>
        <label for="arah" class="block text-sm">Arah</label>
        <select id="arah" name="arah" class="rounded border border-stone-300 px-3 py-2">
            <option value="asc" @selected(request('arah', 'asc') === 'asc')>Naik</option>
            <option value="desc" @selected(request('arah') === 'desc')>Turun</option>
        </select>
    </div>
    <label class="flex items-center gap-2 pb-2 text-sm">
        <input type="checkbox" name="menipis" value="1" @checked(request()->boolean('menipis'))> Stok menipis saja
    </label>
    <button class="rounded bg-stone-900 px-4 py-2 text-sm text-white">Terapkan</button>
</form>

<div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
    <table class="min-w-full text-sm">
        <thead class="bg-stone-100 text-left">
            <tr>
                <th class="px-3 py-2">Bahan</th>
                <th class="px-3 py-2">Stok</th>
                <th class="px-3 py-2">Minimum</th>
                @if ($owner)<th class="px-3 py-2">Harga beli / satuan</th>@endif
                <th class="px-3 py-2">Status</th>
                @if ($owner)<th class="px-3 py-2"></th>@endif
            </tr>
        </thead>
        <tbody>
        @forelse ($bahans as $b)
            @php $menipis = (float) $b->stok <= (float) $b->stok_minimum; @endphp
            <tr class="border-t">
                <td class="px-3 py-2 font-medium">{{ $b->nama }}</td>
                <td class="px-3 py-2">{{ rtrim(rtrim(number_format($b->stok, 2, ',', '.'), '0'), ',') }} {{ $b->satuan }}</td>
                <td class="px-3 py-2">{{ rtrim(rtrim(number_format($b->stok_minimum, 2, ',', '.'), '0'), ',') }} {{ $b->satuan }}</td>
                @if ($owner)<td class="px-3 py-2">Rp {{ number_format($b->harga_beli, 0, ',', '.') }} / {{ $b->satuan }}</td>@endif
                <td class="px-3 py-2">
                    <span class="rounded px-2 py-0.5 text-xs font-medium {{ $menipis ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">{{ $menipis ? 'Menipis' : 'Aman' }}</span>
                </td>
                @if ($owner)
                <td class="px-3 py-2">
                    <div class="flex gap-3">
                        <a href="{{ route('bahan-baku.edit', $b) }}" class="text-blue-700">Edit</a>
                        <form method="POST" action="{{ route('bahan-baku.destroy', $b) }}" onsubmit="return confirm('Hapus bahan ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-700">Hapus</button>
                        </form>
                    </div>
                </td>
                @endif
            </tr>
        @empty
            <tr><td colspan="6" class="px-3 py-6 text-center text-stone-500">Tidak ada bahan baku yang cocok.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $bahans->links() }}</div>
@endsection
