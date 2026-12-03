@extends('layouts.app')

@section('title', 'Monitoring Serah Terima')
@section('page_title', 'Monitoring Serah Terima Barang')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Admin', 'url' => route('admin.dashboard')],
        ['label' => 'Monitoring Serah Terima'],
    ]" />
@endsection

@section('content')
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Barang</th>
                        <th class="px-5 py-3.5">Petugas Satpam</th>
                        <th class="px-5 py-3.5">Penerima</th>
                        <th class="px-5 py-3.5">Waktu Serah Terima</th>
                        <th class="px-5 py-3.5">Konfirmasi</th>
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
                            <td class="px-5 py-3.5 text-xs text-slate-600">{{ $handover->handed_over_at->translatedFormat('d M Y, H:i') }}</td>
                            <td class="px-5 py-3.5">
                                @if ($handover->isConfirmed())
                                    <x-badge variant="success">Dikonfirmasi</x-badge>
                                @elseif ($handover->isDisputed())
                                    <x-badge variant="danger">Sengketa: {{ $handover->dispute_reason }}</x-badge>
                                @else
                                    <x-badge variant="warning">Belum Dikonfirmasi</x-badge>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-sm text-slate-500">Belum ada data serah terima barang.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $handovers->links() }}</div>
@endsection
