@props(['item'])

@php
    $firstImage = $item->images->first();
@endphp

<article class="group flex flex-col overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs transition hover:border-blue-300 hover:shadow-md">
    <a href="{{ route('items.show', $item) }}" class="relative block aspect-video w-full overflow-hidden bg-slate-100">
        @if ($firstImage)
            <img
                src="{{ Storage::disk('public')->url($firstImage->image_path) }}"
                alt="Foto {{ $item->name }}"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
            >
        @else
            <div class="flex h-full w-full flex-col items-center justify-center gap-2 text-slate-400">
                <x-icon name="photo" class="h-10 w-10" />
                <span class="text-xs font-medium">Tidak ada foto</span>
            </div>
        @endif

        <div class="absolute left-3 top-3 flex flex-wrap gap-1.5">
            <x-badge :variant="$item->type->badgeVariant()">{{ $item->type->label() }}</x-badge>
        </div>
    </a>

    <div class="flex flex-1 flex-col p-5">
        <div class="flex items-start justify-between gap-2">
            <h3 class="line-clamp-1 text-base font-semibold text-slate-900">
                <a href="{{ route('items.show', $item) }}" class="hover:text-blue-600">{{ $item->name }}</a>
            </h3>
        </div>

        <div class="mt-2">
            <x-badge :variant="$item->lifecycle_status->badgeVariant()">{{ $item->lifecycle_status->label() }}</x-badge>
        </div>

        <p class="mt-3 line-clamp-2 text-sm text-slate-600">{{ $item->description }}</p>

        <dl class="mt-4 space-y-1.5 border-t border-slate-100 pt-3 text-xs text-slate-500">
            <div class="flex items-center gap-2">
                <x-icon name="tag" class="h-4 w-4 shrink-0 text-slate-400" />
                <span class="truncate">{{ $item->category->name }}</span>
            </div>
            <div class="flex items-center gap-2">
                <x-icon name="map-pin" class="h-4 w-4 shrink-0 text-slate-400" />
                <span class="truncate">{{ $item->location->name }}</span>
            </div>
            <div class="flex items-center gap-2">
                <x-icon name="calendar" class="h-4 w-4 shrink-0 text-slate-400" />
                <span>{{ $item->event_date->translatedFormat('d M Y') }}</span>
            </div>
        </dl>

        <div class="mt-4 pt-2">
            <a
                href="{{ route('items.show', $item) }}"
                class="inline-flex w-full items-center justify-center rounded-lg border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-blue-600 hover:bg-blue-600 hover:text-white"
            >
                Lihat Detail
            </a>
        </div>
    </div>
</article>
