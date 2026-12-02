@extends('layouts.app')
@section('title', 'Laporan Penjualan')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Laporan Penjualan</h1>
    <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="rounded border border-stone-300 bg-white px-4 py-2 text-sm hover:bg-stone-100">Export CSV</a>
</div>

<form method="GET" class="mb-4 flex flex-wrap items-end gap-3">
    <div>
        <label for="dari" class="block text-sm">Dari</label>
        <input id="dari" type="date" name="dari" value="{{ $dari }}" class="rounded border border-stone-300 px-3 py-2">
    </div>
    <div>
        <label for="sampai" class="block text-sm">Sampai</label>
        <input id="sampai" type="date" name="sampai" value="{{ $sampai }}" class="rounded border border-stone-300 px-3 py-2">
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
    <button class="rounded bg-stone-900 px-4 py-2 text-sm text-white">Terapkan</button>
</form>

<div class="mb-2 grid gap-4 sm:grid-cols-3">
    <div class="rounded-lg border border-stone-200 bg-white p-4"><p class="text-sm text-stone-500">Transaksi selesai</p><p class="text-xl font-semibold">{{ $ringkasan['jumlah'] }}</p></div>
    <div class="rounded-lg border border-stone-200 bg-white p-4"><p class="text-sm text-stone-500">Omzet (selesai)</p><p class="text-xl font-semibold">Rp {{ number_format($ringkasan['omzet'], 0, ',', '.') }}</p></div>
    <div class="rounded-lg border border-stone-200 bg-white p-4"><p class="text-sm text-stone-500">Laba kotor (selesai)</p><p class="text-xl font-semibold">Rp {{ number_format($ringkasan['laba'], 0, ',', '.') }}</p></div>
</div>
<p class="mb-4 text-xs text-stone-500">Ringkasan hanya menghitung transaksi berstatus Selesai pada rentang tanggal. Tabel di bawah mengikuti filter status.</p>

<div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
    <table class="min-w-full text-sm">
        <thead class="bg-stone-100 text-left"><tr><th class="px-3 py-2">Kode</th><th class="px-3 py-2">Tanggal</th><th class="px-3 py-2">Kasir</th><th class="px-3 py-2">Status</th><th class="px-3 py-2">Total</th></tr></thead>
        <tbody>
        @forelse ($penjualans as $p)
            <tr class="border-t">
                <td class="px-3 py-2"><a href="{{ route('penjualan.show', $p) }}" class="text-blue-700">{{ $p->kode }}</a></td>
                <td class="px-3 py-2">{{ $p->tanggal->format('d/m/Y') }}</td>
                <td class="px-3 py-2">{{ $p->kasir->name }}</td>
                <td class="px-3 py-2">@include('partials.status', ['status' => $p->status])</td>
                <td class="px-3 py-2">Rp {{ number_format($p->total, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-3 py-6 text-center text-stone-500">Tidak ada transaksi pada rentang ini.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $penjualans->links() }}</div>
@endsection
