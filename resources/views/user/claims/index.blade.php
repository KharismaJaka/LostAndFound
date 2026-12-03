@extends('layouts.app')

@section('title', 'Klaim Saya')
@section('page_title', 'Riwayat Pengajuan Klaim')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard', 'url' => route('user.dashboard')],
        ['label' => 'Klaim Saya'],
    ]" />
@endsection

@section('content')
    @if ($claims->isEmpty())
        <x-empty-state title="Belum Ada Pengajuan Klaim" description="Anda dapat mengajukan klaim pada barang temuan yang tersimpan di Pos Satpam melalui katalog barang.">
            <a href="{{ route('items.index', ['type' => 'found']) }}" class="inline-flex rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                Cari Barang Temuan
            </a>
        </x-empty-state>
    @else
        <div class="space-y-4">
            @foreach ($claims as $claim)
                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <a href="{{ route('user.claims.show', $claim) }}" class="text-base font-bold text-slate-900 hover:text-blue-600">
                                {{ $claim->item->name }}
                            </a>
                            <p class="mt-1 text-xs text-slate-500">
                                {{ $claim->item->category->name }} &bull; Kode: {{ $claim->item->inventory_code ?? '-' }} &bull; Diajukan {{ $claim->created_at->translatedFormat('d M Y, H:i') }}
                            </p>
                        </div>
                        <x-badge :variant="$claim->status->badgeVariant()">{{ $claim->status->label() }}</x-badge>
                    </div>

                    <p class="mt-3 text-sm text-slate-700">{{ $claim->ownership_description }}</p>

                    @if ($claim->pickup_information && $claim->status->value === 'approved')
                        <div class="mt-3 rounded-lg border border-blue-200 bg-blue-50 p-3 text-xs text-blue-900">
                            <strong>Info Pengambilan:</strong> {{ $claim->pickup_information }}
                        </div>
                    @endif

                    @if ($claim->rejection_reason && $claim->status->value === 'rejected')
                        <div class="mt-3 rounded-lg border border-red-200 bg-red-50 p-3 text-xs text-red-900">
                            <strong>Alasan Penolakan:</strong> {{ $claim->rejection_reason }}
                        </div>
                    @endif

                    <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-3">
                        <a href="{{ route('user.claims.show', $claim) }}" class="text-xs font-semibold text-blue-600 hover:underline">
                            Lihat Detail &amp; Linimasa &rarr;
                        </a>

                        @if ($claim->handover && ! $claim->handover->isConfirmed())
                            <form action="{{ route('user.claims.confirm', $claim) }}" method="POST" data-confirm="Konfirmasi bahwa barang sudah Anda terima secara langsung?">
                                @csrf
                                <button type="submit" class="rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-emerald-700">
                                    Konfirmasi Barang Diterima
                                </button>
                            </form>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $claims->links() }}
        </div>
    @endif
@endsection
