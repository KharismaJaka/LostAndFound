@props(['items' => []])

@if (! empty($items))
    <nav aria-label="Breadcrumb" class="mb-4 flex flex-wrap items-center gap-2 text-xs text-slate-500">
        @foreach ($items as $index => $crumb)
            @if ($index > 0)
                <span aria-hidden="true" class="text-slate-300">/</span>
            @endif
            @if (! empty($crumb['url']) && ! $loop->last)
                <a href="{{ $crumb['url'] }}" class="font-medium text-slate-600 hover:text-blue-600">{{ $crumb['label'] }}</a>
            @else
                <span class="font-medium text-slate-900">{{ $crumb['label'] }}</span>
            @endif
        @endforeach
    </nav>
@endif
