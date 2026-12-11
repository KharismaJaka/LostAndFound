@props([
    'item',
    'title' => 'Lokasi Kejadian pada Peta',
    'compareItem' => null,
])

<div class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
    <div class="flex flex-wrap items-center justify-between gap-2">
        <h3 class="text-sm font-semibold text-slate-900">{{ $title }}</h3>
        @if ($item->hasCoordinates())
            <span class="rounded-md bg-slate-100 px-2.5 py-0.5 font-mono text-xs text-slate-700">
                {{ $item->formattedCoordinates() }}
            </span>
        @endif
    </div>

    @if ($item->location_detail)
        <p class="mt-2 text-xs text-slate-600">
            <span class="font-semibold text-slate-700">Detail Lokasi:</span> {{ $item->location_detail }}
        </p>
    @endif

    @if ($item->hasCoordinates())
        @php
            $hasCompare = $compareItem && $compareItem->hasCoordinates();
            $distance = $hasCompare ? $item->distanceToMeters((float) $compareItem->latitude, (float) $compareItem->longitude) : null;
        @endphp

        @if ($hasCompare && $distance !== null)
            <div class="mt-2 rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs text-blue-800">
                Jarak antara lokasi penemuan dan laporan kehilangan tertaut: <strong>~{{ number_format($distance, 1) }} meter</strong>.
            </div>
        @endif

        <div
            data-map-readonly
            data-lat="{{ number_format((float) $item->latitude, 6, '.', '') }}"
            data-lng="{{ number_format((float) $item->longitude, 6, '.', '') }}"
            data-type="{{ $item->type->value }}"
            data-label="{{ $item->type->label() }}: {{ $item->name }}"
            data-detail="{{ $item->location_detail ?? $item->location?->name }}"
            @if ($hasCompare)
                data-compare-lat="{{ number_format((float) $compareItem->latitude, 6, '.', '') }}"
                data-compare-lng="{{ number_format((float) $compareItem->longitude, 6, '.', '') }}"
                data-compare-type="{{ $compareItem->type->value }}"
                data-compare-label="{{ $compareItem->type->label() }}: {{ $compareItem->name }}"
                data-compare-detail="{{ $compareItem->location_detail ?? $compareItem->location?->name }}"
            @endif
            class="mt-3"
        >
            <div
                data-tile-warning
                class="mb-2 hidden rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800"
            >
                Sebagian citra peta gagal dimuat. Koordinat tetap tercatat: {{ $item->formattedCoordinates() }}.
            </div>

            <div data-map-canvas class="relative z-0 isolate h-64 w-full overflow-hidden rounded-xl border border-slate-200 bg-slate-100"></div>
        </div>
    @else
        <div class="mt-3 rounded-lg border border-dashed border-slate-300 bg-slate-50 px-4 py-5 text-center text-xs text-slate-600">
            Laporan ini belum memiliki titik koordinat peta (laporan lama sebelum integrasi WebGIS). Area administratif tercatat di <strong>{{ $item->location?->name ?? '-' }}</strong>.
        </div>
    @endif
</div>
