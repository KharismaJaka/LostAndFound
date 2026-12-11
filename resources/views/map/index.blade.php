@php
    $layout = auth()->check() && auth()->user()->isActive() ? 'layouts.app' : 'layouts.public';
@endphp

@extends($layout)

@section('title', 'Peta Sebaran WebGIS')
@section('page_title', 'Peta Sebaran Barang Hilang &amp; Temuan')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Peta Sebaran WebGIS'],
    ]" />
@endsection

@section('content')
    <div
        data-map-explorer
        data-endpoint="{{ url('/api/map/items') }}"
        class="{{ $layout === 'layouts.public' ? 'mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8' : '' }}"
    >
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">Peta Persebaran WebGIS Kampus Unila</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Visualisasi spasial laporan barang hilang dan temuan terverifikasi lengkap dengan pencarian radius Haversine, clustering, dan citra satelit.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2 text-xs text-slate-600">
                <span class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 font-medium">
                    Terpetakan: <strong data-map-count class="text-slate-900">{{ $mappedPublicCount }}</strong> / {{ $totalPublicCount }} laporan publik
                </span>
                <a href="{{ route('items.index') }}" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 font-semibold text-slate-700 hover:bg-slate-50">
                    Lihat Tampilan Katalog
                </a>
            </div>
        </div>

        {{-- Filter & Radius Form --}}
        <form data-map-filters class="mb-6 rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-7">
                <div class="lg:col-span-2">
                    <label for="map-q" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Kata Kunci</label>
                    <input
                        id="map-q"
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Nama barang atau detail lokasi..."
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
                    >
                </div>

                <div>
                    <label for="map-type" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Jenis</label>
                    <select id="map-type" name="type" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Semua Jenis</option>
                        <option value="lost" {{ request('type') === 'lost' ? 'selected' : '' }}>Barang Hilang</option>
                        <option value="found" {{ request('type') === 'found' ? 'selected' : '' }}>Barang Temuan</option>
                    </select>
                </div>

                <div>
                    <label for="map-category" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Kategori</label>
                    <select id="map-category" name="category_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (int) request('category_id') === $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="map-location" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Lokasi Kampus</label>
                    <select id="map-location" name="location_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Semua Lokasi</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}" {{ (int) request('location_id') === $location->id ? 'selected' : '' }}>
                                {{ $location->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="map-status" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Status</label>
                    <select id="map-status" name="status" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Semua Status</option>
                        @foreach ($publicStatuses as $val => $label)
                            <option value="{{ $val }}" {{ request('status') === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="map-radius" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Radius</label>
                    <select id="map-radius" name="radius" data-radius-select class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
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
                    <label for="map-date-from" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Dari Tanggal</label>
                    <input id="map-date-from" type="date" name="date_from" value="{{ request('date_from') }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>

                <div class="lg:col-span-2">
                    <label for="map-date-to" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Sampai Tanggal</label>
                    <input id="map-date-to" type="date" name="date_to" value="{{ request('date_to') }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>

                <input type="hidden" name="lat" data-radius-lat value="">
                <input type="hidden" name="lng" data-radius-lng value="">

                <div class="flex flex-wrap items-center gap-2 lg:col-span-5">
                    <button
                        type="button"
                        data-pick-radius-center
                        class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        Pilih Titik Pusat Radius di Peta
                    </button>
                    <button
                        type="button"
                        data-gps-radius-center
                        class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100"
                    >
                        Lokasi Saya
                    </button>
                    <button
                        type="button"
                        data-clear-radius
                        class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-medium text-slate-600 hover:bg-slate-100"
                    >
                        Reset Radius
                    </button>
                </div>

                <div class="flex justify-end gap-2 lg:col-span-3">
                    <button type="reset" class="rounded-lg border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">
                        Reset Filter
                    </button>
                    <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                        Terapkan
                    </button>
                </div>
            </div>

            <p data-radius-status class="mt-2 text-xs text-slate-500">Belum ada titik pusat radius dipilih.</p>
        </form>

        {{-- Legend & Status Banners --}}
        <div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-slate-200 bg-white px-4 py-3 text-xs">
            <div class="flex flex-wrap items-center gap-4">
                <span class="font-semibold text-slate-700">Legenda Peta:</span>
                <span class="inline-flex items-center gap-1.5 text-slate-700">
                    <span class="h-3 w-3 rounded-full bg-red-600"></span> Barang Hilang
                </span>
                <span class="inline-flex items-center gap-1.5 text-slate-700">
                    <span class="h-3 w-3 rounded-full bg-emerald-600"></span> Barang Temuan
                </span>
                <span class="inline-flex items-center gap-1.5 text-slate-700">
                    <span class="h-3 w-3 rounded-full bg-blue-600"></span> Pusat Pencarian Radius
                </span>
            </div>
            <span data-map-loading class="hidden font-semibold text-blue-600">Memuat titik laporan dari server...</span>
        </div>

        <div data-map-error class="mb-4 hidden rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            Gagal memuat data peta dari server. Periksa filter atau coba tekan "Terapkan" kembali.
        </div>

        <div data-tile-warning class="mb-4 hidden rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-xs text-amber-800">
            Sebagian citra peta dasar gagal dimuat. Marker laporan tetap aktif pada peta.
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            <div class="min-w-0 lg:col-span-8">
                <div
                    data-map-canvas
                    class="relative z-0 isolate h-[420px] w-full overflow-hidden rounded-xl border border-slate-200 bg-slate-100 shadow-xs sm:h-[520px]"
                ></div>

                <div data-map-empty class="mt-4 hidden rounded-xl border border-dashed border-slate-300 bg-white p-6 text-center text-sm text-slate-600">
                    Tidak ada laporan berkoordinat yang cocok dengan filter atau radius yang dipilih.
                </div>
            </div>

            <aside class="min-w-0 space-y-3 lg:col-span-4">
                <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
                    <h3 class="text-sm font-semibold text-slate-900">Daftar Hasil pada Peta</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Klik marker pada peta atau pilih item di bawah ini (maks. 12 terdekat/terbaru).</p>
                    <div data-map-results-list class="mt-3 space-y-2.5"></div>
                </div>
            </aside>
        </div>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/gis.js'])
@endpush
