@extends('layouts.app')

@php
    $isLost = $type === \App\Enums\ItemType::Lost;
    $title = $isLost ? 'Lapor Kehilangan Barang' : 'Lapor Penemuan Barang';
@endphp

@section('title', $title)
@section('page_title', $title)

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard', 'url' => route('user.dashboard')],
        ['label' => 'Laporan Saya', 'url' => route('user.reports.index')],
        ['label' => $title],
    ]" />
@endsection

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-5 flex gap-2">
            <a href="{{ route('user.reports.create', ['type' => 'lost']) }}" class="rounded-lg border px-4 py-2 text-sm font-semibold {{ $isLost ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-200 bg-white text-slate-700' }}">
                Form Barang Hilang
            </a>
            <a href="{{ route('user.reports.create', ['type' => 'found']) }}" class="rounded-lg border px-4 py-2 text-sm font-semibold {{ ! $isLost ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-200 bg-white text-slate-700' }}">
                Form Barang Temuan
            </a>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
            <div class="mb-6 rounded-lg border p-4 text-sm {{ $isLost ? 'border-amber-200 bg-amber-50 text-amber-900' : 'border-blue-200 bg-blue-50 text-blue-900' }}">
                @if ($isLost)
                    <p class="font-semibold">Panduan Laporan Kehilangan</p>
                    <p class="mt-1">Laporan akan diperiksa oleh Satpam terlebih dahulu sebelum tampil pada daftar pencarian publik agar tidak terjadi duplikasi atau laporan palsu.</p>
                @else
                    <p class="font-semibold">Panduan Laporan Penemuan</p>
                    <p class="mt-1">Setelah disetujui Satpam, Anda akan diminta menyerahkan barang tersebut ke Pos Satpam terdekat agar barang tercatat resmi dan aman hingga diklaim pemiliknya.</p>
                @endif
            </div>

            <form action="{{ route('user.reports.store') }}" method="POST" enctype="multipart/form-data" data-loading-form class="space-y-5">
                @csrf
                <input type="hidden" name="type" value="{{ $type->value }}">

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Nama Barang <span class="text-red-600">*</span></label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        placeholder="{{ $isLost ? 'Contoh: Laptop ASUS Vivobook 14 Silver' : 'Contoh: Dompet Kulit Cokelat' }}"
                        class="mt-1.5 w-full rounded-lg border px-3.5 py-2.5 text-sm {{ $errors->has('name') ? 'border-red-500' : 'border-slate-300' }}"
                    >
                    @error('name')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="category_id" class="block text-sm font-medium text-slate-700">Kategori <span class="text-red-600">*</span></label>
                        <select id="category_id" name="category_id" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                            <option value="">Pilih kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ (int) old('category_id') === $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="location_id" class="block text-sm font-medium text-slate-700">
                            {{ $isLost ? 'Lokasi Terakhir Terlihat' : 'Lokasi Ditemukan' }} <span class="text-red-600">*</span>
                        </label>
                        <select id="location_id" name="location_id" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                            <option value="">Pilih lokasi kampus</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}" {{ (int) old('location_id') === $location->id ? 'selected' : '' }}>
                                    {{ $location->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('location_id')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <x-map-picker :required="true" />

                <div>
                    <label for="event_date" class="block text-sm font-medium text-slate-700">
                        {{ $isLost ? 'Tanggal Kehilangan' : 'Tanggal Ditemukan' }} <span class="text-red-600">*</span>
                    </label>
                    <input
                        id="event_date"
                        type="date"
                        name="event_date"
                        max="{{ now()->toDateString() }}"
                        value="{{ old('event_date', now()->toDateString()) }}"
                        required
                        class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm sm:max-w-xs"
                    >
                    @error('event_date')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-slate-700">Deskripsi Publik <span class="text-red-600">*</span></label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        required
                        placeholder="{{ $isLost ? 'Jelaskan ciri umum barang, warna, merek, dan kronologi singkat kehilangan...' : 'Jelaskan kondisi umum dan lokasi spesifik penemuan (hindari menyebut isi kartu/nomor rahasia agar tidak disalahgunakan)...' }}"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="secret_details" class="block text-sm font-medium text-slate-700">
                        Ciri Khusus / Rahasia (Opsional — Hanya Dilihat Anda &amp; Satpam)
                    </label>
                    <textarea
                        id="secret_details"
                        name="secret_details"
                        rows="2"
                        placeholder="{{ $isLost ? 'Contoh: Ada goresan di sudut kiri bawah atau stiker tertentu.' : 'Contoh: Isi dompet berupa KTM atas nama X, gantungan kunci huruf A.' }}"
                        class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm"
                    >{{ old('secret_details') }}</textarea>
                    <p class="mt-1 text-xs text-slate-500">Informasi ini disembunyikan dari publik untuk mencegah klaim palsu.</p>
                </div>

                <div>
                    <label for="images" class="block text-sm font-medium text-slate-700">Foto Barang (Maks. 4 file, JPG/PNG/WEBP, maks. 2MB/file)</label>
                    <input
                        id="images"
                        type="file"
                        name="images[]"
                        multiple
                        accept="image/jpeg,image/png,image/webp"
                        data-image-preview="report-image-preview"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 p-2 text-sm text-slate-600"
                    >
                    <div id="report-image-preview" class="mt-3 hidden grid grid-cols-2 gap-3 sm:grid-cols-4"></div>
                    @error('images.*')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap items-center justify-end gap-3 border-t border-slate-100 pt-5">
                    <a href="{{ route('user.reports.index') }}" class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Kembali
                    </a>
                    <button type="submit" data-loading-text="Mengirim laporan..." class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                        Kirim Laporan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/gis.js'])
@endpush
