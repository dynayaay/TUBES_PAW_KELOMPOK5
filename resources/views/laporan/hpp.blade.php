@extends('layouts.app')
@section('title', 'Laporan HPP & BEP')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Laporan HPP &amp; BEP</h1>
    <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="rounded border border-stone-300 bg-white px-4 py-2 text-sm hover:bg-stone-100">Export CSV</a>
</div>

<p class="mb-1 text-sm text-stone-700">Total biaya tetap per bulan: <strong>Rp {{ number_format($biayaTetap, 0, ',', '.') }}</strong></p>
<p class="mb-4 text-xs text-stone-500">HPP dihitung dari harga bahan TERBARU. BEP per menu mengasumsikan seluruh biaya tetap ditanggung menu tersebut: BEP = biaya tetap / (harga jual - HPP).</p>

<div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
    <table class="min-w-full text-sm">
        <thead class="bg-stone-100 text-left">
            <tr><th class="px-3 py-2">Menu</th><th class="px-3 py-2">Harga jual</th><th class="px-3 py-2">HPP</th><th class="px-3 py-2">Margin</th><th class="px-3 py-2">BEP (unit/bulan)</th><th class="px-3 py-2">BEP (rupiah/bulan)</th></tr>
        </thead>
        <tbody>
        @forelse ($ringkasan as $r)
            <tr class="border-t">
                <td class="px-3 py-2 font-medium">{{ $r['menu'] }}</td>
                <td class="px-3 py-2">Rp {{ number_format($r['harga_jual'], 0, ',', '.') }}</td>
                <td class="px-3 py-2">Rp {{ number_format($r['hpp'], 0, ',', '.') }}</td>
                <td class="px-3 py-2 {{ $r['margin'] <= 0 ? 'text-red-700' : '' }}">Rp {{ number_format($r['margin'], 0, ',', '.') }}</td>
                <td class="px-3 py-2">{{ $r['bep_unit'] !== null ? number_format($r['bep_unit'], 0, ',', '.') : 'Tidak tercapai (margin minus)' }}</td>
                <td class="px-3 py-2">{{ $r['bep_rupiah'] !== null ? 'Rp '.number_format($r['bep_rupiah'], 0, ',', '.') : '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-3 py-6 text-center text-stone-500">Belum ada menu aktif.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
