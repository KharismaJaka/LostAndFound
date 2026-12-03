@extends('layouts.app')

@section('title', 'Verifikasi Klaim')
@section('page_title', 'Daftar Pengajuan Klaim Kepemilikan')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Satpam', 'url' => route('satpam.dashboard')],
        ['label' => 'Verifikasi Klaim'],
    ]" />
@endsection

@section('content')
    <div class="mb-5 flex flex-wrap gap-2">
        @foreach (['pending' => 'Menunggu', 'approved' => 'Disetujui', 'rejected' => 'Ditolak', 'completed' => 'Selesai', 'all' => 'Semua'] as $key => $label)
            <a
                href="{{ route('satpam.claims.index', ['status' => $key]) }}"
                class="rounded-lg border px-3.5 py-2 text-xs font-semibold {{ $status === $key ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-200 bg-white text-slate-700' }}"
            >
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if ($claims->isEmpty())
        <x-empty-state title="Tidak Ada Klaim" description="Tidak ada pengajuan klaim pada status ini." />
    @else
        <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3.5">Barang Temuan</th>
                            <th class="px-5 py-3.5">Pemohon</th>
                            <th class="px-5 py-3.5">Bukti</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($claims as $claim)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-slate-900">{{ $claim->item->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $claim->item->inventory_code ?? '-' }} &bull; {{ $claim->item->storageLocation?->name ?? '-' }}</p>
                                </td>
                                <td class="px-5 py-4 text-xs">
                                    <p class="font-semibold text-slate-800">{{ $claim->user->name }}</p>
                                    <p class="text-slate-500">{{ $claim->user->email }}</p>
                                </td>
                                <td class="px-5 py-4 text-xs text-slate-600">{{ $claim->evidences->count() }} file</td>
                                <td class="px-5 py-4">
                                    <x-badge :variant="$claim->status->badgeVariant()">{{ $claim->status->label() }}</x-badge>
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <a href="{{ route('satpam.claims.show', $claim) }}" class="rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                                        Periksa
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="mt-6">{{ $claims->links() }}</div>
    @endif
@endsection
