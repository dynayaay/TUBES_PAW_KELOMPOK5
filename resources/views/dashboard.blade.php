@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h1 class="mb-4 text-2xl font-semibold">Dashboard</h1>

<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-lg border border-stone-200 bg-white p-4">
        <p class="text-sm text-stone-500">Omzet hari ini</p>
        <p class="text-xl font-semibold">Rp {{ number_format($hariIni['omzet'], 0, ',', '.') }}</p>
    </div>
    <div class="rounded-lg border border-stone-200 bg-white p-4">
        <p class="text-sm text-stone-500">Transaksi selesai hari ini</p>
        <p class="text-xl font-semibold">{{ $hariIni['jumlah'] }}</p>
    </div>
    <div class="rounded-lg border border-stone-200 bg-white p-4">
        <p class="text-sm text-stone-500">Menunggu diselesaikan</p>
        <p class="text-xl font-semibold">{{ $diproses }}</p>
    </div>
    <div class="rounded-lg border border-stone-200 bg-white p-4">
        <p class="text-sm text-stone-500">Bahan stok menipis</p>
        <p class="text-xl font-semibold">{{ $stokMenipis->count() }}</p>
    </div>
</div>

<div class="mt-6 flex flex-wrap gap-3">
    <a href="{{ route('penjualan.create') }}" class="rounded bg-stone-900 px-4 py-2 text-sm text-white hover:bg-stone-700">+ Transaksi baru</a>
    <a href="{{ route('bahan-baku.index', ['menipis' => 1]) }}" class="rounded border border-stone-300 bg-white px-4 py-2 text-sm hover:bg-stone-100">Lihat stok menipis</a>
</div>

@if ($stokMenipis->isNotEmpty())
<section class="mt-6">
    <h2 class="mb-2 text-lg font-semibold">Perlu belanja</h2>
    <div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
        <table class="min-w-full text-sm">
            <thead class="bg-stone-100 text-left"><tr><th class="px-3 py-2">Bahan</th><th class="px-3 py-2">Stok</th><th class="px-3 py-2">Minimum</th></tr></thead>
            <tbody>
            @foreach ($stokMenipis as $b)
                <tr class="border-t"><td class="px-3 py-2">{{ $b->nama }}</td>
                    <td class="px-3 py-2 text-red-700">{{ rtrim(rtrim(number_format($b->stok, 2, ',', '.'), '0'), ',') }} {{ $b->satuan }}</td>
                    <td class="px-3 py-2">{{ rtrim(rtrim(number_format($b->stok_minimum, 2, ',', '.'), '0'), ',') }} {{ $b->satuan }}</td></tr>
            @endforeach
            </tbody>
        </table>
    </div>
</section>
@endif

@isset($bulan)
<h2 class="mb-2 mt-8 text-lg font-semibold">Keuangan bulan ini (khusus Pemilik)</h2>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
    <div class="rounded-lg border border-stone-200 bg-white p-4">
        <p class="text-sm text-stone-500">Omzet bulan ini</p>
        <p class="text-xl font-semibold">Rp {{ number_format($bulan['omzet'], 0, ',', '.') }}</p>
    </div>
    <div class="rounded-lg border border-stone-200 bg-white p-4">
        <p class="text-sm text-stone-500">Laba kotor (omzet - HPP)</p>
        <p class="text-xl font-semibold">Rp {{ number_format($bulan['laba'], 0, ',', '.') }}</p>
    </div>
    <div class="rounded-lg border border-stone-200 bg-white p-4">
        <p class="text-sm text-stone-500">Biaya tetap per bulan</p>
        <p class="text-xl font-semibold">Rp {{ number_format($biayaTetap, 0, ',', '.') }}</p>
    </div>
    <div class="rounded-lg border p-4 {{ $bepTercapai ? 'border-green-300 bg-green-50' : 'border-amber-300 bg-amber-50' }}">
        <p class="text-sm text-stone-600">Status BEP bulan ini</p>
        @if ($bepTercapai)
            <p class="text-xl font-semibold text-green-800">Sudah tercapai</p>
        @else
            <p class="text-xl font-semibold text-amber-800">Kurang Rp {{ number_format($sisaKeBep, 0, ',', '.') }}</p>
        @endif
    </div>
</div>
<p class="mt-2 text-xs text-stone-500">BEP bulan ini dianggap tercapai bila laba kotor bulan berjalan sudah menutup total biaya tetap.</p>

<div class="mt-6 grid gap-6 lg:grid-cols-2">
    <section>
        <h3 class="mb-2 font-semibold">HPP &amp; BEP per menu</h3>
        <div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="bg-stone-100 text-left"><tr><th class="px-3 py-2">Menu</th><th class="px-3 py-2">HPP</th><th class="px-3 py-2">BEP (unit)</th></tr></thead>
                <tbody>
                @forelse ($hppMenu as $r)
                    <tr class="border-t"><td class="px-3 py-2">{{ $r['menu'] }}</td>
                        <td class="px-3 py-2">Rp {{ number_format($r['hpp'], 0, ',', '.') }}</td>
                        <td class="px-3 py-2">{{ $r['bep_unit'] !== null ? number_format($r['bep_unit'], 0, ',', '.') : 'Margin minus' }}</td></tr>
                @empty
                    <tr><td colspan="3" class="px-3 py-4 text-stone-500">Belum ada menu aktif.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
    <section>
        <h3 class="mb-2 font-semibold">Perubahan harga bahan terakhir</h3>
        <div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
            <table class="min-w-full text-sm">
                <thead class="bg-stone-100 text-left"><tr><th class="px-3 py-2">Bahan</th><th class="px-3 py-2">Lama</th><th class="px-3 py-2">Baru</th><th class="px-3 py-2">Waktu</th></tr></thead>
                <tbody>
                @forelse ($logHarga as $l)
                    <tr class="border-t"><td class="px-3 py-2">{{ $l->bahanBaku->nama }}</td>
                        <td class="px-3 py-2">Rp {{ number_format($l->harga_lama, 0, ',', '.') }}</td>
                        <td class="px-3 py-2 {{ $l->harga_baru > $l->harga_lama ? 'text-red-700' : 'text-green-700' }}">Rp {{ number_format($l->harga_baru, 0, ',', '.') }}</td>
                        <td class="px-3 py-2">{{ $l->created_at->format('d/m/Y H:i') }}</td></tr>
                @empty
                    <tr><td colspan="4" class="px-3 py-4 text-stone-500">Belum ada perubahan harga.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endisset
@endsection
