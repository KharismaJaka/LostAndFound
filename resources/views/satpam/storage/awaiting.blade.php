@extends('layouts.app')

@section('title', 'Penerimaan Barang Temuan')
@section('page_title', 'Penerimaan Fisik Barang Temuan')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Satpam', 'url' => route('satpam.dashboard')],
        ['label' => 'Penerimaan Barang'],
    ]" />
@endsection

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <p class="text-sm text-slate-600">Daftar laporan barang temuan yang sudah disetujui dan menunggu diserahkan secara fisik oleh penemu ke Pos Satpam.</p>
        <a href="{{ route('satpam.storage.create-found') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">
            + Catat Temuan Langsung
        </a>
    </div>

    @if ($items->isEmpty())
        <x-empty-state icon="archive" title="Tidak Ada Barang Menunggu Penyerahan" description="Semua barang temuan yang disetujui telah diterima di Pos Satpam." />
    @else
        <div class="space-y-4">
            @foreach ($items as $item)
                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                    <div class="grid gap-5 lg:grid-cols-12">
                        <div class="lg:col-span-6">
                            <x-badge variant="warning">{{ $item->lifecycle_status->label() }}</x-badge>
                            <h2 class="mt-2 text-lg font-bold text-slate-900">{{ $item->name }}</h2>
                            <p class="mt-1 text-xs text-slate-500">
                                Penemu: {{ $item->user->name }} ({{ $item->user->phone ?? $item->user->email }}) &bull; {{ $item->category->name }} &bull; {{ $item->location->name }}
                            </p>
                            <p class="mt-2 text-sm text-slate-700">{{ $item->description }}</p>
                        </div>

                        <form action="{{ route('satpam.storage.receive', $item) }}" method="POST" data-loading-form class="grid gap-3 border-t border-slate-100 pt-4 sm:grid-cols-2 lg:col-span-6 lg:border-l lg:border-t-0 lg:pl-5 lg:pt-0">
                            @csrf
                            <div>
                                <label for="storage_{{ $item->id }}" class="block text-xs font-semibold text-slate-700">Pos Penyimpanan <span class="text-red-600">*</span></label>
                                <select id="storage_{{ $item->id }}" name="storage_location_id" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                    <option value="">Pilih Pos Satpam</option>
                                    @foreach ($storageLocations as $storage)
                                        <option value="{{ $storage->id }}">{{ $storage->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="code_{{ $item->id }}" class="block text-xs font-semibold text-slate-700">Kode Inventaris (Opsional)</label>
                                <input id="code_{{ $item->id }}" type="text" name="inventory_code" placeholder="Otomatis jika dikosongkan" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                            </div>

                            <div class="flex items-end sm:col-span-2">
                                <button type="submit" data-loading-text="Menyimpan..." class="w-full rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                                    Catat Penerimaan Fisik &amp; Simpan
                                </button>
                            </div>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-6">{{ $items->links() }}</div>
    @endif
@endsection
