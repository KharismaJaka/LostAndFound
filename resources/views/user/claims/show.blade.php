@extends('layouts.app')

@section('title', 'Detail Klaim #' . $claim->id)
@section('page_title', 'Detail Pengajuan Klaim')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard', 'url' => route('user.dashboard')],
        ['label' => 'Klaim Saya', 'url' => route('user.claims.index')],
        ['label' => 'Klaim #' . $claim->id],
    ]" />
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-8">
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <span class="text-xs font-semibold uppercase tracking-wider text-slate-500">Klaim #{{ $claim->id }}</span>
                        <h2 class="mt-1 text-xl font-bold text-slate-900">
                            <a href="{{ route('items.show', $claim->item) }}" class="hover:text-blue-600">{{ $claim->item->name }}</a>
                        </h2>
                        <p class="mt-1 text-xs text-slate-500">Kode Inventaris: {{ $claim->item->inventory_code ?? '-' }}</p>
                    </div>
                    <x-badge :variant="$claim->status->badgeVariant()">{{ $claim->status->label() }}</x-badge>
                </div>

                <div class="mt-5 border-t border-slate-100 pt-4">
                    <h3 class="text-sm font-semibold text-slate-900">Penjelasan Kepemilikan</h3>
                    <p class="mt-1.5 whitespace-pre-line text-sm text-slate-700">{{ $claim->ownership_description }}</p>
                </div>

                @if ($claim->lostItem)
                    <div class="mt-4 rounded-lg border border-slate-200 bg-slate-50 p-3 text-sm">
                        <span class="font-semibold text-slate-800">Laporan Kehilangan Ditautkan:</span>
                        <a href="{{ route('items.show', $claim->lostItem) }}" class="text-blue-600 hover:underline">{{ $claim->lostItem->name }}</a>
                    </div>
                @endif

                @if ($claim->evidences->isNotEmpty())
                    <div class="mt-5 border-t border-slate-100 pt-4">
                        <h3 class="text-sm font-semibold text-slate-900">Bukti Kepemilikan Privat</h3>
                        <ul class="mt-2 space-y-2">
                            @foreach ($claim->evidences as $evidence)
                                <li class="flex items-center justify-between rounded-lg border border-slate-200 bg-slate-50 px-3.5 py-2 text-sm">
                                    <span class="truncate text-slate-700">{{ $evidence->original_name ?? 'Bukti #' . $evidence->id }}</span>
                                    <a href="{{ route('evidences.download', $evidence) }}" class="shrink-0 text-xs font-semibold text-blue-600 hover:underline">
                                        Unduh Aman
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($claim->pickup_information && in_array($claim->status->value, ['approved', 'completed'], true))
                    <div class="mt-5 rounded-xl border border-blue-200 bg-blue-50 p-4">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-blue-800">Informasi Pengambilan Barang</h3>
                        <p class="mt-1 text-sm text-blue-950">{{ $claim->pickup_information }}</p>
                        @if ($claim->item->storageLocation)
                            <p class="mt-1 text-xs font-medium text-blue-800">Pos Penyimpanan: {{ $claim->item->storageLocation->name }}</p>
                        @endif
                    </div>
                @endif

                @if ($claim->rejection_reason && $claim->status->value === 'rejected')
                    <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-red-800">Alasan Penolakan</h3>
                        <p class="mt-1 text-sm text-red-900">{{ $claim->rejection_reason }}</p>
                    </div>
                @endif

                @if ($claim->handover)
                    <div class="mt-5 rounded-xl border border-slate-200 bg-slate-50 p-4">
                        <h3 class="text-sm font-semibold text-slate-900">Catatan Serah Terima Satpam</h3>
                        <dl class="mt-2 grid gap-2 text-sm sm:grid-cols-2">
                            <div>
                                <dt class="text-xs text-slate-500">Petugas Satpam</dt>
                                <dd class="font-medium text-slate-900">{{ $claim->handover->officer?->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs text-slate-500">Waktu Serah Terima</dt>
                                <dd class="font-medium text-slate-900">{{ $claim->handover->handed_over_at->translatedFormat('d M Y, H:i') }} WIB</dd>
                            </div>
                            @if ($claim->handover->notes)
                                <div class="sm:col-span-2">
                                    <dt class="text-xs text-slate-500">Catatan Petugas</dt>
                                    <dd class="text-slate-700">{{ $claim->handover->notes }}</dd>
                                </div>
                            @endif
                        </dl>

                        @if ($claim->handover->isConfirmed())
                            <p class="mt-3 text-xs font-semibold text-emerald-700">
                                Dikonfirmasi diterima pada {{ $claim->handover->recipient_confirmed_at->translatedFormat('d M Y, H:i') }} WIB.
                            </p>
                        @elseif ($claim->handover->isDisputed())
                            <div class="mt-3 rounded-lg border border-amber-200 bg-amber-50 p-3 text-xs text-amber-900">
                                <strong>Kendala Dilaporkan:</strong> {{ $claim->handover->dispute_reason }}
                            </div>
                        @elseif ($claim->handover->isDisputeResolved())
                            <div class="mt-3 rounded-lg border border-blue-200 bg-blue-50 p-3 text-xs text-blue-900">
                                <p><strong>Kendala Sebelumnya:</strong> {{ $claim->handover->dispute_reason }}</p>
                                <p class="mt-1"><strong>Tindak Lanjut Satpam:</strong> {{ $claim->handover->dispute_resolution_notes }} ({{ $claim->handover->dispute_resolved_at->translatedFormat('d M Y, H:i') }} WIB)</p>
                                <p class="mt-1 font-semibold">Silakan konfirmasi ulang apabila barang sudah Anda terima dengan baik.</p>
                            </div>
                        @endif
                    </div>
                @endif
            </section>
        </div>

        <aside class="space-y-6 lg:col-span-4">
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                <h3 class="text-base font-semibold text-slate-900">Tindakan</h3>

                @if ($claim->status->value === 'pending')
                    <p class="mt-2 text-sm text-slate-600">Klaim sedang diperiksa oleh Satpam.</p>
                    <form action="{{ route('user.claims.cancel', $claim) }}" method="POST" data-confirm="Batalkan pengajuan klaim ini?" class="mt-4">
                        @csrf
                        <button type="submit" class="w-full rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-100">
                            Batalkan Pengajuan Klaim
                        </button>
                    </form>
                @elseif ($claim->status->value === 'approved' && ! $claim->handover)
                    <p class="mt-2 text-sm text-slate-600">Silakan datang ke Pos Satpam sesuai informasi pengambilan dengan membawa kartu identitas.</p>
                @elseif ($claim->handover && ! $claim->handover->isConfirmed())
                    <p class="mt-2 text-sm text-slate-600">Satpam telah mencatat penyerahan barang. Silakan konfirmasi jika barang sudah Anda terima dengan baik.</p>
                    <form action="{{ route('user.claims.confirm', $claim) }}" method="POST" data-confirm="Konfirmasi penerimaan barang? Proses klaim akan dinyatakan selesai." class="mt-4">
                        @csrf
                        <button type="submit" class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                            Konfirmasi Barang Diterima
                        </button>
                    </form>

                    <form action="{{ route('user.claims.dispute', $claim) }}" method="POST" class="mt-5 space-y-2 border-t border-slate-100 pt-4">
                        @csrf
                        <label for="dispute_reason" class="block text-xs font-semibold text-slate-700">Ada kendala / belum menerima?</label>
                        <textarea id="dispute_reason" name="dispute_reason" rows="2" required placeholder="Jelaskan kendala serah terima..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-xs"></textarea>
                        <button type="submit" class="w-full rounded-lg border border-amber-300 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-800 hover:bg-amber-100">
                            Laporkan Kendala
                        </button>
                    </form>
                @elseif ($claim->status->value === 'completed')
                    <p class="mt-2 text-sm font-medium text-emerald-700">Klaim dan serah terima barang telah selesai.</p>
                @endif
            </section>
        </aside>
    </div>
@endsection
