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

        // [label, nama route, pola route aktif, ikon]
        $grup = [
            'Harian' => [
                ['Dashboard', 'dashboard', 'dashboard', 'dashboard'],
                ['Transaksi', 'penjualan.index', 'penjualan.*', 'receipt'],
                ['Stok', 'bahan-baku.index', 'bahan-baku.*', 'stok'],
            ],
        ];
        if ($owner) {
            $grup['Kelola'] = [
                ['Menu & Resep', 'menu.index', 'menu.*', 'menu'],
                ['Belanja Bahan', 'pembelian.index', 'pembelian.*', 'belanja'],
                ['Biaya Tetap', 'biaya-tetap.index', 'biaya-tetap.*', 'wallet'],
            ];
            $grup['Laporan'] = [
                ['Lap. Penjualan', 'laporan.penjualan', 'laporan.penjualan', 'chart'],
                ['Lap. Stok', 'laporan.stok', 'laporan.stok', 'clipboard'],
                ['HPP & BEP', 'laporan.hpp', 'laporan.hpp', 'calculator'],
            ];
            $grup['Admin'] = [
                ['Pengguna', 'pengguna.index', 'pengguna.*', 'users'],
            ];
        }

        $aktif = collect($grup)->flatten(1)->first(fn ($n) => request()->routeIs($n[2]));
        $aksi = ['create' => 'Baru', 'edit' => 'Edit', 'show' => 'Detail'][\Illuminate\Support\Str::afterLast((string) request()->route()?->getName(), '.')] ?? null;
    @endphp
    @endauth

    <div class="{{ auth()->check() ? 'shell' : '' }}" @auth data-shell @endauth>
        @auth
        <aside class="side">
            <div class="side-top">
                <a href="{{ route('dashboard') }}" class="brand">
                    <span class="brand-mark" aria-hidden="true">W</span><span class="brand-teks">WanMoein</span><small>coffee</small>
                </a>
                <button type="button" class="collapse-btn" data-collapse aria-label="Ciutkan atau lebarkan menu">
                    @include('partials.icon', ['name' => 'chevron'])
                </button>
            </div>

            <button type="button" class="cari-btn" data-palette-open aria-label="Cari halaman">
                @include('partials.icon', ['name' => 'search'])
                <span class="nav-label">Cari halaman</span><kbd>Ctrl K</kbd>
            </button>

            <nav class="side-nav" aria-label="Navigasi utama">
                @foreach ($grup as $judul => $items)
                    <div class="nav-group">
                        <p class="nav-title">{{ $judul }}</p>
                        @foreach ($items as [$label, $rute, $pola, $ikon])
                            <a href="{{ route($rute) }}" data-tip="{{ $label }}"
                               class="nav-pill {{ request()->routeIs($pola) ? 'aktif' : '' }}"
                               @if (request()->routeIs($pola)) aria-current="page" @endif>
                                @include('partials.icon', ['name' => $ikon])
                                <span class="nav-label">{{ $label }}</span>
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </nav>

            <div class="side-user">
                <span class="chip">{{ auth()->user()->name }} &middot; {{ $owner ? 'Pemilik' : 'Staf' }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="pill-btn" data-tip="Keluar">
                        @include('partials.icon', ['name' => 'logout'])
                        <span class="nav-label">Keluar</span>
                    </button>
                </form>
            </div>
        </aside>
        @endauth

        <div class="shell-main">
            @auth
            <nav class="crumbs mx-auto max-w-6xl px-4" aria-label="Posisi halaman">
                <a href="{{ route('dashboard') }}">Beranda</a>
                @if ($aktif && $aktif[1] !== 'dashboard')
                    <span aria-hidden="true">/</span>
                    @if ($aksi)
                        <a href="{{ route($aktif[1]) }}">{{ $aktif[0] }}</a>
                        <span aria-hidden="true">/</span>
                        <strong>{{ $aksi }}</strong>
                    @else
                        <strong>{{ $aktif[0] }}</strong>
                    @endif
                @endif
            </nav>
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
        </div>
    </div>

    @auth
    {{-- Cari halaman cepat (Ctrl+K) --}}
    <dialog class="palette" data-palette aria-label="Cari halaman">
        <div class="palette-box">
            <div class="palette-input">
                @include('partials.icon', ['name' => 'search'])
                <input type="text" placeholder="Ketik nama halaman..." data-palette-input autocomplete="off" aria-label="Cari halaman">
            </div>
            <ul class="palette-list" data-palette-list role="listbox"></ul>
            <p class="palette-hint">Panah untuk memilih &middot; Enter untuk membuka &middot; Esc untuk menutup</p>
        </div>
    </dialog>

    {{-- Konfirmasi hapus/batal (menggantikan confirm() bawaan browser) --}}
    <dialog class="konfirmasi" data-konfirmasi aria-label="Konfirmasi">
        <div class="konfirmasi-box">
            <h3>Yakin?</h3>
            <p data-konfirmasi-pesan></p>
            <div class="konfirmasi-aksi">
                <button type="button" class="border border-stone-300 px-5 py-2" data-konfirmasi-batal>Tidak jadi</button>
                <button type="button" class="bg-red-700 px-5 py-2" data-konfirmasi-ya>Ya, lanjutkan</button>
            </div>
        </div>
    </dialog>
    @endauth
</body>
</html>
