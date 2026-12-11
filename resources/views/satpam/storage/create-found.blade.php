@extends('layouts.app')

@section('title', 'Catat Temuan Langsung')
@section('page_title', 'Catat Barang Temuan Langsung (Satpam)')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Satpam', 'url' => route('satpam.dashboard')],
        ['label' => 'Penyimpanan Barang', 'url' => route('satpam.storage.index')],
        ['label' => 'Catat Temuan Langsung'],
    ]" />
@endsection

@section('content')
    <div class="mx-auto max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
        <p class="mb-5 rounded-lg border border-blue-200 bg-blue-50 p-3.5 text-sm text-blue-900">
            Gunakan formulir ini jika petugas Satpam menemukan langsung atau menerima barang temuan secara walk-in. Laporan akan langsung berstatus terverifikasi.
        </p>

        <form action="{{ route('satpam.storage.store-found') }}" method="POST" enctype="multipart/form-data" data-loading-form class="space-y-4">
            @csrf
            <input type="hidden" name="type" value="found">

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700">Nama Barang <span class="text-red-600">*</span></label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="category_id" class="block text-sm font-medium text-slate-700">Kategori <span class="text-red-600">*</span></label>
                    <select id="category_id" name="category_id" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                        <option value="">Pilih kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (int) old('category_id') === $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="location_id" class="block text-sm font-medium text-slate-700">Lokasi Ditemukan <span class="text-red-600">*</span></label>
                    <select id="location_id" name="location_id" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                        <option value="">Pilih lokasi</option>
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}" {{ (int) old('location_id') === $location->id ? 'selected' : '' }}>{{ $location->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <x-map-picker :required="true" />

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label for="event_date" class="block text-sm font-medium text-slate-700">Tanggal Ditemukan <span class="text-red-600">*</span></label>
                    <input id="event_date" type="date" name="event_date" max="{{ now()->toDateString() }}" value="{{ old('event_date', now()->toDateString()) }}" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>

                <div>
                    <label for="storage_location_id" class="block text-sm font-medium text-slate-700">Pos Penyimpanan</label>
                    <select id="storage_location_id" name="storage_location_id" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                        <option value="">Simpan nanti</option>
                        @foreach ($storageLocations as $storage)
                            <option value="{{ $storage->id }}" {{ (int) old('storage_location_id') === $storage->id ? 'selected' : '' }}>{{ $storage->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="inventory_code" class="block text-sm font-medium text-slate-700">Kode Inventaris</label>
                    <input id="inventory_code" type="text" name="inventory_code" value="{{ old('inventory_code') }}" placeholder="Otomatis" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                </div>
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700">Deskripsi Publik <span class="text-red-600">*</span></label>
                <textarea id="description" name="description" rows="3" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('description') }}</textarea>
            </div>

            <div>
                <label for="secret_details" class="block text-sm font-medium text-slate-700">Ciri Khusus / Rahasia (Opsional)</label>
                <textarea id="secret_details" name="secret_details" rows="2" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('secret_details') }}</textarea>
            </div>

            <div>
                <label for="images" class="block text-sm font-medium text-slate-700">Foto Barang</label>
                <input id="images" type="file" name="images[]" multiple accept="image/*" data-image-preview="satpam-found-preview" class="mt-1.5 block w-full rounded-lg border border-slate-300 p-2 text-sm">
                <div id="satpam-found-preview" class="mt-3 hidden grid grid-cols-2 gap-3 sm:grid-cols-4"></div>
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-100 pt-4">
                <a href="{{ route('satpam.storage.index') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700">Batal</a>
                <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700">Simpan Barang Temuan</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/gis.js'])
@endpush
