@extends('layouts.app')

@section('title', 'Dashboard Pengguna')
@section('page_title', 'Dashboard Pengguna')

@section('breadcrumbs')
    <x-breadcrumbs :items="[['label' => 'Dashboard']]" />
@endsection

@section('content')
    {{-- Greeting & Primary CTAs --}}
    <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
        <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-center">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-blue-600">Portal Warga Kampus</p>
                <h2 class="mt-1 text-2xl font-bold text-slate-900">Halo, {{ auth()->user()->name }}</h2>
                <p class="mt-1 text-sm text-slate-600">
                    Laporkan barang yang hilang, bantu kembalikan barang temuan ke Pos Satpam, dan pantau pengajuan klaim Anda.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('user.reports.create', ['type' => 'lost']) }}" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    <x-icon name="plus-circle" class="h-4 w-4" />
                    <span>Lapor Kehilangan</span>
                </a>
                <a href="{{ route('user.reports.create', ['type' => 'found']) }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-800 hover:border-blue-600 hover:text-blue-600">
                    <x-icon name="archive" class="h-4 w-4" />
                    <span>Lapor Penemuan</span>
                </a>
            </div>
        </div>

        <form action="{{ route('items.index') }}" method="GET" class="mt-5 flex flex-col gap-2.5 border-t border-slate-100 pt-5 sm:flex-row">
            <label for="user-dash-search" class="sr-only">Cari barang di katalog</label>
            <input
                id="user-dash-search"
                type="text"
                name="q"
                placeholder="Cari barang temuan atau laporan kehilangan..."
                class="flex-1 rounded-lg border border-slate-300 px-3.5 py-2 text-sm"
            >
            <button type="submit" class="rounded-lg bg-slate-900 px-5 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                Cari Barang
            </button>
        </form>
    </section>

    {{-- Personal Summary --}}
    <section class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Laporan Saya" :value="$myReportsCount" hint="Total laporan dibuat" icon="clipboard" tone="blue" :href="route('user.reports.index')" />
        <x-stat-card label="Kehilangan Aktif" :value="$myActiveLostCount" hint="Sedang dalam pencarian" icon="search" tone="amber" :href="route('user.reports.index', ['type' => 'lost'])" />
        <x-stat-card label="Klaim Saya" :value="$myClaimsCount" hint="Riwayat pengajuan klaim" icon="check-circle" tone="emerald" :href="route('user.claims.index')" />
        <x-stat-card label="Klaim Diproses" :value="$processingClaimsCount" hint="Menunggu atau siap diambil" icon="clock" tone="slate" :href="route('user.claims.index')" />
    </section>

    {{-- Relevant Found Items --}}
    <section class="mt-8">
        <div class="mb-4 flex items-center justify-between">
            <div>
                <h3 class="text-lg font-semibold text-slate-900">Rekomendasi Barang Temuan</h3>
                <p class="text-sm text-slate-500">Barang temuan yang cocok dengan kategori/lokasi laporan kehilangan Anda atau temuan terbaru di Pos Satpam.</p>
            </div>
            <a href="{{ route('items.index', ['type' => 'found']) }}" class="text-sm font-semibold text-blue-600 hover:underline">Lihat semua &rarr;</a>
        </div>

        @if ($recommendedFoundItems->isEmpty())
            <x-empty-state title="Belum Ada Barang Temuan Tersedia" description="Barang temuan yang telah disimpan di Pos Satpam akan ditampilkan di sini." />
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($recommendedFoundItems as $item)
                    <x-item-card :item="$item" />
                @endforeach
            </div>
        @endif
    </section>

    {{-- Claims in Progress, Recent Reports & Notifications --}}
    <section class="mt-8 grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-semibold text-slate-900">Laporan Terbaru Saya</h3>
                <a href="{{ route('user.reports.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Semua</a>
            </div>
            <div class="mt-4 space-y-3">
                @forelse ($recentReports as $report)
                    <a href="{{ route('items.show', $report) }}" class="block rounded-lg border border-slate-100 bg-slate-50 p-3 hover:border-blue-300">
                        <div class="flex items-center justify-between gap-2">
                            <span class="truncate text-sm font-semibold text-slate-900">{{ $report->name }}</span>
                            <x-badge :variant="$report->type->badgeVariant()">{{ $report->type->label() }}</x-badge>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">{{ $report->verification_status->label() }} &bull; {{ $report->lifecycle_status->label() }}</p>
                    </a>
                @empty
                    <p class="text-sm text-slate-500">Anda belum membuat laporan barang.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-semibold text-slate-900">Klaim Terakhir</h3>
                <a href="{{ route('user.claims.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Semua</a>
            </div>
            <div class="mt-4 space-y-3">
                @forelse ($recentClaims as $claim)
                    <a href="{{ route('user.claims.show', $claim) }}" class="block rounded-lg border border-slate-100 bg-slate-50 p-3 hover:border-blue-300">
                        <div class="flex items-center justify-between gap-2">
                            <span class="truncate text-sm font-semibold text-slate-900">{{ $claim->item->name }}</span>
                            <x-badge :variant="$claim->status->badgeVariant()">{{ $claim->status->label() }}</x-badge>
                        </div>
                        <p class="mt-1 text-xs text-slate-500">{{ $claim->created_at->diffForHumans() }}</p>
                    </a>
                @empty
                    <p class="text-sm text-slate-500">Belum ada pengajuan klaim.</p>
                @endforelse
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
            <div class="flex items-center justify-between">
                <h3 class="text-base font-semibold text-slate-900">Notifikasi &amp; Aktivitas</h3>
                <a href="{{ route('notifications.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Semua</a>
            </div>
            <div class="mt-4 space-y-3">
                @forelse ($notifications as $notif)
                    <div class="rounded-lg border border-slate-100 p-3 {{ $notif->read_at === null ? 'bg-blue-50/50 border-blue-200' : 'bg-slate-50' }}">
                        <p class="text-xs font-semibold text-slate-900">{{ $notif->data['title'] ?? 'Info' }}</p>
                        <p class="mt-0.5 line-clamp-2 text-xs text-slate-600">{{ $notif->data['message'] ?? '' }}</p>
                    </div>
                @empty
                    @forelse ($recentActivities as $act)
                        <div class="rounded-lg border border-slate-100 bg-slate-50 p-3">
                            <p class="text-xs text-slate-700">{{ $act->description }}</p>
                            <p class="mt-0.5 text-[11px] text-slate-400">{{ $act->created_at->diffForHumans() }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-slate-500">Belum ada notifikasi atau aktivitas.</p>
                    @endforelse
                @endforelse
            </div>
        </div>
    </section>
@endsection
