@extends('layouts.app')

@section('title', 'Rekapitulasi & Ekspor CSV')
@section('page_title', 'Rekapitulasi Laporan Periode')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Admin', 'url' => route('admin.dashboard')],
        ['label' => 'Rekapitulasi'],
    ]" />
@endsection

@section('content')
    <div class="mb-6 flex flex-wrap items-end justify-between gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
        <form action="{{ route('admin.monitoring.reports') }}" method="GET" class="flex flex-wrap items-end gap-3">
            <div>
                <label for="date_from" class="block text-xs font-semibold text-slate-600">Dari Tanggal</label>
                <input id="date_from" type="date" name="date_from" value="{{ $dateFrom }}" class="mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label for="date_to" class="block text-xs font-semibold text-slate-600">Sampai Tanggal</label>
                <input id="date_to" type="date" name="date_to" value="{{ $dateTo }}" class="mt-1 rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">Tampilkan</button>
        </form>

        <a
            href="{{ route('admin.monitoring.export', ['date_from' => $dateFrom, 'date_to' => $dateTo]) }}"
            class="inline-flex items-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700"
        >
            <x-icon name="document" class="h-4 w-4" />
            <span>Ekspor CSV</span>
        </a>
    </div>

    <section class="mb-6 grid gap-4 sm:grid-cols-5">
        <x-stat-card label="Total Periode Ini" :value="$summary['total']" icon="clipboard" tone="blue" />
        <x-stat-card label="Barang Hilang" :value="$summary['lost']" icon="search" tone="amber" />
        <x-stat-card label="Barang Temuan" :value="$summary['found']" icon="archive" tone="blue" />
        <x-stat-card label="Temuan Dikembalikan" :value="$summary['returned_found']" icon="check-circle" tone="emerald" />
        <x-stat-card label="Hilang Diselesaikan" :value="$summary['resolved_lost']" icon="check-circle" tone="slate" />
    </section>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Barang</th>
                        <th class="px-5 py-3.5">Jenis</th>
                        <th class="px-5 py-3.5">Kategori &amp; Lokasi</th>
                        <th class="px-5 py-3.5">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($items as $item)
                        <tr>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $item->name }}</p>
                                <p class="text-xs text-slate-500">{{ $item->inventory_code ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-3.5"><x-badge :variant="$item->type->badgeVariant()">{{ $item->type->label() }}</x-badge></td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">{{ $item->category->name }} &bull; {{ $item->location->name }}</td>
                            <td class="px-5 py-3.5"><x-badge :variant="$item->lifecycle_status->badgeVariant()">{{ $item->lifecycle_status->label() }}</x-badge></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-sm text-slate-500">Tidak ada laporan pada rentang tanggal ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $items->links() }}</div>
@endsection
