@extends('layouts.app')

@section('title', 'Periksa Klaim #' . $claim->id)
@section('page_title', 'Pemeriksaan Klaim Kepemilikan')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Satpam', 'url' => route('satpam.dashboard')],
        ['label' => 'Verifikasi Klaim', 'url' => route('satpam.claims.index')],
        ['label' => 'Klaim #' . $claim->id],
    ]" />
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-7">
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-lg font-bold text-slate-900">Barang: {{ $claim->item->name }}</h2>
                    <x-badge :variant="$claim->status->badgeVariant()">{{ $claim->status->label() }}</x-badge>
                </div>

                <dl class="mt-4 grid gap-3 border-y border-slate-100 py-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold uppercase text-slate-500">Kode Inventaris</dt>
                        <dd class="font-medium text-slate-900">{{ $claim->item->inventory_code ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase text-slate-500">Pos Penyimpanan</dt>
                        <dd class="font-medium text-slate-900">{{ $claim->item->storageLocation?->name ?? '-' }}</dd>
                    </div>
                    <div class="sm:col-span-2">
                        <dt class="text-xs font-semibold uppercase text-slate-500">Ciri Rahasia Barang (Referensi Verifikasi)</dt>
                        <dd class="mt-1 rounded-lg border border-amber-200 bg-amber-50 p-3 text-amber-950">
                            {{ $claim->item->secret_details ?? 'Tidak ada catatan rahasia.' }}
                        </dd>
                    </div>
                </dl>

                <div class="mt-4">
                    <h3 class="text-sm font-semibold text-slate-900">Pemohon Klaim</h3>
                    <p class="mt-1 text-sm text-slate-700">{{ $claim->user->name }} &bull; {{ $claim->user->email }} &bull; {{ $claim->user->phone ?? '-' }}</p>
                    <p class="text-xs text-slate-500">NPM/NIP: {{ $claim->user->student_number ?? '-' }}</p>
                </div>

                <div class="mt-4">
                    <h3 class="text-sm font-semibold text-slate-900">Deskripsi Klaim Pemohon</h3>
                    <p class="mt-1 whitespace-pre-line rounded-lg bg-slate-50 p-3.5 text-sm text-slate-800">{{ $claim->ownership_description }}</p>
                </div>

                @if ($claim->lostItem)
                    <div class="mt-4 rounded-lg border border-blue-200 bg-blue-50 p-3 text-xs text-blue-900">
                        <strong>Laporan Kehilangan Tertaut:</strong> {{ $claim->lostItem->name }} ({{ $claim->lostItem->event_date->format('d/m/Y') }})
                    </div>
                @endif

                @if ($claim->evidences->isNotEmpty())
                    <div class="mt-5">
                        <h3 class="text-sm font-semibold text-slate-900">Bukti Pendukung Privat</h3>
                        <ul class="mt-2 space-y-2">
                            @foreach ($claim->evidences as $evidence)
                                <li class="flex items-center justify-between rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm">
                                    <span class="truncate">{{ $evidence->original_name ?? 'Bukti #' . $evidence->id }}</span>
                                    <a href="{{ route('evidences.download', $evidence) }}" class="text-xs font-semibold text-blue-600 hover:underline">Unduh Bukti</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>

            <x-map-readonly
                :item="$claim->item"
                :compare-item="$claim->lostItem"
                title="Perbandingan Titik Lokasi Penemuan &amp; Laporan Kehilangan"
            />
        </div>

        <aside class="space-y-6 lg:col-span-5">
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                <h3 class="text-base font-semibold text-slate-900">Keputusan Pemeriksaan Klaim</h3>

                @if ($claim->status->value === 'pending')
                    <form action="{{ route('satpam.claims.review', $claim) }}" method="POST" data-confirm="Setujui klaim ini? Klaim pending lain pada barang ini akan otomatis ditolak." class="mt-4 space-y-3">
                        @csrf
                        <input type="hidden" name="decision" value="approve">
                        <div>
                            <label for="pickup_information" class="block text-sm font-medium text-slate-700">
                                Informasi Lokasi &amp; Waktu Pengambilan <span class="text-red-600">*</span>
                            </label>
                            <textarea
                                id="pickup_information"
                                name="pickup_information"
                                rows="3"
                                required
                                placeholder="Contoh: Silakan ambil di Pos Satpam FMIPA Senin-Jumat pukul 08.00-16.00 WIB dengan membawa KTM asli."
                                class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
                            >{{ old('pickup_information') }}</textarea>
                        </div>
                        <button type="submit" class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                            Setujui Klaim
                        </button>
                    </form>

                    <form action="{{ route('satpam.claims.review', $claim) }}" method="POST" data-confirm="Tolak pengajuan klaim ini?" class="mt-5 space-y-3 border-t border-slate-100 pt-5">
                        @csrf
                        <input type="hidden" name="decision" value="reject">
                        <div>
                            <label for="rejection_reason" class="block text-sm font-medium text-slate-700">Alasan Penolakan <span class="text-red-600">*</span></label>
                            <textarea
                                id="rejection_reason"
                                name="rejection_reason"
                                rows="3"
                                required
                                placeholder="Jelaskan alasan ketidaksesuaian bukti/ciri..."
                                class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
                            >{{ old('rejection_reason') }}</textarea>
                        </div>
                        <button type="submit" class="w-full rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-100">
                            Tolak Klaim
                        </button>
                    </form>
                @elseif ($claim->status->value === 'approved' && ! $claim->handover)
                    <p class="mt-2 text-sm text-slate-600">Klaim telah disetujui dan menunggu pengambilan oleh pemilik.</p>
                    <a href="{{ route('satpam.handovers.index') }}" class="mt-4 inline-flex w-full items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                        Lanjut ke Serah Terima
                    </a>
                    <form action="{{ route('satpam.claims.cancel', $claim) }}" method="POST" data-confirm="Batalkan persetujuan klaim ini? Barang akan kembali tersedia untuk diklaim." class="mt-3">
                        @csrf
                        <button type="submit" class="w-full rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-xs font-semibold text-red-700 hover:bg-red-100">
                            Batalkan Persetujuan Klaim
                        </button>
                    </form>
                @else
                    <div class="mt-3 rounded-lg bg-slate-50 p-4 text-sm text-slate-700">
                        <p><strong>Status:</strong> {{ $claim->status->label() }}</p>
                        @if ($claim->pickup_information)
                            <p class="mt-1"><strong>Info Pengambilan:</strong> {{ $claim->pickup_information }}</p>
                        @endif
                        @if ($claim->rejection_reason)
                            <p class="mt-1 text-red-700"><strong>Alasan Penolakan:</strong> {{ $claim->rejection_reason }}</p>
                        @endif
                    </div>
                @endif
            </section>
        </aside>
    </div>
@endsection

@if ($claim->item->hasCoordinates() || $claim->lostItem?->hasCoordinates())
    @push('scripts')
        @vite(['resources/js/gis.js'])
    @endpush
@endif
