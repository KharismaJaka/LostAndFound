@extends('layouts.app')

@section('title', 'Laporan Saya')
@section('page_title', 'Riwayat Laporan Saya')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard', 'url' => route('user.dashboard')],
        ['label' => 'Laporan Saya'],
    ]" />
@endsection

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('user.reports.index') }}" class="rounded-lg border px-3.5 py-2 text-xs font-semibold {{ ! request('type') ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-200 bg-white text-slate-700' }}">Semua</a>
            <a href="{{ route('user.reports.index', ['type' => 'lost']) }}" class="rounded-lg border px-3.5 py-2 text-xs font-semibold {{ request('type') === 'lost' ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-200 bg-white text-slate-700' }}">Kehilangan</a>
            <a href="{{ route('user.reports.index', ['type' => 'found']) }}" class="rounded-lg border px-3.5 py-2 text-xs font-semibold {{ request('type') === 'found' ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-200 bg-white text-slate-700' }}">Penemuan</a>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('user.reports.create', ['type' => 'lost']) }}" class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50">+ Lapor Hilang</a>
            <a href="{{ route('user.reports.create', ['type' => 'found']) }}" class="rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700">+ Lapor Temuan</a>
        </div>
    </div>

    @if ($items->isEmpty())
        <x-empty-state title="Belum Ada Laporan" description="Anda belum membuat laporan barang hilang maupun barang temuan." />
    @else
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Barang</th>
                            <th class="px-5 py-3.5">Jenis</th>
                            <th class="px-5 py-3.5">Lokasi &amp; Tanggal</th>
                            <th class="px-5 py-3.5">Status Verifikasi</th>
                            <th class="px-5 py-3.5">Status Proses</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($items as $item)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <a href="{{ route('items.show', $item) }}" class="font-semibold text-slate-900 hover:text-blue-600">{{ $item->name }}</a>
                                    <p class="text-xs text-slate-500">{{ $item->category->name }}</p>
                                    @if ($item->rejection_reason)
                                        <p class="mt-1 text-xs text-red-600">Alasan ditolak: {{ $item->rejection_reason }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <x-badge :variant="$item->type->badgeVariant()">{{ $item->type->label() }}</x-badge>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-600">
                                    <p class="font-medium text-slate-800">{{ $item->location->name }}</p>
                                    <p>{{ $item->event_date->translatedFormat('d M Y') }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <x-badge :variant="$item->verification_status->badgeVariant()">{{ $item->verification_status->label() }}</x-badge>
                                </td>
                                <td class="px-5 py-4">
                                    <x-badge :variant="$item->lifecycle_status->badgeVariant()">{{ $item->lifecycle_status->label() }}</x-badge>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('items.show', $item) }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-100">Detail</a>
                                        @can('update', $item)
                                            <a href="{{ route('user.reports.edit', $item) }}" class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100">Edit</a>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $items->links() }}
        </div>
    @endif
@endsection
