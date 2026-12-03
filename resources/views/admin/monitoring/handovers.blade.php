@extends('layouts.app')

@section('title', 'Monitoring Serah Terima')
@section('page_title', 'Monitoring Serah Terima & Sengketa')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Admin', 'url' => route('admin.dashboard')],
        ['label' => 'Monitoring Serah Terima'],
    ]" />
@endsection

@section('content')
    <div class="mb-5 flex flex-wrap gap-2">
        @foreach (['all' => 'Semua', 'unconfirmed' => 'Menunggu Konfirmasi', 'disputed' => 'Kendala / Sengketa', 'confirmed' => 'Selesai Dikonfirmasi'] as $key => $label)
            <a
                href="{{ route('admin.monitoring.handovers', ['status' => $key]) }}"
                class="rounded-lg border px-3.5 py-2 text-xs font-semibold {{ $status === $key ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-200 bg-white text-slate-700' }}"
            >
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Barang</th>
                        <th class="px-5 py-3.5">Petugas Satpam</th>
                        <th class="px-5 py-3.5">Penerima</th>
                        <th class="px-5 py-3.5">Waktu Serah Terima</th>
                        <th class="px-5 py-3.5">Status &amp; Tindak Lanjut</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($handovers as $handover)
                        <tr>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('items.show', $handover->item) }}" class="font-semibold text-slate-900 hover:text-blue-600">{{ $handover->item->name }}</a>
                                <p class="text-xs text-slate-500">{{ $handover->storageLocation?->name ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs">{{ $handover->officer->name }}</td>
                            <td class="px-5 py-3.5 text-xs">{{ $handover->recipient->name }}</td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">{{ $handover->handed_over_at->translatedFormat('d M Y, H:i') }} WIB</td>
                            <td class="px-5 py-3.5">
                                @if ($handover->isConfirmed())
                                    <x-badge variant="success">Dikonfirmasi ({{ $handover->recipient_confirmed_at->format('d/m H:i') }} WIB)</x-badge>
                                @elseif ($handover->isDisputed())
                                    <x-badge variant="danger">Sengketa Aktif</x-badge>
                                    <p class="mt-1 text-xs text-red-700">{{ $handover->dispute_reason }}</p>
                                @elseif ($handover->isDisputeResolved())
                                    <x-badge variant="warning">Ditindaklanjuti — Menunggu Konfirmasi</x-badge>
                                    <p class="mt-1 text-xs text-slate-600"><strong>Sengketa:</strong> {{ $handover->dispute_reason }}</p>
                                    <p class="mt-0.5 text-xs text-blue-700"><strong>Penyelesaian ({{ $handover->disputeResolver?->name ?? 'Satpam' }}):</strong> {{ $handover->dispute_resolution_notes }}</p>
                                @else
                                    <x-badge variant="warning">Belum Dikonfirmasi</x-badge>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-sm text-slate-500">Belum ada data serah terima barang pada filter ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $handovers->links() }}</div>
@endsection
