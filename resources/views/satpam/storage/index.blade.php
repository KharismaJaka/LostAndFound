@extends('layouts.app')

@section('title', 'Penyimpanan Barang')
@section('page_title', 'Daftar Barang Tersimpan di Pos Satpam')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Satpam', 'url' => route('satpam.dashboard')],
        ['label' => 'Penyimpanan Barang'],
    ]" />
@endsection

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <form action="{{ route('satpam.storage.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
            <select name="storage_location_id" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs">
                <option value="">Semua Pos Penyimpanan</option>
                @foreach ($storageLocations as $storage)
                    <option value="{{ $storage->id }}" {{ $storageId === $storage->id ? 'selected' : '' }}>{{ $storage->name }}</option>
                @endforeach
            </select>
            <select name="lifecycle_status" class="rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs">
                <option value="">Semua Status</option>
                <option value="stored" {{ $lifecycle === 'stored' ? 'selected' : '' }}>Tersedia untuk Diklaim</option>
                <option value="awaiting_pickup" {{ $lifecycle === 'awaiting_pickup' ? 'selected' : '' }}>Menunggu Pengambilan</option>
                <option value="handed_over" {{ $lifecycle === 'handed_over' ? 'selected' : '' }}>Telah Diserahkan</option>
            </select>
            <button type="submit" class="rounded-lg bg-slate-900 px-3.5 py-2 text-xs font-semibold text-white">Filter</button>
        </form>

        <a href="{{ route('satpam.storage.create-found') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-xs font-semibold text-white hover:bg-blue-700">
            + Catat Temuan Langsung
        </a>
    </div>

    @if ($items->isEmpty())
        <x-empty-state icon="archive" title="Tidak Ada Barang Tersimpan" description="Belum ada barang yang sesuai dengan filter penyimpanan saat ini." />
    @else
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Kode &amp; Barang</th>
                            <th class="px-5 py-3.5">Pos Penyimpanan</th>
                            <th class="px-5 py-3.5">Waktu Diterima</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Detail</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($items as $item)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <span class="font-mono text-xs font-bold text-blue-700">{{ $item->inventory_code }}</span>
                                    <p class="font-semibold text-slate-900">{{ $item->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $item->category->name }}</p>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-700">{{ $item->storageLocation?->name ?? '-' }}</td>
                                <td class="px-5 py-4 text-xs text-slate-600">
                                    <p>{{ $item->received_at?->translatedFormat('d M Y, H:i') ?? '-' }}</p>
                                    <p class="text-slate-400">Petugas: {{ $item->receiver?->name ?? '-' }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <x-badge :variant="$item->lifecycle_status->badgeVariant()">{{ $item->lifecycle_status->label() }}</x-badge>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('items.show', $item) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-6">{{ $items->links() }}</div>
    @endif
@endsection
