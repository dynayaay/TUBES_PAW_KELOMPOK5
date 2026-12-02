@extends('layouts.app')
@section('title', 'Laporan Stok')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Laporan Stok</h1>
    <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}" class="rounded border border-stone-300 bg-white px-4 py-2 text-sm hover:bg-stone-100">Export CSV</a>
</div>

<form method="GET" class="mb-4 flex items-center gap-3">
    <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="menipis" value="1" @checked(request()->boolean('menipis'))> Stok menipis saja</label>
    <button class="rounded bg-stone-900 px-4 py-2 text-sm text-white">Terapkan</button>
</form>

<div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
    <table class="min-w-full text-sm">
        <thead class="bg-stone-100 text-left"><tr><th class="px-3 py-2">Bahan</th><th class="px-3 py-2">Stok</th><th class="px-3 py-2">Minimum</th><th class="px-3 py-2">Status</th></tr></thead>
        <tbody>
        @forelse ($bahans as $b)
            @php $menipis = (float) $b->stok <= (float) $b->stok_minimum; @endphp
            <tr class="border-t">
                <td class="px-3 py-2">{{ $b->nama }}</td>
                <td class="px-3 py-2">{{ rtrim(rtrim(number_format($b->stok, 2, ',', '.'), '0'), ',') }} {{ $b->satuan }}</td>
                <td class="px-3 py-2">{{ rtrim(rtrim(number_format($b->stok_minimum, 2, ',', '.'), '0'), ',') }} {{ $b->satuan }}</td>
                <td class="px-3 py-2"><span class="rounded px-2 py-0.5 text-xs font-medium {{ $menipis ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">{{ $menipis ? 'Menipis' : 'Aman' }}</span></td>
            </tr>
        @empty
            <tr><td colspan="4" class="px-3 py-6 text-center text-stone-500">Tidak ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
