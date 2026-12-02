@php
    $warna = [
        'diproses' => 'bg-amber-100 text-amber-800',
        'selesai' => 'bg-green-100 text-green-800',
        'batal' => 'bg-red-100 text-red-800',
    ][$status] ?? 'bg-stone-100 text-stone-700';
@endphp
<span class="rounded px-2 py-0.5 text-xs font-medium {{ $warna }}">{{ ucfirst($status) }}</span>
