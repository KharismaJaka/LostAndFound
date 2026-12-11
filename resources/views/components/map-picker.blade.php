@props([
    'latitude' => null,
    'longitude' => null,
    'locationDetail' => null,
    'required' => true,
])

@php
    $latVal = old('latitude', $latitude !== null ? number_format((float) $latitude, 6, '.', '') : '');
    $lngVal = old('longitude', $longitude !== null ? number_format((float) $longitude, 6, '.', '') : '');
    $detailVal = old('location_detail', $locationDetail);
    $hasInitialCoords = $latVal !== '' && $lngVal !== '';
@endphp

<div data-map-picker class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
    <div class="flex flex-wrap items-start justify-between gap-2">
        <div>
            <p class="text-sm font-semibold text-slate-900">
                Titik Koordinat Lokasi Kejadian
                @if ($required)
                    <span class="text-red-600">*</span>
                @endif
            </p>
            <p class="mt-0.5 text-xs text-slate-600">
                Klik langsung pada titik mana saja di peta atau geser marker untuk menentukan lokasi secara bebas. Gunakan tombol layer di kanan atas peta untuk beralih antara Peta Jalan dan Citra Satelit.
            </p>
        </div>
        <span
            data-coords-display
            class="inline-flex items-center rounded-md border border-slate-200 bg-white px-2.5 py-1 font-mono text-xs font-medium text-slate-700"
        >
            {{ $hasInitialCoords ? "{$latVal}, {$lngVal}" : 'Belum dipilih' }}
        </span>
    </div>

    <div class="mt-3 flex flex-wrap items-center gap-2">
        <button
            type="button"
            data-geo-btn
            class="inline-flex items-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 transition hover:bg-blue-100"
        >
            <x-icon name="map-pin" class="h-4 w-4" />
            <span>Gunakan Lokasi Saya</span>
        </button>

        <button
            type="button"
            data-reset-btn
            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 transition hover:bg-slate-100"
        >
            <span>Reset Titik</span>
        </button>
    </div>

    <div
        data-tile-warning
        class="mt-2.5 hidden rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs text-amber-800"
    >
        Sebagian citra peta gagal dimuat dari server peta. Data formulir Anda tetap aman; silakan coba geser/zoom ulang atau periksa koneksi internet.
    </div>

    <div
        data-map-canvas
        class="relative z-0 isolate mt-3 h-72 w-full overflow-hidden rounded-xl border border-slate-300 bg-slate-200 sm:h-80"
    ></div>

    <p data-map-status class="mt-2 text-xs text-slate-600">
        @if ($hasInitialCoords)
            Titik dipilih. Anda dapat menggeser pin atau mengklik lokasi lain jika perlu penyesuaian.
        @else
            Belum ada titik dipilih. Klik langsung di peta atau tekan "Gunakan Lokasi Saya".
        @endif
    </p>

    <div class="mt-3 grid gap-3 sm:grid-cols-2">
        <div>
            <label for="latitude" class="block text-xs font-medium text-slate-600">Latitude (DECIMAL 9,6)</label>
            <input
                id="latitude"
                type="text"
                name="latitude"
                value="{{ $latVal }}"
                readonly
                data-lat-input
                placeholder="Pilih titik di peta"
                class="mt-1 w-full rounded-lg border bg-white px-3 py-2 font-mono text-xs text-slate-800 {{ $errors->has('latitude') ? 'border-red-500' : 'border-slate-300' }}"
            >
            @error('latitude')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="longitude" class="block text-xs font-medium text-slate-600">Longitude (DECIMAL 9,6)</label>
            <input
                id="longitude"
                type="text"
                name="longitude"
                value="{{ $lngVal }}"
                readonly
                data-lng-input
                placeholder="Pilih titik di peta"
                class="mt-1 w-full rounded-lg border bg-white px-3 py-2 font-mono text-xs text-slate-800 {{ $errors->has('longitude') ? 'border-red-500' : 'border-slate-300' }}"
            >
            @error('longitude')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="mt-3">
        <label for="location_detail" class="block text-xs font-medium text-slate-700">Keterangan Detail Lokasi Kejadian (Opsional)</label>
        <input
            id="location_detail"
            type="text"
            name="location_detail"
            value="{{ $detailVal }}"
            maxlength="500"
            placeholder="Contoh: Lantai 2 dekat tangga timur, atau bangku taman sebelah utara kantin"
            class="mt-1 w-full rounded-lg border bg-white px-3 py-2 text-sm {{ $errors->has('location_detail') ? 'border-red-500' : 'border-slate-300' }}"
        >
        @error('location_detail')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
