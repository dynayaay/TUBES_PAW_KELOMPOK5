@extends('layouts.app')
@section('title', 'Menu & Resep')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Menu &amp; Resep</h1>
    <a href="{{ route('menu.create') }}" class="rounded bg-stone-900 px-4 py-2 text-sm text-white hover:bg-stone-700">+ Menu</a>
</div>

<form method="GET" class="mb-4 flex items-end gap-3">
    <div>
        <label for="q" class="block text-sm">Cari menu</label>
        <input id="q" name="q" value="{{ request('q') }}" class="rounded border border-stone-300 px-3 py-2">
    </div>
    <button class="rounded bg-stone-900 px-4 py-2 text-sm text-white">Cari</button>
</form>

<div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
    <table class="min-w-full text-sm">
        <thead class="bg-stone-100 text-left">
            <tr><th class="px-3 py-2">Menu</th><th class="px-3 py-2">Harga jual</th><th class="px-3 py-2">HPP</th><th class="px-3 py-2">Margin</th><th class="px-3 py-2">Status</th><th class="px-3 py-2"></th></tr>
        </thead>
        <tbody>
        @forelse ($menus as $m)
            @php $h = $hpp->hppMenu($m); $margin = (float) $m->harga_jual - $h; @endphp
            <tr class="border-t">
                <td class="px-3 py-2 font-medium">{{ $m->nama }}
                    <div class="text-xs font-normal text-stone-500">{{ $m->bahans->pluck('nama')->join(', ') }}</div></td>
                <td class="px-3 py-2">Rp {{ number_format($m->harga_jual, 0, ',', '.') }}</td>
                <td class="px-3 py-2">Rp {{ number_format($h, 0, ',', '.') }}</td>
                <td class="px-3 py-2 {{ $margin <= 0 ? 'text-red-700' : '' }}">Rp {{ number_format($margin, 0, ',', '.') }}</td>
                <td class="px-3 py-2">{{ $m->aktif ? 'Aktif' : 'Nonaktif' }}</td>
                <td class="px-3 py-2">
                    <div class="flex gap-3">
                        <a href="{{ route('menu.edit', $m) }}" class="text-blue-700">Edit</a>
                        <form method="POST" action="{{ route('menu.destroy', $m) }}" onsubmit="return confirm('Hapus menu ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-700">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="px-3 py-6 text-center text-stone-500">Belum ada menu.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $menus->links() }}</div>
@endsection
