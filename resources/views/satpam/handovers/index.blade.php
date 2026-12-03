@extends('layouts.app')

@section('title', 'Serah Terima Barang')
@section('page_title', 'Serah Terima & Riwayat Pengembalian')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Satpam', 'url' => route('satpam.dashboard')],
        ['label' => 'Serah Terima'],
    ]" />
@endsection

@section('content')
    {{-- Ready for Handover --}}
    <section class="mb-8">
        <h2 class="mb-4 text-lg font-semibold text-slate-900">Siap Diserahterimakan ({{ $readyClaims->count() }})</h2>
        @if ($readyClaims->isEmpty())
            <x-empty-state icon="handover" title="Tidak Ada Barang Menunggu Pengambilan" description="Barang dengan klaim disetujui akan muncul di sini untuk pencatatan serah terima." />
        @else
            <div class="space-y-4">
                @foreach ($readyClaims as $claim)
                    <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                        <div class="grid gap-4 lg:grid-cols-12">
                            <div class="lg:col-span-6">
                                <span class="font-mono text-xs font-bold text-blue-700">{{ $claim->item->inventory_code }}</span>
                                <h3 class="mt-1 text-base font-bold text-slate-900">{{ $claim->item->name }}</h3>
                                <p class="mt-1 text-xs text-slate-600">
                                    Penerima: <strong>{{ $claim->user->name }}</strong> ({{ $claim->user->student_number ?? $claim->user->email }})
                                </p>
                                <p class="mt-1 text-xs text-slate-500">Pos: {{ $claim->item->storageLocation?->name ?? '-' }}</p>
                            </div>
                            <form action="{{ route('satpam.handovers.store', $claim) }}" method="POST" data-confirm="Pastikan identitas penerima sudah diperiksa. Catat serah terima sekarang?" class="flex flex-col gap-3 sm:flex-row sm:items-end lg:col-span-6">
                                @csrf
                                <div class="flex-1">
                                    <label for="notes_{{ $claim->id }}" class="block text-xs font-semibold text-slate-700">Catatan Serah Terima (Opsional)</label>
                                    <input id="notes_{{ $claim->id }}" type="text" name="notes" placeholder="Contoh: KTM asli telah diperiksa dan sesuai" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                                </div>
                                <button type="submit" class="shrink-0 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                                    Catat Serah Terima
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    {{-- Handover History --}}
    <section>
        <h2 class="mb-4 text-lg font-semibold text-slate-900">Riwayat Serah Terima &amp; Status Konfirmasi</h2>
        @if ($handovers->isEmpty())
            <x-empty-state icon="clock" title="Belum Ada Riwayat Serah Terima" description="Catatan serah terima barang akan muncul di sini." />
        @else
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5">Barang</th>
                                <th class="px-5 py-3.5">Penerima</th>
                                <th class="px-5 py-3.5">Petugas &amp; Waktu</th>
                                <th class="px-5 py-3.5">Konfirmasi Pemilik</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($handovers as $handover)
                                <tr>
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-slate-900">{{ $handover->item->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $handover->item->inventory_code }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-xs">
                                        <p class="font-semibold text-slate-800">{{ $handover->recipient->name }}</p>
                                        <p class="text-slate-500">{{ $handover->recipient->email }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-xs text-slate-600">
                                        <p>{{ $handover->officer->name }}</p>
                                        <p>{{ $handover->handed_over_at->translatedFormat('d M Y, H:i') }} WIB</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        @if ($handover->isConfirmed())
                                            <x-badge variant="success">Dikonfirmasi ({{ $handover->recipient_confirmed_at->format('d/m H:i') }} WIB)</x-badge>
                                        @elseif ($handover->isDisputed())
                                            <x-badge variant="danger">Sengketa Aktif</x-badge>
                                            <p class="mt-1 text-xs text-red-700"><strong>Kendala:</strong> {{ $handover->dispute_reason }}</p>
                                            <form action="{{ route('satpam.handovers.resolve-dispute', $handover) }}" method="POST" class="mt-2 space-y-2">
                                                @csrf
                                                <textarea name="resolution_notes" rows="2" required placeholder="Catatan tindak lanjut penyelesaian..." class="w-full rounded-lg border border-slate-300 px-2.5 py-1.5 text-xs"></textarea>
                                                <button type="submit" class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-blue-700">
                                                    Tindak Lanjuti &amp; Minta Konfirmasi Ulang
                                                </button>
                                            </form>
                                        @elseif ($handover->isDisputeResolved())
                                            <x-badge variant="warning">Ditindaklanjuti — Menunggu Konfirmasi Ulang</x-badge>
                                            <p class="mt-1 text-xs text-slate-600"><strong>Tindak Lanjut:</strong> {{ $handover->dispute_resolution_notes }}</p>
                                        @else
                                            <x-badge variant="warning">Menunggu Konfirmasi Penerima</x-badge>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-6">{{ $handovers->links() }}</div>
        @endif
    </section>
@endsection
