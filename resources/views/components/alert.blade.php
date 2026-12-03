@if (session('success'))
    <div role="alert" class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-800">
        <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" />
        <p class="font-medium">{{ session('success') }}</p>
    </div>
@endif

@if (session('error'))
    <div role="alert" class="mb-6 flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800">
        <x-icon name="x-circle" class="mt-0.5 h-5 w-5 shrink-0 text-red-600" />
        <p class="font-medium">{{ session('error') }}</p>
    </div>
@endif

@if ($errors->any())
    <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3.5 text-sm text-red-800">
        <div class="flex items-center gap-2 font-semibold">
            <x-icon name="x-circle" class="h-5 w-5 shrink-0 text-red-600" />
            <span>Terdapat beberapa kesalahan input:</span>
        </div>
        <ul class="mt-2 list-disc space-y-1 pl-7">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
