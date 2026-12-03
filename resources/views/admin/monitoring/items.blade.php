@extends('layouts.app')

@section('title', 'Monitoring Laporan')
@section('page_title', 'Monitoring Seluruh Laporan Barang')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Admin', 'url' => route('admin.dashboard')],
        ['label' => 'Monitoring Laporan'],
    ]" />
@endsection

@section('content')
    <form action="{{ route('admin.monitoring.items') }}" method="GET" class="mb-5 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-xs sm:grid-cols-5">
        <select name="type" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
            <option value="">Semua Jenis</option>
            <option value="lost" {{ request('type') === 'lost' ? 'selected' : '' }}>Barang Hilang</option>
            <option value="found" {{ request('type') === 'found' ? 'selected' : '' }}>Barang Temuan</option>
        </select>
        <select name="verification_status" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
            <option value="">Semua Status Verifikasi</option>
            @foreach (\App\Enums\VerificationStatus::cases() as $vs)
                <option value="{{ $vs->value }}" {{ request('verification_status') === $vs->value ? 'selected' : '' }}>{{ $vs->label() }}</option>
            @endforeach
        </select>
        <input type="date" name="date_from" value="{{ request('date_from') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
        <input type="date" name="date_to" value="{{ request('date_to') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
        <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white">Filter</button>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Barang</th>
                        <th class="px-5 py-3.5">Pelapor</th>
                        <th class="px-5 py-3.5">Jenis</th>
                        <th class="px-5 py-3.5">Verifikasi</th>
                        <th class="px-5 py-3.5">Siklus</th>
                        <th class="px-5 py-3.5 text-right">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($items as $item)
                        <tr>
                            <td class="px-5 py-3.5">
                                <p class="font-semibold text-slate-900">{{ $item->name }}</p>
                                <p class="text-xs text-slate-500">{{ $item->category->name }} &bull; {{ $item->location->name }} &bull; {{ $item->inventory_code ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs text-slate-600">{{ $item->user->name }}</td>
                            <td class="px-5 py-3.5"><x-badge :variant="$item->type->badgeVariant()">{{ $item->type->label() }}</x-badge></td>
                            <td class="px-5 py-3.5"><x-badge :variant="$item->verification_status->badgeVariant()">{{ $item->verification_status->label() }}</x-badge></td>
                            <td class="px-5 py-3.5"><x-badge :variant="$item->lifecycle_status->badgeVariant()">{{ $item->lifecycle_status->label() }}</x-badge></td>
                            <td class="px-5 py-3.5 text-right">
                                <a href="{{ route('items.show', $item) }}" class="rounded-lg border border-slate-200 px-3 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-50">Detail</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $items->links() }}</div>
@endsection
