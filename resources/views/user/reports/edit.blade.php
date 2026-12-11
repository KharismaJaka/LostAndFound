@extends('layouts.app')

@section('title', 'Edit Laporan')
@section('page_title', 'Edit Laporan Barang')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard', 'url' => route('user.dashboard')],
        ['label' => 'Laporan Saya', 'url' => route('user.reports.index')],
        ['label' => $item->name, 'url' => route('items.show', $item)],
        ['label' => 'Edit'],
    ]" />
@endsection

@section('content')
    <div class="mx-auto max-w-3xl rounded-xl border border-slate-200 bg-white p-6 shadow-xs sm:p-8">
        @if ($item->verification_status === \App\Enums\VerificationStatus::Approved)
            <div class="mb-5 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                <p class="font-semibold">Perhatian Verifikasi Ulang</p>
                <p class="mt-1">Laporan ini sudah diverifikasi oleh Satpam. Jika Anda mengubah informasi penting (nama barang, kategori, lokasi, tanggal, deskripsi, ciri rahasia, atau foto), status laporan akan kembali ke <strong>Menunggu Verifikasi</strong> hingga diperiksa ulang oleh Satpam.</p>
            </div>
        @endif

        <form action="{{ route('user.reports.update', $item) }}" method="POST" enctype="multipart/form-data" data-loading-form class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700">Nama Barang <span class="text-red-600">*</span></label>
                <input id="name" type="text" name="name" value="{{ old('name', $item->name) }}" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="category_id" class="block text-sm font-medium text-slate-700">Kategori <span class="text-red-600">*</span></label>
                    <select id="category_id" name="category_id" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ (int) old('category_id', $item->category_id) === $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="location_id" class="block text-sm font-medium text-slate-700">Lokasi <span class="text-red-600">*</span></label>
                    <select id="location_id" name="location_id" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}" {{ (int) old('location_id', $item->location_id) === $location->id ? 'selected' : '' }}>
                                {{ $location->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <x-map-picker
                :latitude="$item->latitude"
                :longitude="$item->longitude"
                :location-detail="$item->location_detail"
                :required="$item->hasCoordinates()"
            />

            <div>
                <label for="event_date" class="block text-sm font-medium text-slate-700">Tanggal Kejadian <span class="text-red-600">*</span></label>
                <input id="event_date" type="date" name="event_date" max="{{ now()->toDateString() }}" value="{{ old('event_date', $item->event_date->toDateString()) }}" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm sm:max-w-xs">
            </div>

            <div>
                <label for="description" class="block text-sm font-medium text-slate-700">Deskripsi Publik <span class="text-red-600">*</span></label>
                <textarea id="description" name="description" rows="4" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('description', $item->description) }}</textarea>
            </div>

            <div>
                <label for="secret_details" class="block text-sm font-medium text-slate-700">Ciri Rahasia (Opsional)</label>
                <textarea id="secret_details" name="secret_details" rows="2" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">{{ old('secret_details', $item->secret_details) }}</textarea>
            </div>

            @if ($item->images->isNotEmpty())
                <div>
                    <p class="text-sm font-medium text-slate-700">Foto Saat Ini (centang untuk menghapus)</p>
                    <div class="mt-2 grid grid-cols-2 gap-3 sm:grid-cols-4">
                        @foreach ($item->images as $img)
                            <label class="relative block cursor-pointer overflow-hidden rounded-lg border border-slate-200">
                                <img src="{{ Storage::disk('public')->url($img->image_path) }}" alt="Foto barang" class="h-24 w-full object-cover">
                                <span class="flex items-center gap-1.5 bg-slate-50 px-2 py-1 text-xs text-red-700">
                                    <input type="checkbox" name="remove_images[]" value="{{ $img->id }}" class="rounded border-slate-300">
                                    Hapus
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endif

            <div>
                <label for="images" class="block text-sm font-medium text-slate-700">Tambah Foto Baru</label>
                <input id="images" type="file" name="images[]" multiple accept="image/*" data-image-preview="edit-image-preview" class="mt-1.5 block w-full rounded-lg border border-slate-300 p-2 text-sm">
                <div id="edit-image-preview" class="mt-3 hidden grid grid-cols-2 gap-3 sm:grid-cols-4"></div>
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-100 pt-5">
                <a href="{{ route('items.show', $item) }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Batal</a>
                <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-semibold text-white hover:bg-blue-700">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/gis.js'])
@endpush
