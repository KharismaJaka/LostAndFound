@props(['label', 'value', 'hint' => null, 'icon' => 'clipboard', 'tone' => 'blue', 'href' => null])

@php
    $iconBg = match ($tone) {
        'emerald' => 'bg-emerald-50 text-emerald-600',
        'amber' => 'bg-amber-50 text-amber-600',
        'red' => 'bg-red-50 text-red-600',
        'slate' => 'bg-slate-100 text-slate-700',
        default => 'bg-blue-50 text-blue-600',
    };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'group block rounded-xl border border-slate-200 bg-white p-5 shadow-xs transition hover:border-blue-300 hover:shadow-sm']) }}>
@else
    <div {{ $attributes->merge(['class' => 'rounded-xl border border-slate-200 bg-white p-5 shadow-xs']) }}>
@endif
    <div class="flex items-start justify-between gap-4">
        <div class="min-w-0">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">{{ $label }}</p>
            <p class="mt-2 text-2xl font-bold tracking-tight text-slate-900">{{ $value }}</p>
            @if ($hint)
                <p class="mt-1 text-xs text-slate-500">{{ $hint }}</p>
            @endif
        </div>
        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg {{ $iconBg }}">
            <x-icon :name="$icon" class="h-5 w-5" />
        </div>
    </div>
@if ($href)
    </a>
@else
    </div>
@endif
