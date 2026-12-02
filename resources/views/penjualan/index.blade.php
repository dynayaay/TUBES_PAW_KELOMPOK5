@extends('layouts.app')
@section('title', 'Transaksi')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Transaksi Penjualan</h1>
    <a href="{{ route('penjualan.create') }}" class="rounded bg-stone-900 px-4 py-2 text-sm text-white hover:bg-stone-700">+ Transaksi baru</a>
</div>

<form method="GET" class="mb-4 flex flex-wrap items-end gap-3">
    <div>
        <label for="q" class="block text-sm">Kode</label>
        <input id="q" name="q" value="{{ request('q') }}" class="rounded border border-stone-300 px-3 py-2">
    </div>
    <div>
        <label for="status" class="block text-sm">Status</label>
        <select id="status" name="status" class="rounded border border-stone-300 px-3 py-2">
            <option value="">Semua</option>
            @foreach (['diproses', 'selesai', 'batal'] as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label for="dari" class="block text-sm">Dari</label>
        <input id="dari" type="date" name="dari" value="{{ request('dari') }}" class="rounded border border-stone-300 px-3 py-2">
    </div>
    <div>
        <label for="sampai" class="block text-sm">Sampai</label>
        <input id="sampai" type="date" name="sampai" value="{{ request('sampai') }}" class="rounded border border-stone-300 px-3 py-2">
    </div>
    <div>
        <label for="urut" class="block text-sm">Urutkan</label>
        <select id="urut" name="urut" class="rounded border border-stone-300 px-3 py-2">
            <option value="tanggal" @selected(request('urut', 'tanggal') === 'tanggal')>Tanggal</option>
            <option value="total" @selected(request('urut') === 'total')>Total</option>
            <option value="kode" @selected(request('urut') === 'kode')>Kode</option>
        </select>
    </div>
    <div>
        <label for="arah" class="block text-sm">Arah</label>
        <select id="arah" name="arah" class="rounded border border-stone-300 px-3 py-2">
            <option value="desc" @selected(request('arah', 'desc') === 'desc')>Turun</option>
            <option value="asc" @selected(request('arah') === 'asc')>Naik</option>
        </select>
    </div>
    <button class="rounded bg-stone-900 px-4 py-2 text-sm text-white">Terapkan</button>
</form>

<div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
    <table class="min-w-full text-sm">
        <thead class="bg-stone-100 text-left"><tr><th class="px-3 py-2">Kode</th><th class="px-3 py-2">Tanggal</th><th class="px-3 py-2">Kasir</th><th class="px-3 py-2">Item</th><th class="px-3 py-2">Total</th><th class="px-3 py-2">Status</th><th class="px-3 py-2"></th></tr></thead>
        <tbody>
        @forelse ($penjualans as $p)
            <tr class="border-t">
                <td class="px-3 py-2 font-medium">{{ $p->kode }}</td>
                <td class="px-3 py-2">{{ $p->tanggal->format('d/m/Y') }}</td>
                <td class="px-3 py-2">{{ $p->kasir->name }}</td>
                <td class="px-3 py-2">{{ $p->items_count }}</td>
                <td class="px-3 py-2">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
                <td class="px-3 py-2">@include('partials.status', ['status' => $p->status])</td>
                <td class="px-3 py-2"><a href="{{ route('penjualan.show', $p) }}" class="text-blue-700">Detail</a></td>
            </tr>
        @empty
            <tr><td colspan="7" class="px-3 py-6 text-center text-stone-500">Belum ada transaksi yang cocok.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $penjualans->links() }}</div>
@endsection
