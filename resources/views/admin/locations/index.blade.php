@extends('layouts.app')

@section('title', 'Lokasi Kampus')
@section('page_title', 'Manajemen Lokasi Kampus')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Admin', 'url' => route('admin.dashboard')],
        ['label' => 'Lokasi Kampus'],
    ]" />
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs lg:col-span-4">
            <h2 class="text-base font-semibold text-slate-900">Tambah Lokasi Kampus</h2>
            <form action="{{ route('admin.locations.store') }}" method="POST" class="mt-4 space-y-3.5">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700">Nama Lokasi <span class="text-red-600">*</span></label>
                    <input id="name" type="text" name="name" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="description" class="block text-xs font-semibold text-slate-700">Keterangan</label>
                    <textarea id="description" name="description" rows="2" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
                <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-700">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-slate-300">
                    <span>Aktif</span>
                </label>
                <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Tambah Lokasi</button>
            </form>
        </section>

        <section class="lg:col-span-8 space-y-3">
            @foreach ($locations as $location)
                <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
                    <form action="{{ route('admin.locations.update', $location) }}" method="POST" class="grid gap-3 sm:grid-cols-12 sm:items-end">
                        @csrf
                        @method('PUT')
                        <div class="sm:col-span-4">
                            <label class="block text-xs font-semibold text-slate-500">Nama ({{ $location->items_count }} item)</label>
                            <input type="text" name="name" value="{{ $location->name }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                        </div>
                        <div class="sm:col-span-5">
                            <label class="block text-xs font-semibold text-slate-500">Keterangan</label>
                            <input type="text" name="description" value="{{ $location->description }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                        </div>
                        <div class="sm:col-span-1">
                            <label class="inline-flex items-center gap-1 text-xs">
                                <input type="checkbox" name="is_active" value="1" {{ $location->is_active ? 'checked' : '' }} class="rounded border-slate-300">
                                <span>Aktif</span>
                            </label>
                        </div>
                        <div class="sm:col-span-2 text-right">
                            <button type="submit" class="w-full rounded-lg bg-slate-900 px-3 py-2 text-xs font-semibold text-white">Simpan</button>
                        </div>
                    </form>
                    <div class="mt-2 flex justify-end">
                        <form action="{{ route('admin.locations.destroy', $location) }}" method="POST" data-confirm="Hapus lokasi {{ $location->name }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Hapus Lokasi</button>
                        </form>
                    </div>
                </article>
            @endforeach
            <div class="mt-4">{{ $locations->links() }}</div>
        </section>
    </div>
@endsection
