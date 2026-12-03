@extends('layouts.app')

@section('title', 'Audit Log & Aktivitas Satpam')
@section('page_title', 'Audit Log & Aktivitas Petugas')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Admin', 'url' => route('admin.dashboard')],
        ['label' => 'Audit Log'],
    ]" />
@endsection

@section('content')
    <section class="mb-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($satpams as $satpam)
            <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
                <p class="text-sm font-bold text-slate-900">{{ $satpam->name }}</p>
                <p class="text-xs text-slate-500">{{ $satpam->email }}</p>
                <dl class="mt-3 grid grid-cols-2 gap-2 text-xs text-slate-600">
                    <div>Verifikasi: <strong class="text-slate-900">{{ $satpam->verified_items_count }}</strong></div>
                    <div>Terima Fisik: <strong class="text-slate-900">{{ $satpam->received_items_count }}</strong></div>
                    <div>Review Klaim: <strong class="text-slate-900">{{ $satpam->reviewed_claims_count }}</strong></div>
                    <div>Serah Terima: <strong class="text-slate-900">{{ $satpam->handovers_as_officer_count }}</strong></div>
                </dl>
            </div>
        @endforeach
    </section>

    <form action="{{ route('admin.monitoring.logs') }}" method="GET" class="mb-5 grid gap-3 rounded-xl border border-slate-200 bg-white p-4 shadow-xs sm:grid-cols-4">
        <select name="role" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
            <option value="">Semua Role</option>
            @foreach (\App\Enums\UserRole::cases() as $r)
                <option value="{{ $r->value }}" {{ request('role') === $r->value ? 'selected' : '' }}>{{ $r->label() }}</option>
            @endforeach
        </select>
        <input type="date" name="date_from" value="{{ request('date_from') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
        <input type="date" name="date_to" value="{{ request('date_to') }}" class="rounded-lg border border-slate-300 px-3 py-2 text-xs">
        <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-xs font-semibold text-white">Filter Log</button>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Waktu</th>
                        <th class="px-5 py-3.5">Pengguna</th>
                        <th class="px-5 py-3.5">Aksi</th>
                        <th class="px-5 py-3.5">Deskripsi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($logs as $log)
                        <tr>
                            <td class="whitespace-nowrap px-5 py-3 text-xs text-slate-500">{{ $log->created_at->translatedFormat('d M Y, H:i:s') }}</td>
                            <td class="px-5 py-3 text-xs">
                                <p class="font-semibold text-slate-900">{{ $log->user?->name ?? 'Sistem' }}</p>
                                <p class="text-slate-400">{{ $log->user?->role?->label() ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-3"><x-badge variant="neutral">{{ $log->action }}</x-badge></td>
                            <td class="px-5 py-3 text-sm text-slate-700">{{ $log->description }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $logs->links() }}</div>
@endsection
