@php
    $authUser = auth()->user();
    $layout = $authUser && $authUser->isActive() ? 'layouts.app' : 'layouts.public';
@endphp

@extends($layout)

@section('title', $item->name)
@section('page_title', 'Detail Barang')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Katalog Barang', 'url' => route('items.index')],
        ['label' => $item->name],
    ]" />
@endsection

@section('content')
    <div class="{{ $layout === 'layouts.public' ? 'mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8' : '' }}">
        <div class="mb-4">
            <a href="{{ route('items.index') }}" class="text-sm font-medium text-slate-600 hover:text-blue-600">&larr; Kembali ke Katalog</a>
        </div>

        <div class="grid gap-6 lg:grid-cols-12">
            {{-- Gallery & Core Details --}}
            <div class="space-y-6 lg:col-span-8">
                <section class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
                    @if ($item->images->isNotEmpty())
                        <div class="grid gap-2 bg-slate-100 p-2 {{ $item->images->count() > 1 ? 'sm:grid-cols-2' : '' }}">
                            @foreach ($item->images as $image)
                                <img
                                    src="{{ Storage::disk('public')->url($image->image_path) }}"
                                    alt="Foto {{ $item->name }}"
                                    class="max-h-80 w-full rounded-lg object-cover"
                                >
                            @endforeach
                        </div>
                    @else
                        <div class="flex h-56 flex-col items-center justify-center gap-2 bg-slate-100 text-slate-400">
                            <x-icon name="photo" class="h-12 w-12" />
                            <span class="text-sm font-medium">Tidak ada foto terlampir</span>
                        </div>
                    @endif

                    <div class="p-6">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-badge :variant="$item->type->badgeVariant()">{{ $item->type->label() }}</x-badge>
                            <x-badge :variant="$item->verification_status->badgeVariant()">{{ $item->verification_status->label() }}</x-badge>
                            <x-badge :variant="$item->lifecycle_status->badgeVariant()">{{ $item->lifecycle_status->label() }}</x-badge>
                            @if ($item->inventory_code)
                                <x-badge variant="navy">Kode: {{ $item->inventory_code }}</x-badge>
                            @endif
                        </div>

                        <h2 class="mt-4 text-2xl font-bold text-slate-900">{{ $item->name }}</h2>

                        <dl class="mt-5 grid gap-4 border-y border-slate-100 py-4 text-sm sm:grid-cols-2">
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kategori</dt>
                                <dd class="mt-1 font-medium text-slate-900">{{ $item->category->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $item->isLost() ? 'Lokasi Terakhir' : 'Lokasi Ditemukan' }}</dt>
                                <dd class="mt-1 font-medium text-slate-900">{{ $item->location->name }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $item->isLost() ? 'Tanggal Kehilangan' : 'Tanggal Ditemukan' }}</dt>
                                <dd class="mt-1 font-medium text-slate-900">{{ $item->event_date->translatedFormat('d F Y') }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Pelapor</dt>
                                <dd class="mt-1 font-medium text-slate-900">{{ $item->user->name }}</dd>
                            </div>
                            @if ($item->storageLocation)
                                <div class="sm:col-span-2">
                                    <dt class="text-xs font-semibold uppercase tracking-wider text-slate-500">Lokasi Penyimpanan Pos Satpam</dt>
                                    <dd class="mt-1 font-medium text-blue-700">{{ $item->storageLocation->name }}</dd>
                                </div>
                            @endif
                        </dl>

                        <div class="mt-5">
                            <h3 class="text-sm font-semibold text-slate-900">Deskripsi Publik</h3>
                            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-slate-700">{{ $item->description }}</p>
                        </div>

                        @if ($canViewSecret && $item->secret_details)
                            <div class="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-4">
                                <h3 class="text-xs font-bold uppercase tracking-wider text-amber-800">Ciri Rahasia (Hanya Pelapor &amp; Petugas)</h3>
                                <p class="mt-1 text-sm text-amber-900">{{ $item->secret_details }}</p>
                            </div>
                        @endif

                        @if ($canViewSecret && $item->rejection_reason)
                            <div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4">
                                <h3 class="text-xs font-bold uppercase tracking-wider text-red-800">Alasan Penolakan Laporan</h3>
                                <p class="mt-1 text-sm text-red-900">{{ $item->rejection_reason }}</p>
                            </div>
                        @endif
                    </div>
                </section>

                <x-map-readonly :item="$item" title="Lokasi Kejadian pada Peta" />

                @if ($claimsForViewer->isNotEmpty())
                    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                        <h3 class="text-base font-semibold text-slate-900">Daftar Pengajuan Klaim ({{ $claimsForViewer->count() }})</h3>
                        <div class="mt-4 space-y-3">
                            @foreach ($claimsForViewer as $claim)
                                <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                                    <div class="flex flex-wrap items-center justify-between gap-2">
                                        <div>
                                            <p class="text-sm font-semibold text-slate-900">{{ $claim->user->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $claim->user->email }}</p>
                                        </div>
                                        <x-badge :variant="$claim->status->badgeVariant()">{{ $claim->status->label() }}</x-badge>
                                    </div>
                                    <p class="mt-2 text-sm text-slate-700">{{ $claim->ownership_description }}</p>
                                    @if ($authUser?->isSatpam())
                                        <a href="{{ route('satpam.claims.show', $claim) }}" class="mt-3 inline-block text-xs font-semibold text-blue-600 hover:underline">
                                            Periksa Klaim &rarr;
                                        </a>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>

            {{-- Action Panel & Status Timeline --}}
            <aside class="space-y-6 lg:col-span-4">
                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                    <h3 class="text-base font-semibold text-slate-900">Tindakan &amp; Proses</h3>

                    @if (! $authUser)
                        <p class="mt-2 text-sm text-slate-600">Masuk ke akun Anda untuk mengajukan klaim kepemilikan atau melaporkan barang.</p>
                        <a href="{{ route('login') }}" class="mt-4 inline-flex w-full items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                            Masuk untuk Melanjutkan
                        </a>
                    @elseif ($authUser->isUser())
                        @if ($authUser->can('create', [\App\Models\Claim::class, $item]) && (! $myActiveClaim || ! in_array($myActiveClaim->status->value, ['pending', 'approved'], true)))
                            <p class="mt-2 text-sm text-slate-600">Barang temuan ini tersimpan di Pos Satpam dan tersedia untuk diklaim oleh pemilik sah.</p>
                            <a href="{{ route('user.claims.create', $item) }}" class="mt-4 inline-flex w-full items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                                Ajukan Klaim Kepemilikan
                            </a>
                        @elseif ($myActiveClaim)
                            <div class="mt-3 rounded-lg border border-blue-200 bg-blue-50 p-3.5 text-sm text-blue-900">
                                <p class="font-semibold">Status Klaim Anda: {{ $myActiveClaim->status->label() }}</p>
                                <a href="{{ route('user.claims.show', $myActiveClaim) }}" class="mt-2 inline-block text-xs font-semibold text-blue-700 underline">
                                    Lihat Detail Klaim &rarr;
                                </a>
                            </div>
                        @elseif ($unavailableReason)
                            <div class="mt-3 rounded-lg border border-slate-200 bg-slate-50 p-3.5 text-sm text-slate-700">
                                {{ $unavailableReason }}
                            </div>
                        @endif

                        @if ($item->user_id === $authUser->id)
                            <div class="mt-4 space-y-2 border-t border-slate-100 pt-4">
                                @can('update', $item)
                                    <a href="{{ route('user.reports.edit', $item) }}" class="inline-flex w-full items-center justify-center rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                                        Edit Laporan
                                    </a>
                                @endcan

                                @if ($item->isLost() && $item->verification_status->value === 'approved' && $item->lifecycle_status->value === 'searching')
                                    <form action="{{ route('user.reports.resolve', $item) }}" method="POST" data-confirm="Tandai barang ini sudah ditemukan secara mandiri?">
                                        @csrf
                                        <button type="submit" class="w-full rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white hover:bg-emerald-700">
                                            Tandai Ditemukan Mandiri
                                        </button>
                                    </form>
                                @endif

                                @can('cancel', $item)
                                    <form action="{{ route('user.reports.cancel', $item) }}" method="POST" data-confirm="Yakin ingin membatalkan laporan ini?">
                                        @csrf
                                        <button type="submit" class="w-full rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-100">
                                            Batalkan Laporan
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        @endif
                    @elseif ($authUser->isSatpam())
                        <div class="mt-3 space-y-2">
                            @can('verify', $item)
                                <a href="{{ route('satpam.verifications.show', $item) }}" class="inline-flex w-full items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                                    Verifikasi Laporan Ini
                                </a>
                            @endcan
                            @can('receive', $item)
                                <a href="{{ route('satpam.storage.awaiting') }}" class="inline-flex w-full items-center justify-center rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                                    Catat Penerimaan Fisik
                                </a>
                            @endcan
                        </div>
                    @elseif ($authUser->isAdmin())
                        <p class="mt-2 text-sm text-slate-600">Anda masuk sebagai Administrator (mode monitoring).</p>
                    @endif
                </section>

                <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
                    <h3 class="text-base font-semibold text-slate-900">Linimasa Status</h3>
                    <ol class="mt-4 space-y-4 border-l-2 border-slate-200 pl-4 text-sm">
                        <li>
                            <p class="font-semibold text-slate-900">Laporan Dibuat</p>
                            <p class="text-xs text-slate-500">{{ $item->created_at->translatedFormat('d M Y, H:i') }}</p>
                        </li>
                        @if ($item->verified_at)
                            <li>
                                <p class="font-semibold text-slate-900">Verifikasi Satpam ({{ $item->verification_status->label() }})</p>
                                <p class="text-xs text-slate-500">{{ $item->verified_at->translatedFormat('d M Y, H:i') }} oleh {{ $item->verifier?->name ?? 'Satpam' }}</p>
                            </li>
                        @endif
                        @if ($item->received_at)
                            <li>
                                <p class="font-semibold text-slate-900">Diterima di Pos Satpam</p>
                                <p class="text-xs text-slate-500">{{ $item->received_at->translatedFormat('d M Y, H:i') }} oleh {{ $item->receiver?->name ?? 'Satpam' }}</p>
                            </li>
                        @endif
                        @if ($item->handover)
                            <li>
                                <p class="font-semibold text-slate-900">Serah Terima Dicatat</p>
                                <p class="text-xs text-slate-500">{{ $item->handover->handed_over_at->translatedFormat('d M Y, H:i') }}</p>
                            </li>
                            @if ($item->handover->recipient_confirmed_at)
                                <li>
                                    <p class="font-semibold text-emerald-700">Dikonfirmasi Pemilik</p>
                                    <p class="text-xs text-slate-500">{{ $item->handover->recipient_confirmed_at->translatedFormat('d M Y, H:i') }}</p>
                                </li>
                            @endif
                        @endif
                    </ol>
                </section>
            </aside>
        </div>
    </div>
@endsection

@if ($item->hasCoordinates())
    @push('scripts')
        @vite(['resources/js/gis.js'])
    @endpush
@endif
