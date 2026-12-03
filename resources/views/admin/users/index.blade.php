@extends('layouts.app')

@section('title', 'Manajemen Pengguna')
@section('page_title', 'Manajemen Akun Pengguna & Admin')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Admin', 'url' => route('admin.dashboard')],
        ['label' => 'Manajemen Pengguna'],
    ]" />
@endsection

@section('content')
    <form action="{{ route('admin.users.index') }}" method="GET" class="mb-5 flex flex-wrap items-center gap-2 rounded-xl border border-slate-200 bg-white p-4 shadow-xs">
        <input type="text" name="q" value="{{ $search }}" placeholder="Cari nama, email, atau NPM..." class="flex-1 rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm">
            <option value="">Semua Status</option>
            @foreach (\App\Enums\AccountStatus::cases() as $st)
                <option value="{{ $st->value }}" {{ $status === $st->value ? 'selected' : '' }}>{{ $st->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white">Filter</button>
    </form>

    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Pengguna</th>
                        <th class="px-5 py-3.5">Identitas</th>
                        <th class="px-5 py-3.5">Role</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($users as $account)
                        <tr>
                            <td class="px-5 py-4">
                                <p class="font-semibold text-slate-900">{{ $account->name }}</p>
                                <p class="text-xs text-slate-500">{{ $account->email }}</p>
                            </td>
                            <td class="px-5 py-4 text-xs text-slate-600">
                                <p>NPM/NIP: {{ $account->student_number ?? '-' }}</p>
                                <p>HP: {{ $account->phone ?? '-' }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <x-badge :variant="$account->role->badgeVariant()">{{ $account->role->label() }}</x-badge>
                            </td>
                            <td class="px-5 py-4">
                                <x-badge :variant="$account->status->badgeVariant()">{{ $account->status->label() }}</x-badge>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="inline-flex gap-2">
                                    @if ($account->status->value !== 'active')
                                        <form action="{{ route('admin.users.status', $account) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="active">
                                            <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700">Aktifkan</button>
                                        </form>
                                    @else
                                        <form action="{{ route('admin.users.status', $account) }}" method="POST" data-confirm="Nonaktifkan akun {{ $account->name }}?">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="inactive">
                                            <button type="submit" class="rounded-lg border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100">Nonaktifkan</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-6">{{ $users->links() }}</div>
@endsection
