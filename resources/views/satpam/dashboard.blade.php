@extends('layouts.app')

@section('title', 'Dashboard Satpam')
@section('page_title', 'Operasional Satpam')

@section('breadcrumbs')
    <x-breadcrumbs :items="[['label' => 'Dashboard Satpam']]" />
@endsection

@section('content')
    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Menunggu Verifikasi" :value="$counts['pending_verifications']" hint="Laporan perlu diperiksa" icon="shield" tone="amber" :href="route('satpam.verifications.index')" />
        <x-stat-card label="Menunggu Penyerahan" :value="$counts['awaiting_deposit']" hint="Barang temuan belum diterima fisik" icon="archive" tone="blue" :href="route('satpam.storage.awaiting')" />
        <x-stat-card label="Sedang Disimpan" :value="$counts['stored_items']" hint="Barang aktif di Pos Satpam" icon="clipboard" tone="slate" :href="route('satpam.storage.index')" />
        <x-stat-card label="Klaim Menunggu" :value="$counts['pending_claims']" hint="Klaim perlu diverifikasi" icon="check-circle" tone="amber" :href="route('satpam.claims.index')" />
        <x-stat-card label="Menunggu Pengambilan" :value="$counts['awaiting_pickup']" hint="Siap diserahterimakan" icon="handover" tone="blue" :href="route('satpam.handovers.index')" />
        <x-stat-card label="Belum Dikonfirmasi" :value="$counts['unconfirmed_handovers']" hint="Menunggu konfirmasi pemilik" icon="clock" tone="slate" :href="route('satpam.handovers.index')" />
        <x-stat-card label="Sengketa Aktif" :value="$counts['disputed_handovers']" hint="Kendala perlu tindak lanjut" icon="x-circle" tone="red" :href="route('satpam.handovers.index')" />
        <x-stat-card label="Temuan Dikembalikan" :value="$counts['returned_found_items']" hint="{{ $counts['completed_claims'] }} klaim selesai" icon="check-circle" tone="emerald" :href="route('satpam.handovers.index')" />
    </section>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        {{-- Queue 1: Pending Verifications --}}
        <section class="rounded-xl border border-slate-200 bg-white shadow-xs">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="text-base font-semibold text-slate-900">Antrean Verifikasi Laporan</h2>
                <a href="{{ route('satpam.verifications.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Barang</th>
                            <th class="px-5 py-3">Jenis</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($pendingVerifications as $item)
                            <tr>
                                <td class="px-5 py-3">
                                    <p class="font-semibold text-slate-900">{{ $item->name }}</p>
                                    <p class="text-xs text-slate-500">{{ $item->user->name }} &bull; {{ $item->location->name }}</p>
                                </td>
                                <td class="px-5 py-3">
                                    <x-badge :variant="$item->type->badgeVariant()">{{ $item->type->label() }}</x-badge>
                                </td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route('satpam.verifications.show', $item) }}" class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">Periksa</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-6 text-center text-sm text-slate-500">Tidak ada laporan menunggu verifikasi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Queue 2: Pending Claims --}}
        <section class="rounded-xl border border-slate-200 bg-white shadow-xs">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="text-base font-semibold text-slate-900">Antrean Pemeriksaan Klaim</h2>
                <a href="{{ route('satpam.claims.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Lihat semua</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-left text-sm">
                    <thead class="bg-slate-50 text-xs font-semibold text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Barang &amp; Pemohon</th>
                            <th class="px-5 py-3">Pos</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($pendingClaims as $claim)
                            <tr>
                                <td class="px-5 py-3">
                                    <p class="font-semibold text-slate-900">{{ $claim->item->name }}</p>
                                    <p class="text-xs text-slate-500">Pemohon: {{ $claim->user->name }}</p>
                                </td>
                                <td class="px-5 py-3 text-xs text-slate-600">{{ $claim->item->storageLocation?->name ?? '-' }}</td>
                                <td class="px-5 py-3 text-right">
                                    <a href="{{ route('satpam.claims.show', $claim) }}" class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">Periksa</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-6 text-center text-sm text-slate-500">Tidak ada klaim menunggu pemeriksaan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        {{-- Queue 3: Awaiting Pickup --}}
        <section class="rounded-xl border border-slate-200 bg-white shadow-xs">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="text-base font-semibold text-slate-900">Barang Menunggu Pengambilan</h2>
                <a href="{{ route('satpam.handovers.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Serah Terima</a>
            </div>
            <div class="divide-y divide-slate-100 px-5">
                @forelse ($awaitingPickups as $pickupClaim)
                    <div class="flex items-center justify-between gap-3 py-3.5 text-sm">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $pickupClaim->item->name }} ({{ $pickupClaim->item->inventory_code }})</p>
                            <p class="text-xs text-slate-500">Penerima: {{ $pickupClaim->user->name }}</p>
                        </div>
                        <a href="{{ route('satpam.handovers.index') }}" class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50">Proses</a>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-slate-500">Tidak ada barang menunggu pengambilan.</p>
                @endforelse
            </div>
        </section>

        {{-- Recent Operational Activities --}}
        <section class="rounded-xl border border-slate-200 bg-white shadow-xs">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <h2 class="text-base font-semibold text-slate-900">Aktivitas Terbaru</h2>
                <a href="{{ route('satpam.activities.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Riwayat</a>
            </div>
            <div class="divide-y divide-slate-100 px-5">
                @forelse ($recentActivities as $log)
                    <div class="py-3 text-sm">
                        <p class="text-slate-800">{{ $log->description }}</p>
                        <p class="mt-0.5 text-xs text-slate-400">{{ $log->created_at->diffForHumans() }}</p>
                    </div>
                @empty
                    <p class="py-6 text-center text-sm text-slate-500">Belum ada catatan aktivitas.</p>
                @endforelse
            </div>
        </section>
    </div>
@endsection
