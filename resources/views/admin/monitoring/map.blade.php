@extends('layouts.app')

@section('title', 'Peta & Heatmap GIS')
@section('page_title', 'WebGIS Persebaran &amp; Heatmap Admin')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Admin', 'url' => route('admin.dashboard')],
        ['label' => 'Peta & Heatmap GIS'],
    ]" />
@endsection

@section('content')
    <div data-map-explorer data-endpoint="{{ route('admin.map.geojson') }}">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-xl font-bold tracking-tight text-slate-900">Peta Monitoring &amp; Analisis Hotspot Kehilangan</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Admin dapat memantau seluruh titik laporan (termasuk pending, ditolak, maupun selesai) serta mengaktifkan layer Heatmap intensitas kehilangan.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-3 text-xs">
                <span class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-medium text-slate-700">
                    Terpetakan: <strong data-map-count class="text-slate-900">{{ $mappedItems }}</strong> / {{ $totalItems }} total laporan
                </span>
                <label class="inline-flex cursor-pointer items-center gap-2 rounded-lg border border-orange-200 bg-orange-50 px-3 py-1.5 font-semibold text-orange-800">
                    <input type="checkbox" data-heatmap-toggle checked class="rounded border-orange-300 text-orange-600">
                    <span>Aktifkan Heatmap Hotspot</span>
                </label>
            </div>
        </div>

        <form data-map-filters class="mb-6 rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-7">
                <div class="lg:col-span-2">
                    <label for="admin-map-q" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Kata Kunci</label>
                    <input id="admin-map-q" type="text" name="q" placeholder="Nama barang / detail lokasi..." class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div>
                    <label for="admin-map-type" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Jenis</label>
                    <select id="admin-map-type" name="type" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Semua Jenis</option>
                        <option value="lost">Barang Hilang</option>
                        <option value="found">Barang Temuan</option>
                    </select>
                </div>

                <div>
                    <label for="admin-map-ver" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Verifikasi</label>
                    <select id="admin-map-ver" name="verification_status" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Semua Verifikasi</option>
                        <option value="pending">Menunggu Verifikasi</option>
                        <option value="approved">Disetujui</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                </div>

                <div>
                    <label for="admin-map-category" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Kategori</label>
                    <select id="admin-map-category" name="category_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Semua</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="admin-map-location" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Area</label>
                    <select id="admin-map-location" name="location_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Semua</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}">{{ $location->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="admin-map-radius" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Radius</label>
                    <select id="admin-map-radius" name="radius" data-radius-select class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Semua Area</option>
                        <option value="25">25 meter</option>
                        <option value="50">50 meter</option>
                        <option value="100">100 meter</option>
                        <option value="250">250 meter</option>
                        <option value="500">500 meter</option>
                        <option value="1000">1000 meter</option>
                    </select>
                </div>
            </div>

            <div class="mt-3 grid gap-3 border-t border-slate-100 pt-3 sm:grid-cols-2 lg:grid-cols-12 lg:items-end">
                <div class="lg:col-span-2">
                    <label for="admin-map-date-from" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Dari Tanggal</label>
                    <input id="admin-map-date-from" type="date" name="date_from" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div class="lg:col-span-2">
                    <label for="admin-map-date-to" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Sampai Tanggal</label>
                    <input id="admin-map-date-to" type="date" name="date_to" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>

                <input type="hidden" name="lat" data-radius-lat value="">
                <input type="hidden" name="lng" data-radius-lng value="">

                <div class="flex flex-wrap items-center gap-2 lg:col-span-5">
                    <button type="button" data-pick-radius-center class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        Pilih Pusat Radius
                    </button>
                    <button type="button" data-gps-radius-center class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-100">
                        Lokasi Saya
                    </button>
                    <button type="button" data-clear-radius class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600 hover:bg-slate-100">
                        Reset Radius
                    </button>
                </div>

                <div class="flex justify-end gap-2 lg:col-span-3">
                    <button type="reset" class="rounded-lg border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">Reset</button>
                    <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">Terapkan</button>
                </div>
            </div>

            <p data-radius-status class="mt-2 text-xs text-slate-500">Belum ada titik pusat radius dipilih.</p>
        </form>

        <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 text-xs">
            <div class="flex flex-wrap items-center gap-4">
                <span class="font-semibold text-slate-700">Legenda:</span>
                <span class="inline-flex items-center gap-1.5 text-slate-700"><span class="h-3 w-3 rounded-full bg-red-600"></span> Hilang</span>
                <span class="inline-flex items-center gap-1.5 text-slate-700"><span class="h-3 w-3 rounded-full bg-emerald-600"></span> Temuan</span>
                <span class="inline-flex items-center gap-1.5 text-slate-700"><span class="h-3 w-3 rounded-full bg-orange-500"></span> Heatmap Kepadatan</span>
            </div>
            <span data-map-loading class="hidden font-semibold text-blue-600">Memuat data spasial...</span>
        </div>

        <div data-map-error class="mb-4 hidden rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            Gagal memuat data spasial monitoring.
        </div>

        <div data-tile-warning class="mb-4 hidden rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
            Sebagian citra peta dasar gagal dimuat. Marker dan heatmap tetap dapat dilihat.
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            <div class="min-w-0 lg:col-span-8">
                <div data-map-canvas class="relative z-0 isolate h-[440px] w-full overflow-hidden rounded-xl border border-slate-200 bg-slate-100 shadow-xs sm:h-[520px]"></div>
                <div data-map-empty class="mt-4 hidden rounded-xl border border-dashed border-slate-300 bg-white p-6 text-center text-sm text-slate-600">
                    Tidak ada laporan berkoordinat untuk filter ini.
                </div>
            </div>

            <aside class="min-w-0 space-y-4 lg:col-span-4">
                <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
                    <h3 class="text-sm font-semibold text-slate-900">Ranking Area Kehilangan Terbanyak</h3>
                    <div class="mt-3 space-y-2.5">
                        @forelse ($topLostLocations as $loc)
                            <div class="flex items-center justify-between rounded-lg border border-slate-100 bg-slate-50 px-3 py-2 text-xs">
                                <span class="font-medium text-slate-800">{{ $loc['name'] }}</span>
                                <span class="rounded-full bg-red-100 px-2 py-0.5 font-bold text-red-700">{{ $loc['lost_items_count'] }} hilang</span>
                            </div>
                        @empty
                            <p class="text-xs text-slate-500">Belum ada data lokasi kehilangan.</p>
                        @endforelse
                    </div>
                </section>

                <section class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
                    <h3 class="text-sm font-semibold text-slate-900">Daftar Laporan pada Peta</h3>
                    <div data-map-results-list class="mt-3 space-y-2.5"></div>
                </section>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/gis.js'])
@endpush
