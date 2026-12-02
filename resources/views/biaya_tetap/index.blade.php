@extends('layouts.app')
@section('title', 'Biaya Tetap')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Biaya Tetap Bulanan</h1>
    <a href="{{ route('biaya-tetap.create') }}" class="rounded bg-stone-900 px-4 py-2 text-sm text-white hover:bg-stone-700">+ Biaya tetap</a>
</div>
<p class="mb-4 text-sm text-stone-600">Total biaya tetap dipakai untuk menghitung BEP. Isi hanya biaya kedai (bukan kebutuhan rumah tangga).</p>

<div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
    <table class="min-w-full text-sm">
        <thead class="bg-stone-100 text-left"><tr><th class="px-3 py-2">Nama</th><th class="px-3 py-2">Nominal / bulan</th><th class="px-3 py-2"></th></tr></thead>
        <tbody>
        @forelse ($biayas as $b)
            <tr class="border-t">
                <td class="px-3 py-2">{{ $b->nama }}</td>
                <td class="px-3 py-2">Rp {{ number_format($b->nominal_bulanan, 0, ',', '.') }}</td>
                <td class="px-3 py-2">
                    <div class="flex gap-3">
                        <a href="{{ route('biaya-tetap.edit', $b) }}" class="text-blue-700">Edit</a>
                        <form method="POST" action="{{ route('biaya-tetap.destroy', $b) }}" onsubmit="return confirm('Hapus biaya ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-700">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="3" class="px-3 py-6 text-center text-stone-500">Belum ada biaya tetap.</td></tr>
        @endforelse
        </tbody>
        @if ($biayas->isNotEmpty())
        <tfoot class="border-t bg-stone-50 font-semibold">
            <tr><td class="px-3 py-2">Total</td><td class="px-3 py-2" colspan="2">Rp {{ number_format($biayas->sum('nominal_bulanan'), 0, ',', '.') }}</td></tr>
        </tfoot>
        @endif
    </table>
</div>
@endsection
