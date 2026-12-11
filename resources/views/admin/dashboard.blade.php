@extends('layouts.app')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard Administrator')

@section('breadcrumbs')
    <x-breadcrumbs :items="[['label' => 'Dashboard Admin']]" />
@endsection

@section('content')
    <section class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Total Pengguna" :value="$stats['total_users']" hint="Akun role User" icon="users" tone="blue" :href="route('admin.users.index')" />
        <x-stat-card label="Total Satpam" :value="$stats['total_satpam']" hint="Petugas keamanan" icon="shield" tone="slate" :href="route('admin.satpam.index')" />
        <x-stat-card label="Menunggu Verifikasi" :value="$stats['pending_users']" hint="Pendaftaran akun baru" icon="clock" tone="amber" :href="route('admin.users.verifications')" />
        <x-stat-card label="Total Laporan" :value="$stats['total_items']" hint="{{ $stats['lost_items'] }} hilang • {{ $stats['found_items'] }} temuan" icon="clipboard" tone="blue" :href="route('admin.monitoring.items')" />
    </section>

    <section class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <x-stat-card label="Temuan Dikembalikan" :value="$stats['returned_found_items']" hint="Rasio kembali {{ $stats['found_return_rate'] }}% dari barang temuan" icon="check-circle" tone="emerald" :href="route('admin.monitoring.handovers')" />
        <x-stat-card label="Hilang Diselesaikan" :value="$stats['resolved_lost_items']" hint="{{ $stats['matched_resolved_lost_items'] }} via klaim • {{ $stats['self_resolved_lost_items'] }} mandiri" icon="search" tone="blue" :href="route('admin.monitoring.items', ['type' => 'lost'])" />
        <x-stat-card label="Klaim Selesai / Aktif" :value="$stats['completed_claims']" hint="{{ $stats['active_claims'] }} klaim sedang aktif" icon="handover" tone="emerald" :href="route('admin.monitoring.claims')" />
        <x-stat-card label="Sengketa Aktif" :value="$stats['disputed_handovers']" hint="Kendala serah terima belum selesai" icon="x-circle" tone="red" :href="route('admin.monitoring.handovers', ['status' => 'disputed'])" />
    </section>

    <div class="mt-8 grid gap-6 lg:grid-cols-12">
        {{-- 14-Day Report Trend (Real DB Data) --}}
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs lg:col-span-7">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-slate-900">Tren Laporan 14 Hari Terakhir</h2>
                    <p class="text-xs text-slate-500">Perbandingan laporan barang hilang dan barang temuan berdasarkan data aktual.</p>
                </div>
                <div class="flex items-center gap-3 text-xs">
                    <span class="inline-flex items-center gap-1.5 text-slate-600"><span class="h-2.5 w-2.5 rounded-xs bg-amber-500"></span>Hilang</span>
                    <span class="inline-flex items-center gap-1.5 text-slate-600"><span class="h-2.5 w-2.5 rounded-xs bg-blue-600"></span>Temuan</span>
                </div>
            </div>

            @php
                $maxDayCount = max(1, collect($trendDays)->max(fn ($d) => max($d['lost'], $d['found'])));
            @endphp

            <div class="mt-6 grid h-48 grid-cols-14 items-end gap-1.5 border-b border-slate-200 pb-2">
                @foreach ($trendDays as $day)
                    @php
                        $lostHeight = (int) round(($day['lost'] / $maxDayCount) * 100);
                        $foundHeight = (int) round(($day['found'] / $maxDayCount) * 100);
                    @endphp
                    <div class="flex h-full flex-col items-center justify-end gap-1" title="{{ $day['date'] }}: {{ $day['lost'] }} hilang, {{ $day['found'] }} temuan">
                        <div class="flex w-full flex-1 items-end justify-center gap-0.5">
                            <div class="w-2 rounded-t-xs bg-amber-500" style="height: {{ max(4, $lostHeight) }}%"></div>
                            <div class="w-2 rounded-t-xs bg-blue-600" style="height: {{ max(4, $foundHeight) }}%"></div>
                        </div>
                        <span class="text-[10px] text-slate-400">{{ \Illuminate\Support\Str::before($day['date'], ' ') }}</span>
                    </div>
                @endforeach
            </div>
        </section>

        {{-- Category Distribution --}}
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs lg:col-span-5">
            <h2 class="text-base font-semibold text-slate-900">Distribusi Kategori Barang</h2>
            <p class="text-xs text-slate-500">Jumlah laporan per kategori barang.</p>

            @php
                $maxCat = max(1, $categoryDistribution->max('items_count') ?? 1);
            @endphp

            <div class="mt-5 space-y-3">
                @foreach ($categoryDistribution as $cat)
                    <div>
                        <div class="flex justify-between text-xs">
                            <span class="font-medium text-slate-700">{{ $cat->name }}</span>
                            <span class="font-semibold text-slate-900">{{ $cat->items_count }}</span>
                        </div>
                        <div class="mt-1 h-2 w-full overflow-hidden rounded-full bg-slate-100">
                            <div class="h-full rounded-full bg-blue-600" style="width: {{ round(($cat->items_count / $maxCat) * 100) }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- Top Lost Locations (GIS Hotspot Stats) --}}
    <section class="mt-6 rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-slate-900">Statistik Lokasi Paling Sering Mengalami Kehilangan</h2>
                <p class="text-xs text-slate-500">
                    {{ $mappedItemsCount }} dari {{ $stats['total_items'] }} laporan telah memiliki titik koordinat peta.
                </p>
            </div>
            <a href="{{ route('admin.map.index') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-blue-700">
                <x-icon name="map-pin" class="h-4 w-4" />
                <span>Buka Peta &amp; Heatmap GIS</span>
            </a>
        </div>

        @php
            $maxLostLoc = max(1, $topLostLocations->max('lost_items_count') ?? 1);
        @endphp

        <div class="mt-5 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($topLostLocations as $locStat)
                <div class="rounded-lg border border-slate-200 bg-slate-50 p-4">
                    <div class="flex items-center justify-between gap-2">
                        <span class="truncate text-sm font-semibold text-slate-900">{{ $locStat['name'] }}</span>
                        <span class="shrink-0 rounded-full bg-red-100 px-2.5 py-0.5 text-xs font-bold text-red-700">
                            {{ $locStat['lost_items_count'] }} hilang
                        </span>
                    </div>
                    <div class="mt-2 h-2 w-full overflow-hidden rounded-full bg-slate-200">
                        <div class="h-full rounded-full bg-red-600" style="width: {{ round(($locStat['lost_items_count'] / $maxLostLoc) * 100) }}%"></div>
                    </div>
                    <div class="mt-2 flex items-center justify-between text-xs text-slate-500">
                        <span>Aktif dicari: {{ $locStat['active_lost_count'] }}</span>
                        <span>Temuan di area: {{ $locStat['found_items_count'] }}</span>
                    </div>
                </div>
            @empty
                <p class="col-span-full py-4 text-center text-sm text-slate-500">Belum ada data statistik lokasi.</p>
            @endforelse
        </div>
    </section>

    {{-- Recent Activity --}}
    <section class="mt-6 rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
            <h2 class="text-base font-semibold text-slate-900">Aktivitas Sistem Terbaru</h2>
            <a href="{{ route('admin.monitoring.logs') }}" class="text-xs font-semibold text-blue-600 hover:underline">Buka Audit Log &rarr;</a>
        </div>
        <div class="divide-y divide-slate-100 px-6">
            @forelse ($recentActivities as $log)
                <div class="flex flex-col justify-between gap-1 py-3.5 text-sm sm:flex-row sm:items-center">
                    <p class="text-slate-800">{{ $log->description }}</p>
                    <span class="shrink-0 text-xs text-slate-400">{{ $log->created_at->diffForHumans() }}</span>
                </div>
            @empty
                <p class="py-6 text-center text-sm text-slate-500">Belum ada aktivitas tercatat.</p>
            @endforelse
        </div>
    </section>
@endsection