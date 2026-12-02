@extends('layouts.app')
@section('title', 'Belanja Bahan')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Belanja Bahan Baku</h1>
    <a href="{{ route('pembelian.create') }}" class="rounded bg-stone-900 px-4 py-2 text-sm text-white hover:bg-stone-700">+ Catat belanja</a>
</div>

<form method="GET" class="mb-4 flex flex-wrap items-end gap-3">
    <div>
        <label for="bahan_baku_id" class="block text-sm">Bahan</label>
        <select id="bahan_baku_id" name="bahan_baku_id" class="rounded border border-stone-300 px-3 py-2">
            <option value="">Semua</option>
            @foreach ($bahans as $b)
                <option value="{{ $b->id }}" @selected((string) request('bahan_baku_id') === (string) $b->id)>{{ $b->nama }}</option>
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
    <button class="rounded bg-stone-900 px-4 py-2 text-sm text-white">Terapkan</button>
</form>

<div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
    <table class="min-w-full text-sm">
        <thead class="bg-stone-100 text-left"><tr><th class="px-3 py-2">Tanggal</th><th class="px-3 py-2">Bahan</th><th class="px-3 py-2">Jumlah</th><th class="px-3 py-2">Harga / satuan</th><th class="px-3 py-2">Total</th></tr></thead>
        <tbody>
        @forelse ($pembelians as $p)
            <tr class="border-t">
                <td class="px-3 py-2">{{ $p->tanggal->format('d/m/Y') }}</td>
                <td class="px-3 py-2">{{ $p->bahanBaku->nama }}</td>
                <td class="px-3 py-2">{{ rtrim(rtrim(number_format($p->qty, 2, ',', '.'), '0'), ',') }} {{ $p->bahanBaku->satuan }}</td>
                <td class="px-3 py-2">Rp {{ number_format($p->harga_satuan, 0, ',', '.') }}</td>
                <td class="px-3 py-2">Rp {{ number_format($p->qty * $p->harga_satuan, 0, ',', '.') }}</td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-3 py-6 text-center text-stone-500">Belum ada catatan belanja.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $pembelians->links() }}</div>

<section class="mt-8">
    <h2 class="mb-2 text-lg font-semibold">Riwayat perubahan harga bahan</h2>
    <div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
        <table class="min-w-full text-sm">
            <thead class="bg-stone-100 text-left"><tr><th class="px-3 py-2">Waktu</th><th class="px-3 py-2">Bahan</th><th class="px-3 py-2">Harga lama</th><th class="px-3 py-2">Harga baru</th></tr></thead>
            <tbody>
            @forelse ($logs as $l)
                <tr class="border-t">
                    <td class="px-3 py-2">{{ $l->created_at->format('d/m/Y H:i') }}</td>
                    <td class="px-3 py-2">{{ $l->bahanBaku->nama }}</td>
                    <td class="px-3 py-2">Rp {{ number_format($l->harga_lama, 0, ',', '.') }}</td>
                    <td class="px-3 py-2 {{ $l->harga_baru > $l->harga_lama ? 'text-red-700' : 'text-green-700' }}">Rp {{ number_format($l->harga_baru, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-3 py-4 text-stone-500">Belum ada perubahan harga.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection
