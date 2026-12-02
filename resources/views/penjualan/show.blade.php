@extends('layouts.app')
@section('title', 'Transaksi '.$penjualan->kode)

@section('content')
@php $owner = auth()->user()->isOwner(); @endphp
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">{{ $penjualan->kode }} @include('partials.status', ['status' => $penjualan->status])</h1>
    <a href="{{ route('penjualan.index') }}" class="text-sm text-blue-700">Kembali ke daftar</a>
</div>

<p class="mb-4 text-sm text-stone-600">Tanggal {{ $penjualan->tanggal->format('d/m/Y') }} &middot; Kasir {{ $penjualan->kasir->name }}</p>

<div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
    <table class="min-w-full text-sm">
        <thead class="bg-stone-100 text-left">
            <tr>
                <th class="px-3 py-2">Menu</th><th class="px-3 py-2">Jumlah</th><th class="px-3 py-2">Harga</th><th class="px-3 py-2">Subtotal</th>
                @if ($owner)<th class="px-3 py-2">HPP/unit</th><th class="px-3 py-2">Laba kotor</th>@endif
            </tr>
        </thead>
        <tbody>
        @foreach ($penjualan->items as $i)
            <tr class="border-t">
                <td class="px-3 py-2">{{ $i->menu->nama }}</td>
                <td class="px-3 py-2">{{ $i->qty }}</td>
                <td class="px-3 py-2">Rp {{ number_format($i->harga_satuan, 0, ',', '.') }}</td>
                <td class="px-3 py-2">Rp {{ number_format($i->qty * $i->harga_satuan, 0, ',', '.') }}</td>
                @if ($owner)
                    <td class="px-3 py-2">Rp {{ number_format($i->hpp_satuan, 0, ',', '.') }}</td>
                    <td class="px-3 py-2">Rp {{ number_format($i->qty * ($i->harga_satuan - $i->hpp_satuan), 0, ',', '.') }}</td>
                @endif
            </tr>
        @endforeach
        </tbody>
        <tfoot class="border-t bg-stone-50 font-semibold">
            <tr><td class="px-3 py-2" colspan="3">Total</td><td class="px-3 py-2" colspan="{{ $owner ? 3 : 1 }}">Rp {{ number_format($penjualan->total, 0, ',', '.') }}</td></tr>
        </tfoot>
    </table>
</div>

<div class="mt-4 flex flex-wrap gap-3">
    @if ($penjualan->status === 'diproses')
        <form method="POST" action="{{ route('penjualan.status', $penjualan) }}">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="selesai">
            <button class="rounded bg-green-700 px-4 py-2 text-white hover:bg-green-600">Selesaikan (kurangi stok)</button>
        </form>
    @endif
    @if ($penjualan->status === 'diproses' || ($penjualan->status === 'selesai' && $owner))
        <form method="POST" action="{{ route('penjualan.status', $penjualan) }}" onsubmit="return confirm('Batalkan transaksi ini?')">
            @csrf @method('PATCH')
            <input type="hidden" name="status" value="batal">
            <button class="rounded bg-red-700 px-4 py-2 text-white hover:bg-red-600">Batalkan{{ $penjualan->status === 'selesai' ? ' (kembalikan stok)' : '' }}</button>
        </form>
    @endif
</div>
@endsection
