@extends('layouts.app')

@section('title', 'Lokasi Penyimpanan')
@section('page_title', 'Manajemen Pos Penyimpanan Satpam')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Admin', 'url' => route('admin.dashboard')],
        ['label' => 'Lokasi Penyimpanan'],
    ]" />
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <section class="min-w-0 rounded-xl border border-slate-200 bg-white p-6 shadow-xs lg:col-span-4">
            <h2 class="text-base font-semibold text-slate-900">Tambah Pos Penyimpanan</h2>
            <form action="{{ route('admin.storage-locations.store') }}" method="POST" class="mt-4 space-y-3.5">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700">Nama Pos Penyimpanan <span class="text-red-600">*</span></label>
                    <input id="name" type="text" name="name" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="location_id" class="block text-xs font-semibold text-slate-700">Area Kampus</label>
                    <select id="location_id" name="location_id" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                        <option value="">Umum / Tidak spesifik</option>
                        @foreach ($locations as $loc)
                            <option value="{{ $loc->id }}">{{ $loc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="description" class="block text-xs font-semibold text-slate-700">Keterangan / Jam Operasional</label>
                    <textarea id="description" name="description" rows="2" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
                <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300">
                    <span>Aktif</span>
                </label>
                <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Tambah Pos</button>
            </form>
        </section>

        <section class="min-w-0 space-y-3 lg:col-span-8">
            @foreach ($storageLocations as $storage)
                <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
                    <form action="{{ route('admin.storage-locations.update', $storage) }}" method="POST" class="grid gap-3 sm:grid-cols-12 sm:items-end">
                        @csrf
                        @method('PUT')
                        <div class="min-w-0 sm:col-span-6 xl:col-span-4">
                            <label class="block text-xs font-semibold text-slate-500">Nama ({{ $storage->items_count }} barang)</label>
                            <input type="text" name="name" value="{{ $storage->name }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                        </div>
                        <div class="min-w-0 sm:col-span-6 xl:col-span-3">
                            <label class="block text-xs font-semibold text-slate-500">Area</label>
                            <select name="location_id" class="mt-1 w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm">
                                <option value="">Umum</option>
                                @foreach ($locations as $loc)
                                    <option value="{{ $loc->id }}" {{ $storage->location_id === $loc->id ? 'selected' : '' }}>{{ $loc->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="min-w-0 sm:col-span-7 xl:col-span-2">
                            <label class="block text-xs font-semibold text-slate-500">Keterangan</label>
                            <input type="text" name="description" value="{{ $storage->description }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-2 sm:col-span-5 xl:col-span-3">
                            <label class="inline-flex items-center gap-1 text-xs">
                                <input type="checkbox" name="is_active" value="1" {{ $storage->is_active ? 'checked' : '' }} class="rounded border-slate-300">
                                <span>Aktif</span>
                            </label>
                            <button type="submit" class="rounded-lg bg-slate-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-800">Simpan</button>
                        </div>
                    </form>
                    <div class="mt-2 flex justify-end">
                        <form action="{{ route('admin.storage-locations.destroy', $storage) }}" method="POST" data-confirm="Hapus pos penyimpanan {{ $storage->name }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Hapus Pos</button>
                        </form>
                    </div>
                </article>
            @endforeach
            <div class="mt-4">{{ $storageLocations->links() }}</div>
        </section>
    </div>
@endsection
