@extends('layouts.app')

@section('title', 'Monitoring Klaim')
@section('page_title', 'Monitoring Klaim Kepemilikan')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Admin', 'url' => route('admin.dashboard')],
        ['label' => 'Monitoring Klaim'],
    ]" />
@endsection

@section('content')
    <div class="mb-5 flex flex-wrap gap-2">
        <a href="{{ route('admin.monitoring.claims') }}" class="rounded-lg border px-3.5 py-2 text-xs font-semibold {{ ! request('status') ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-200 bg-white text-slate-700' }}">Semua</a>
        @foreach (\App\Enums\ClaimStatus::cases() as $cs)
            <a href="{{ route('admin.monitoring.claims', ['status' => $cs->value]) }}" class="rounded-lg border px-3.5 py-2 text-xs font-semibold {{ request('status') === $cs->value ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-200 bg-white text-slate-700' }}">
                {{ $cs->label() }}
            </a>
        @endforeach
    </div>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Barang</th>
                        <th class="px-5 py-3.5">Pemohon</th>
                        <th class="px-5 py-3.5">Pemeriksa</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5">Waktu</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($claims as $claim)
                        <tr>
                            <td class="px-5 py-3.5">
                                <a href="{{ route('items.show', $claim->item) }}" class="font-semibold text-slate-900 hover:text-blue-600">{{ $claim->item->name }}</a>
                                <p class="text-xs text-slate-500">{{ $claim->item->inventory_code ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-3.5 text-xs">{{ $claim->user->name }}</td>
                            <td class="px-5 py-3.5 text-xs">{{ $claim->reviewer?->name ?? '-' }}</td>
                            <td class="px-5 py-3.5"><x-badge :variant="$claim->status->badgeVariant()">{{ $claim->status->label() }}</x-badge></td>
                            <td class="px-5 py-3.5 text-xs text-slate-500">{{ $claim->created_at->translatedFormat('d M Y, H:i') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $claims->links() }}</div>
@endsection
