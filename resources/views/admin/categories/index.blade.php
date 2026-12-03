@extends('layouts.app')

@section('title', 'Kategori Barang')
@section('page_title', 'Manajemen Kategori Barang')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Admin', 'url' => route('admin.dashboard')],
        ['label' => 'Kategori Barang'],
    ]" />
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs lg:col-span-4">
            <h2 class="text-base font-semibold text-slate-900">Tambah Kategori Baru</h2>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="mt-4 space-y-3.5">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700">Nama Kategori <span class="text-red-600">*</span></label>
                    <input id="name" type="text" name="name" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="description" class="block text-xs font-semibold text-slate-700">Deskripsi</label>
                    <textarea id="description" name="description" rows="2" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
                </div>
                <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Tambah Kategori</button>
            </form>
        </section>

        <section class="lg:col-span-8 space-y-3">
            @foreach ($categories as $category)
                <article class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
                    <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                        @csrf
                        @method('PUT')
                        <div class="flex-1">
                            <label class="block text-xs font-semibold text-slate-500">Nama ({{ $category->items_count }} laporan)</label>
                            <input type="text" name="name" value="{{ $category->name }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                        </div>
                        <div class="flex-1">
                            <label class="block text-xs font-semibold text-slate-500">Deskripsi</label>
                            <input type="text" name="description" value="{{ $category->description }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
                        </div>
                        <button type="submit" class="rounded-lg bg-slate-900 px-3.5 py-2 text-xs font-semibold text-white hover:bg-slate-800">Simpan</button>
                    </form>
                    <div class="mt-2 flex justify-end">
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" data-confirm="Hapus kategori {{ $category->name }}?">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs font-semibold text-red-600 hover:underline">Hapus Kategori</button>
                        </form>
                    </div>
                </article>
            @endforeach
            <div class="mt-4">{{ $categories->links() }}</div>
        </section>
    </div>
@endsection
