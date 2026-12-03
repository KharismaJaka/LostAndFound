@extends('layouts.app')

@section('title', 'Riwayat Aktivitas Satpam')
@section('page_title', 'Riwayat Aktivitas Operasional')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Satpam', 'url' => route('satpam.dashboard')],
        ['label' => 'Riwayat Aktivitas'],
    ]" />
@endsection

@section('content')
    @if ($logs->isEmpty())
        <x-empty-state icon="clock" title="Belum Ada Aktivitas" description="Catatan operasional verifikasi, penerimaan barang, klaim, dan serah terima akan muncul di sini." />
    @else
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Waktu</th>
                            <th class="px-5 py-3.5">Aktor</th>
                            <th class="px-5 py-3.5">Aksi</th>
                            <th class="px-5 py-3.5">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($logs as $log)
                            <tr>
                                <td class="whitespace-nowrap px-5 py-3.5 text-xs text-slate-500">{{ $log->created_at->translatedFormat('d M Y, H:i') }}</td>
                                <td class="px-5 py-3.5 text-xs font-medium text-slate-800">{{ $log->user?->name ?? 'Sistem' }}</td>
                                <td class="px-5 py-3.5"><x-badge variant="neutral">{{ $log->action }}</x-badge></td>
                                <td class="px-5 py-3.5 text-sm text-slate-700">{{ $log->description }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-6">{{ $logs->links() }}</div>
    @endif
@endsection
