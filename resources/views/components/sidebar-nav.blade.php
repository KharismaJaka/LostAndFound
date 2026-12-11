@php
    $user = auth()->user();

    $links = [];
    if ($user?->isUser()) {
        $links = [
            ['label' => 'Dashboard', 'route' => 'user.dashboard', 'active' => 'user.dashboard', 'icon' => 'home'],
            ['label' => 'Cari Barang', 'route' => 'items.index', 'active' => 'items.*', 'icon' => 'search'],
            ['label' => 'Peta Sebaran', 'route' => 'map.index', 'active' => 'map.*', 'icon' => 'map-pin'],
            ['label' => 'Lapor Kehilangan', 'url' => route('user.reports.create', ['type' => 'lost']), 'active' => request()->fullUrlIs(route('user.reports.create', ['type' => 'lost'])), 'icon' => 'plus-circle'],
            ['label' => 'Lapor Penemuan', 'url' => route('user.reports.create', ['type' => 'found']), 'active' => request()->fullUrlIs(route('user.reports.create', ['type' => 'found'])), 'icon' => 'plus-circle'],
            ['label' => 'Laporan Saya', 'route' => 'user.reports.index', 'active' => 'user.reports.index', 'icon' => 'clipboard'],
            ['label' => 'Klaim Saya', 'route' => 'user.claims.index', 'active' => 'user.claims.*', 'icon' => 'check-circle'],
            ['label' => 'Notifikasi', 'route' => 'notifications.index', 'active' => 'notifications.*', 'icon' => 'bell'],
            ['label' => 'Profil', 'route' => 'profile.edit', 'active' => 'profile.*', 'icon' => 'user'],
        ];
    } elseif ($user?->isSatpam()) {
        $links = [
            ['label' => 'Dashboard', 'route' => 'satpam.dashboard', 'active' => 'satpam.dashboard', 'icon' => 'home'],
            ['label' => 'Verifikasi Laporan', 'route' => 'satpam.verifications.index', 'active' => 'satpam.verifications.*', 'icon' => 'shield'],
            ['label' => 'Penerimaan Barang', 'route' => 'satpam.storage.awaiting', 'active' => 'satpam.storage.awaiting', 'icon' => 'archive'],
            ['label' => 'Penyimpanan Barang', 'route' => 'satpam.storage.index', 'active' => 'satpam.storage.index', 'icon' => 'clipboard'],
            ['label' => 'Catat Temuan Langsung', 'route' => 'satpam.storage.create-found', 'active' => 'satpam.storage.create-found', 'icon' => 'plus-circle'],
            ['label' => 'Verifikasi Klaim', 'route' => 'satpam.claims.index', 'active' => 'satpam.claims.*', 'icon' => 'check-circle'],
            ['label' => 'Serah Terima', 'route' => 'satpam.handovers.index', 'active' => 'satpam.handovers.*', 'icon' => 'handover'],
            ['label' => 'Riwayat Aktivitas', 'route' => 'satpam.activities.index', 'active' => 'satpam.activities.*', 'icon' => 'clock'],
            ['label' => 'Katalog Publik', 'route' => 'items.index', 'active' => 'items.*', 'icon' => 'search'],
            ['label' => 'Peta Sebaran', 'route' => 'map.index', 'active' => 'map.*', 'icon' => 'map-pin'],
            ['label' => 'Notifikasi', 'route' => 'notifications.index', 'active' => 'notifications.*', 'icon' => 'bell'],
            ['label' => 'Profil', 'route' => 'profile.edit', 'active' => 'profile.*', 'icon' => 'user'],
        ];
    } elseif ($user?->isAdmin()) {
        $links = [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'home'],
            ['label' => 'Verifikasi Pengguna', 'route' => 'admin.users.verifications', 'active' => 'admin.users.verifications', 'icon' => 'check-circle'],
            ['label' => 'Manajemen Pengguna', 'route' => 'admin.users.index', 'active' => 'admin.users.index', 'icon' => 'users'],
            ['label' => 'Manajemen Satpam', 'route' => 'admin.satpam.index', 'active' => 'admin.satpam.*', 'icon' => 'shield'],
            ['label' => 'Kategori Barang', 'route' => 'admin.categories.index', 'active' => 'admin.categories.*', 'icon' => 'tag'],
            ['label' => 'Lokasi Kampus', 'route' => 'admin.locations.index', 'active' => 'admin.locations.*', 'icon' => 'map-pin'],
            ['label' => 'Lokasi Penyimpanan', 'route' => 'admin.storage-locations.index', 'active' => 'admin.storage-locations.*', 'icon' => 'archive'],
            ['label' => 'Peta & Heatmap GIS', 'route' => 'admin.map.index', 'active' => 'admin.map.*', 'icon' => 'map-pin'],
            ['label' => 'Monitoring Laporan', 'route' => 'admin.monitoring.items', 'active' => 'admin.monitoring.items', 'icon' => 'clipboard'],
            ['label' => 'Monitoring Klaim', 'route' => 'admin.monitoring.claims', 'active' => 'admin.monitoring.claims', 'icon' => 'check-circle'],
            ['label' => 'Monitoring Serah Terima', 'route' => 'admin.monitoring.handovers', 'active' => 'admin.monitoring.handovers', 'icon' => 'handover'],
            ['label' => 'Audit Log', 'route' => 'admin.monitoring.logs', 'active' => 'admin.monitoring.logs', 'icon' => 'document'],
            ['label' => 'Rekapitulasi', 'route' => 'admin.monitoring.reports', 'active' => 'admin.monitoring.reports', 'icon' => 'chart'],
            ['label' => 'Notifikasi', 'route' => 'notifications.index', 'active' => 'notifications.*', 'icon' => 'bell'],
            ['label' => 'Profil', 'route' => 'profile.edit', 'active' => 'profile.*', 'icon' => 'user'],
        ];
    }
@endphp

<nav class="flex-1 space-y-1 overflow-y-auto px-3 py-4" aria-label="Navigasi utama">
    @foreach ($links as $item)
        @php
            $href = $item['url'] ?? route($item['route']);
            $isActive = is_bool($item['active']) ? $item['active'] : request()->routeIs($item['active']);
        @endphp
        <a
            href="{{ $href }}"
            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition {{ $isActive ? 'bg-blue-600 text-white shadow-xs' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}"
        >
            <x-icon :name="$item['icon']" class="h-5 w-5 shrink-0" />
            <span data-sidebar-text class="truncate">{{ $item['label'] }}</span>
        </a>
    @endforeach
</nav>
