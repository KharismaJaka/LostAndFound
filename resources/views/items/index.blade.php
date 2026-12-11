@php
    $layout = auth()->check() && auth()->user()->isActive() ? 'layouts.app' : 'layouts.public';
@endphp

@extends($layout)

@section('title', 'Katalog Barang')
@section('page_title', 'Katalog Barang Hilang & Temuan')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Cari Barang'],
    ]" />
@endsection

@section('content')
    <div class="{{ $layout === 'layouts.public' ? 'mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8' : '' }}">
        <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-slate-900">Katalog Barang Terverifikasi</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Menampilkan barang hilang yang sedang dicari dan barang temuan yang telah disimpan di Pos Satpam.
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('map.index', request()->only(['q', 'type', 'category_id', 'location_id', 'date_from', 'date_to'])) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50 px-3.5 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-100">
                    <x-icon name="map-pin" class="h-4 w-4" />
                    <span>Lihat Peta Sebaran</span>
                </a>
                @if (auth()->check() && auth()->user()->isUser())
                    <a href="{{ route('user.reports.create', ['type' => 'lost']) }}" class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                        Lapor Kehilangan
                    </a>
                    <a href="{{ route('user.reports.create', ['type' => 'found']) }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                        Lapor Penemuan
                    </a>
                @endif
            </div>
        </div>

        {{-- Filter & Search Bar --}}
        <form action="{{ route('items.index') }}" method="GET" class="mb-6 rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-6">
                <div class="lg:col-span-2">
                    <label for="q" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Kata Kunci</label>
                    <input
                        id="q"
                        type="text"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="Nama atau deskripsi barang..."
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
                    >
                </div>

                <div>
                    <label for="type" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Jenis</label>
                    <select id="type" name="type" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Semua</option>
                        <option value="lost" {{ request('type') === 'lost' ? 'selected' : '' }}>Barang Hilang</option>
                        <option value="found" {{ request('type') === 'found' ? 'selected' : '' }}>Barang Temuan</option>
                    </select>
                </div>

                <div>
                    <label for="category_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Kategori</label>
                    <select id="category_id" name="category_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Semua Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (int) request('category_id') === $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="location_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Lokasi</label>
                    <select id="location_id" name="location_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Semua Lokasi</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}" {{ (int) request('location_id') === $location->id ? 'selected' : '' }}>
                                {{ $location->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="date_from" class="block text-xs font-semibold uppercase tracking-wider text-slate-500">Sejak Tanggal</label>
                    <input
                        id="date_from"
                        type="date"
                        name="date_from"
                        value="{{ request('date_from') }}"
                        class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
                    >
                </div>
            </div>

            <div class="mt-3 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-3">
                <p class="text-xs font-medium text-slate-500">
                    Menampilkan <span class="font-semibold text-slate-900">{{ $items->total() }}</span> barang ditemukan sesuai filter
                </p>

                <div class="flex items-center gap-2">
                    <a href="{{ route('items.index') }}" class="rounded-lg border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-50">
                        Reset Filter
                    </a>
                    <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                        Terapkan Filter
                    </button>
                </div>
            </div>
        </form>

        @if ($items->isEmpty())
            <x-empty-state
                title="Barang Tidak Ditemukan"
                description="Coba ubah kata kunci pencarian atau reset filter kategori, lokasi, dan tanggal."
            >
                <a href="{{ route('items.index') }}" class="inline-flex rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Reset Pencarian
                </a>
            </x-empty-state>
        @else
            <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($items as $item)
                    <x-item-card :item="$item" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $items->links() }}
            </div>
        @endif
    </div>
@endsection