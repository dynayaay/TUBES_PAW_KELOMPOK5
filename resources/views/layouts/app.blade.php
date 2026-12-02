<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'WanMoein Coffee')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    @auth
    @php
        $owner = auth()->user()->isOwner();
        $menuNav = [
            ['Dashboard', 'dashboard', 'dashboard'],
            ['Transaksi', 'penjualan.index', 'penjualan.*'],
            ['Stok', 'bahan-baku.index', 'bahan-baku.*'],
        ];
        if ($owner) {
            $menuNav = array_merge($menuNav, [
                ['Menu & Resep', 'menu.index', 'menu.*'],
                ['Belanja Bahan', 'pembelian.index', 'pembelian.*'],
                ['Biaya Tetap', 'biaya-tetap.index', 'biaya-tetap.*'],
                ['Lap. Penjualan', 'laporan.penjualan', 'laporan.penjualan'],
                ['Lap. Stok', 'laporan.stok', 'laporan.stok'],
                ['HPP & BEP', 'laporan.hpp', 'laporan.hpp'],
                ['Pengguna', 'pengguna.index', 'pengguna.*'],
            ]);
        }
    @endphp
    <header>
        <div class="mx-auto max-w-6xl px-4 pt-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('dashboard') }}" class="brand">WanMoein <small>coffee</small></a>
                <div class="flex items-center gap-2">
                    <span class="chip">{{ auth()->user()->name }} &middot; {{ $owner ? 'Pemilik' : 'Staf' }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="pill-btn">Keluar</button>
                    </form>
                </div>
            </div>
            <nav class="mt-4 flex flex-wrap gap-2">
                @foreach ($menuNav as [$label, $rute, $pola])
                    <a href="{{ route($rute) }}" class="nav-pill {{ request()->routeIs($pola) ? 'aktif' : '' }}">{{ $label }}</a>
                @endforeach
            </nav>
        </div>
    </header>
    @endauth

    <main class="mx-auto max-w-6xl px-4 py-6">
        @if (session('status'))
            <div class="mb-4 rounded-lg border border-green-300 bg-green-50 px-4 py-2 text-green-800">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-lg border border-red-300 bg-red-50 px-4 py-2 text-red-800">{{ session('error') }}</div>
        @endif
        @foreach (['status', 'items'] as $kunci)
            @error($kunci)
                <div class="mb-4 rounded-lg border border-red-300 bg-red-50 px-4 py-2 text-red-800">{{ $message }}</div>
            @enderror
        @endforeach

        @yield('content')
    </main>
</body>
</html>