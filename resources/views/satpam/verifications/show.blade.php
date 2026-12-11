@extends('layouts.app')

@section('title', 'Periksa Laporan: ' . $item->name)
@section('page_title', 'Pemeriksaan Laporan Barang')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Satpam', 'url' => route('satpam.dashboard')],
        ['label' => 'Verifikasi Laporan', 'url' => route('satpam.verifications.index')],
        ['label' => $item->name],
    ]" />
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <div class="space-y-6 lg:col-span-7">
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                <div class="flex flex-wrap items-center gap-2">
                    <x-badge :variant="$item->type->badgeVariant()">{{ $item->type->label() }}</x-badge>
                    <x-badge :variant="$item->verification_status->badgeVariant()">{{ $item->verification_status->label() }}</x-badge>
                    <x-badge :variant="$item->lifecycle_status->badgeVariant()">{{ $item->lifecycle_status->label() }}</x-badge>
                </div>

                <h2 class="mt-3 text-2xl font-bold text-slate-900">{{ $item->name }}</h2>

                @if ($item->images->isNotEmpty())
                    <div class="mt-4 grid gap-2 sm:grid-cols-2">
                        @foreach ($item->images as $image)
                            <img src="{{ Storage::disk('public')->url($image->image_path) }}" alt="Foto {{ $item->name }}" class="h-44 w-full rounded-lg border border-slate-200 object-cover">
                        @endforeach
                    </div>
                @endif

                <dl class="mt-5 grid gap-4 border-y border-slate-100 py-4 text-sm sm:grid-cols-2">
                    <div>
                        <dt class="text-xs font-semibold uppercase text-slate-500">Pelapor</dt>
                        <dd class="mt-1 font-medium text-slate-900">{{ $item->user->name }} ({{ $item->user->student_number ?? '-' }})</dd>
                        <dd class="text-xs text-slate-500">{{ $item->user->email }} &bull; {{ $item->user->phone ?? '-' }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-semibold uppercase text-slate-500">Kategori &amp; Lokasi</dt>
                        <dd class="mt-1 font-medium text-slate-900">{{ $item->category->name }} &bull; {{ $item->location->name }}</dd>
                        <dd class="text-xs text-slate-500">Tanggal Kejadian: {{ $item->event_date->translatedFormat('d F Y') }}</dd>
                    </div>
                </dl>

                <div class="mt-4">
                    <h3 class="text-sm font-semibold text-slate-900">Deskripsi Publik</h3>
                    <p class="mt-1 text-sm text-slate-700">{{ $item->description }}</p>
                </div>

                @if ($item->secret_details)
                    <div class="mt-4 rounded-lg border border-amber-200 bg-amber-50 p-4">
                        <h3 class="text-xs font-bold uppercase text-amber-800">Ciri Khusus / Rahasia</h3>
                        <p class="mt-1 text-sm text-amber-900">{{ $item->secret_details }}</p>
                    </div>
                @endif
            </section>

            <x-map-readonly :item="$item" title="Titik Lokasi Laporan pada Peta" />
        </div>

        <aside class="space-y-6 lg:col-span-5">
            <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                <h3 class="text-base font-semibold text-slate-900">Keputusan Verifikasi</h3>

                @if ($item->isCancelled())
                    <div class="mt-3 rounded-lg border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700">
                        <p class="font-semibold text-slate-900">Laporan Dibatalkan</p>
                        <p class="mt-1">Laporan ini telah dibatalkan oleh pelapor sehingga tidak dapat diverifikasi atau diproses lebih lanjut.</p>
                    </div>
                @elseif ($item->verification_status->value === 'pending')
                    <form action="{{ route('satpam.verifications.verify', $item) }}" method="POST" data-confirm="Setujui laporan ini?" class="mt-4">
                        @csrf
                        <input type="hidden" name="decision" value="approve">
                        <button type="submit" class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-emerald-700">
                            Setujui Laporan
                        </button>
                    </form>

                    <form action="{{ route('satpam.verifications.verify', $item) }}" method="POST" data-confirm="Tolak laporan ini?" class="mt-5 space-y-3 border-t border-slate-100 pt-5">
                        @csrf
                        <input type="hidden" name="decision" value="reject">
                        <div>
                            <label for="rejection_reason" class="block text-sm font-medium text-slate-700">Alasan Penolakan <span class="text-red-600">*</span></label>
                            <textarea
                                id="rejection_reason"
                                name="rejection_reason"
                                rows="3"
                                required
                                placeholder="Tuliskan alasan penolakan yang jelas bagi pelapor..."
                                class="mt-1.5 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"
                            >{{ old('rejection_reason') }}</textarea>
                        </div>
                        <button type="submit" class="w-full rounded-lg border border-red-200 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-700 hover:bg-red-100">
                            Tolak Laporan
                        </button>
                    </form>
                @else
                    <div class="mt-3 rounded-lg border border-slate-200 bg-slate-50 p-4 text-sm text-slate-700">
                        <p><strong>Status:</strong> {{ $item->verification_status->label() }}</p>
                        <p class="mt-1"><strong>Pemeriksa:</strong> {{ $item->verifier?->name ?? '-' }}</p>
                        @if ($item->rejection_reason)
                            <p class="mt-1 text-red-700"><strong>Alasan:</strong> {{ $item->rejection_reason }}</p>
                        @endif
                    </div>
                @endif
            </section>
        </aside>
    </div>
@endsection

@if ($item->hasCoordinates())
    @push('scripts')
        @vite(['resources/js/gis.js'])
    @endpush
@endif
