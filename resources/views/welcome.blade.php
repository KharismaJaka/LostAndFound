@extends('layouts.public')

@section('title', 'Lost & Found Kampus — Universitas Lampung')

@section('content')
    {{-- Hero Section --}}
    <section class="border-b border-slate-200 bg-white">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
            <div class="grid items-center gap-10 lg:grid-cols-12">
                <div class="lg:col-span-7">
                    <span class="inline-flex items-center gap-2 rounded-full border border-blue-200 bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                        <x-icon name="shield" class="h-4 w-4" />
                        Sistem Terverifikasi Pos Satpam Kampus
                    </span>

                    <h1 class="mt-4 text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl lg:text-5xl">
                        Barang Hilang? Temukan Kembali di Kampus.
                    </h1>

                    <p class="mt-4 max-w-2xl text-base leading-relaxed text-slate-600">
                        Lost &amp; Found Kampus menghubungkan civitas akademika Universitas Lampung untuk melaporkan barang hilang atau temuan dengan proses verifikasi, penyimpanan, klaim kepemilikan, dan serah terima resmi melalui Satpam.
                    </p>

                    <div class="mt-7 flex flex-wrap gap-3">
                        <a
                            href="{{ route('user.reports.create', ['type' => 'lost']) }}"
                            class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-xs transition hover:bg-blue-700"
                        >
                            <x-icon name="plus-circle" class="h-5 w-5" />
                            <span>Lapor Kehilangan</span>
                        </a>
                        <a
                            href="{{ route('user.reports.create', ['type' => 'found']) }}"
                            class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-5 py-3 text-sm font-semibold text-slate-800 transition hover:border-blue-600 hover:text-blue-600"
                        >
                            <x-icon name="archive" class="h-5 w-5" />
                            <span>Lapor Penemuan</span>
                        </a>
                        <a
                            href="{{ route('map.index') }}"
                            class="inline-flex items-center gap-2 rounded-lg border border-blue-200 bg-blue-50 px-5 py-3 text-sm font-semibold text-blue-700 transition hover:bg-blue-100"
                        >
                            <x-icon name="map-pin" class="h-5 w-5" />
                            <span>Peta Sebaran WebGIS</span>
                        </a>
                    </div>

                    {{-- Working Search Form --}}
                    <form action="{{ route('items.index') }}" method="GET" class="mt-8 rounded-xl border border-slate-200 bg-slate-50 p-3">
                        <div class="flex flex-col gap-2.5 sm:flex-row">
                            <div class="relative flex-1">
                                <label for="hero-search" class="sr-only">Cari barang</label>
                                <x-icon name="search" class="pointer-events-none absolute left-3.5 top-3 h-5 w-5 text-slate-400" />
                                <input
                                    id="hero-search"
                                    type="text"
                                    name="q"
                                    placeholder="Cari nama barang, merek, atau ciri-ciri..."
                                    class="w-full rounded-lg border border-slate-300 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-900 placeholder:text-slate-400"
                                >
                            </div>
                            <select
                                name="type"
                                aria-label="Jenis laporan"
                                class="rounded-lg border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-700"
                            >
                                <option value="">Semua Jenis</option>
                                <option value="found">Barang Temuan</option>
                                <option value="lost">Barang Hilang</option>
                            </select>
                            <button
                                type="submit"
                                class="rounded-lg bg-slate-900 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800"
                            >
                                Cari Barang
                            </button>
                        </div>
                    </form>
                </div>

                {{-- Actual Database Statistics --}}
                <div class="grid gap-4 sm:grid-cols-3 lg:col-span-5 lg:grid-cols-1">
                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Laporan Barang Hilang</p>
                                <p class="mt-1.5 text-3xl font-bold text-slate-900">{{ $stats['lost'] }}</p>
                            </div>
                            <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-amber-100 text-amber-700">
                                <x-icon name="search" class="h-6 w-6" />
                            </span>
                        </div>
                        <p class="mt-2 text-xs text-slate-500">Laporan kehilangan terverifikasi dari warga kampus.</p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Barang Temuan Tersimpan</p>
                                <p class="mt-1.5 text-3xl font-bold text-slate-900">{{ $stats['found'] }}</p>
                            </div>
                            <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-blue-100 text-blue-700">
                                <x-icon name="archive" class="h-6 w-6" />
                            </span>
                        </div>
                        <p class="mt-2 text-xs text-slate-500">Barang temuan yang telah diterima di Pos Satpam.</p>
                    </div>

                    <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Barang Temuan Dikembalikan</p>
                                <p class="mt-1.5 text-3xl font-bold text-emerald-700">{{ $stats['returned_found_items'] }}</p>
                            </div>
                            <span class="flex h-11 w-11 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700">
                                <x-icon name="check-circle" class="h-6 w-6" />
                            </span>
                        </div>
                        <p class="mt-2 text-xs text-slate-500">Selesai diserahterimakan &bull; {{ $stats['resolved_lost_items'] }} laporan hilang diselesaikan.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Recent Verified Items --}}
    <section class="mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">Barang Terbaru Terverifikasi</h2>
                <p class="mt-1 text-sm text-slate-600">Daftar laporan kehilangan dan barang temuan yang telah diperiksa petugas.</p>
            </div>
            <a href="{{ route('items.index') }}" class="text-sm font-semibold text-blue-600 hover:text-blue-700">
                Lihat seluruh katalog &rarr;
            </a>
        </div>

        @if ($recentItems->isEmpty())
            <div class="mt-6">
                <x-empty-state
                    title="Belum Ada Barang Terverifikasi"
                    description="Laporan barang hilang dan barang temuan yang telah diverifikasi Satpam akan muncul di sini."
                />
            </div>
        @else
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($recentItems as $item)
                    <x-item-card :item="$item" />
                @endforeach
            </div>
        @endif
    </section>

    {{-- How It Works --}}
    <section id="cara-kerja" class="border-t border-slate-200 bg-white py-14">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">Cara Kerja Lost &amp; Found Kampus</h2>
                <p class="mt-2 text-sm text-slate-600">Empat langkah terstruktur untuk menjaga keamanan barang dan mencegah klaim palsu.</p>
            </div>

            <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="rounded-xl border border-slate-200 bg-slate-50 p-6">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">01</span>
                    <h3 class="mt-4 text-base font-semibold text-slate-900">Buat Laporan</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Warga kampus melaporkan kehilangan atau penemuan barang lengkap dengan kategori, lokasi, dan foto.</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-6">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">02</span>
                    <h3 class="mt-4 text-base font-semibold text-slate-900">Verifikasi &amp; Penyimpanan</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Satpam memverifikasi laporan, menerima barang temuan secara fisik, dan memberi kode inventaris.</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-6">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">03</span>
                    <h3 class="mt-4 text-base font-semibold text-slate-900">Pengajuan Klaim</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Pemilik mengajukan klaim disertai deskripsi ciri khusus dan bukti kepemilikan privat untuk diperiksa Satpam.</p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-6">
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-600 text-xs font-bold text-white">04</span>
                    <h3 class="mt-4 text-base font-semibold text-slate-900">Serah Terima Resmi</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">Pemilik mengambil barang di Pos Satpam, petugas mencatat serah terima, dan pemilik mengonfirmasi penerimaan.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
