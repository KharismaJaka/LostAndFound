@extends('layouts.app')

@section('title', 'Verifikasi Laporan')
@section('page_title', 'Antrean Verifikasi Laporan')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Satpam', 'url' => route('satpam.dashboard')],
        ['label' => 'Verifikasi Laporan'],
    ]" />
@endsection

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap gap-2">
            @foreach (['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'cancelled' => 'Dibatalkan'] as $key => $label)
                <a
                    href="{{ route('satpam.verifications.index', ['status' => $key, 'type' => $type]) }}"
                    class="rounded-lg border px-3.5 py-2 text-xs font-semibold {{ $status === $key ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-200 bg-white text-slate-700' }}"
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <div class="flex gap-2">
            <a href="{{ route('satpam.verifications.index', ['status' => $status]) }}" class="rounded-lg border px-3 py-1.5 text-xs font-medium {{ ! $type ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 bg-white text-slate-700' }}">Semua Jenis</a>
            <a href="{{ route('satpam.verifications.index', ['status' => $status, 'type' => 'lost']) }}" class="rounded-lg border px-3 py-1.5 text-xs font-medium {{ $type === 'lost' ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 bg-white text-slate-700' }}">Hilang</a>
            <a href="{{ route('satpam.verifications.index', ['status' => $status, 'type' => 'found']) }}" class="rounded-lg border px-3 py-1.5 text-xs font-medium {{ $type === 'found' ? 'border-slate-900 bg-slate-900 text-white' : 'border-slate-200 bg-white text-slate-700' }}">Temuan</a>
        </div>
    </div>

    @if ($items->isEmpty())
        <x-empty-state title="Tidak Ada Laporan" description="Tidak ada laporan barang pada filter status saat ini." />
    @else
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Barang</th>
                            <th class="px-5 py-3.5">Pelapor</th>
                            <th class="px-5 py-3.5">Jenis</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($items as $item)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-900">{{ $item->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $item->category->name }} &bull; {{ $item->location->name }} &bull; {{ $item->event_date->format('d/m/Y') }}</p>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-700">
                                    <p class="font-medium">{{ $item->user->name }}</p>
                                    <p class="text-slate-500">{{ $item->user->phone ?? $item->user->email }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <x-badge :variant="$item->type->badgeVariant()">{{ $item->type->label() }}</x-badge>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($item->isCancelled())
                                        <x-badge variant="neutral">{{ $item->lifecycle_status->label() }}</x-badge>
                                    @else
                                        <x-badge :variant="$item->verification_status->badgeVariant()">{{ $item->verification_status->label() }}</x-badge>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('satpam.verifications.show', $item) }}" class="rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                                        {{ $item->isCancelled() ? 'Detail' : 'Periksa' }}
                                    </a>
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
