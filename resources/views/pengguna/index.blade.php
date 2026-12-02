@extends('layouts.app')
@section('title', 'Pengguna')

@section('content')
<div class="mb-4 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-semibold">Pengguna</h1>
    <a href="{{ route('pengguna.create') }}" class="rounded bg-stone-900 px-4 py-2 text-sm text-white hover:bg-stone-700">+ Pengguna</a>
</div>

<form method="GET" class="mb-4 flex items-end gap-3">
    <div>
        <label for="q" class="block text-sm">Cari nama / email</label>
        <input id="q" name="q" value="{{ request('q') }}" class="rounded border border-stone-300 px-3 py-2">
    </div>
    <button class="rounded bg-stone-900 px-4 py-2 text-sm text-white">Cari</button>
</form>

<div class="overflow-x-auto rounded-lg border border-stone-200 bg-white">
    <table class="min-w-full text-sm">
        <thead class="bg-stone-100 text-left"><tr><th class="px-3 py-2">Nama</th><th class="px-3 py-2">Email</th><th class="px-3 py-2">Peran</th><th class="px-3 py-2"></th></tr></thead>
        <tbody>
        @foreach ($users as $u)
            <tr class="border-t">
                <td class="px-3 py-2">{{ $u->name }}</td>
                <td class="px-3 py-2">{{ $u->email }}</td>
                <td class="px-3 py-2">{{ $u->isOwner() ? 'Pemilik' : 'Staf' }}</td>
                <td class="px-3 py-2">
                    <div class="flex gap-3">
                        <a href="{{ route('pengguna.edit', $u) }}" class="text-blue-700">Edit</a>
                        @if ($u->id !== auth()->id())
                        <form method="POST" action="{{ route('pengguna.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-700">Hapus</button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
