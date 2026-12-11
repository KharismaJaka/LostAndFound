<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Lost & Found Kampus')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A] flex flex-col">
    <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/95 backdrop-blur-xs">
        <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-4 px-4 sm:px-6 lg:px-8">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-600 text-white">
                    <x-icon name="shield" class="h-5 w-5" />
                </span>
                <div class="leading-tight">
                    <span class="block text-sm font-bold tracking-tight text-slate-900 sm:text-base">Lost &amp; Found Kampus</span>
                    <span class="block text-[11px] font-medium text-slate-500">Universitas Lampung</span>
                </div>
            </a>

            <nav class="hidden items-center gap-6 text-sm font-medium text-slate-600 md:flex" aria-label="Navigasi publik">
                <a href="{{ route('home') }}" class="hover:text-blue-600 {{ request()->routeIs('home') ? 'text-blue-600 font-semibold' : '' }}">Beranda</a>
                <a href="{{ route('items.index', ['type' => 'lost']) }}" class="hover:text-blue-600 {{ request()->fullUrlIs(route('items.index', ['type' => 'lost'])) ? 'text-blue-600 font-semibold' : '' }}">Barang Hilang</a>
                <a href="{{ route('items.index', ['type' => 'found']) }}" class="hover:text-blue-600 {{ request()->fullUrlIs(route('items.index', ['type' => 'found'])) ? 'text-blue-600 font-semibold' : '' }}">Barang Temuan</a>
                <a href="{{ route('map.index') }}" class="hover:text-blue-600 {{ request()->routeIs('map.*') ? 'text-blue-600 font-semibold' : '' }}">Peta Sebaran</a>
                <a href="{{ route('home') }}#cara-kerja" class="hover:text-blue-600">Cara Kerja</a>
            </nav>

            <div class="flex items-center gap-2.5">
                @auth
                    <a
                        href="{{ auth()->user()->isActive() ? route('dashboard') : route('account.status') }}"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-3.5 py-2 text-sm font-semibold text-white transition hover:bg-blue-700"
                    >
                        <span>Dashboard</span>
                    </a>
                @else
                    <a
                        href="{{ route('login') }}"
                        class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-100"
                    >
                        Masuk
                    </a>
                    <a
                        href="{{ route('register') }}"
                        class="rounded-lg bg-blue-600 px-3.5 py-2 text-sm font-semibold text-white transition hover:bg-blue-700"
                    >
                        Daftar
                    </a>
                @endauth
            </div>
        </div>

        <nav class="flex items-center gap-4 overflow-x-auto border-t border-slate-100 px-4 py-2 text-xs font-medium text-slate-600 md:hidden">
            <a href="{{ route('home') }}" class="whitespace-nowrap hover:text-blue-600">Beranda</a>
            <a href="{{ route('items.index', ['type' => 'lost']) }}" class="whitespace-nowrap hover:text-blue-600">Barang Hilang</a>
            <a href="{{ route('items.index', ['type' => 'found']) }}" class="whitespace-nowrap hover:text-blue-600">Barang Temuan</a>
            <a href="{{ route('map.index') }}" class="whitespace-nowrap hover:text-blue-600">Peta Sebaran</a>
            <a href="{{ route('home') }}#cara-kerja" class="whitespace-nowrap hover:text-blue-600">Cara Kerja</a>
        </nav>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:px-6 md:grid-cols-3 lg:px-8">
            <div>
                <div class="flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-white">
                        <x-icon name="shield" class="h-4 w-4" />
                    </span>
                    <span class="text-sm font-bold text-slate-900">Lost &amp; Found Kampus</span>
                </div>
                <p class="mt-3 text-sm leading-relaxed text-slate-600">
                    Sistem informasi pengelolaan barang hilang dan barang temuan di lingkungan kampus melalui verifikasi, penyimpanan, dan serah terima oleh petugas Satpam.
                </p>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-900">Navigasi</h2>
                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                    <li><a href="{{ route('home') }}" class="hover:text-blue-600">Beranda</a></li>
                    <li><a href="{{ route('items.index', ['type' => 'lost']) }}" class="hover:text-blue-600">Katalog Barang Hilang</a></li>
                    <li><a href="{{ route('items.index', ['type' => 'found']) }}" class="hover:text-blue-600">Katalog Barang Temuan</a></li>
                    <li><a href="{{ route('map.index') }}" class="hover:text-blue-600">Peta Sebaran WebGIS</a></li>
                    <li><a href="{{ route('home') }}#cara-kerja" class="hover:text-blue-600">Alur &amp; Cara Kerja</a></li>
                </ul>
            </div>

            <div>
                <h2 class="text-xs font-semibold uppercase tracking-wider text-slate-900">Akses &amp; Bantuan</h2>
                <ul class="mt-3 space-y-2 text-sm text-slate-600">
                    <li><a href="{{ route('login') }}" class="hover:text-blue-600">Masuk ke Akun</a></li>
                    <li><a href="{{ route('register') }}" class="hover:text-blue-600">Pendaftaran Pengguna Baru</a></li>
                    <li><span class="text-slate-500">Verifikasi &amp; pengambilan barang dilakukan melalui Pos Satpam terdaftar.</span></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-slate-100 bg-slate-50 py-4 text-center text-xs text-slate-500">
            &copy; {{ date('Y') }} Lost &amp; Found Kampus — Proyek Pemrograman Web Lanjut
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
