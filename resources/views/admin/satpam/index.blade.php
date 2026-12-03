@extends('layouts.app')

@section('title', 'Manajemen Satpam')
@section('page_title', 'Manajemen Akun Petugas Satpam')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Admin', 'url' => route('admin.dashboard')],
        ['label' => 'Manajemen Satpam'],
    ]" />
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs lg:col-span-4">
            <h2 class="text-base font-semibold text-slate-900">Tambah Akun Satpam Baru</h2>
            <p class="mt-1 text-xs text-slate-500">Hanya Admin yang dapat membuat akun petugas Satpam.</p>

            <form action="{{ route('admin.satpam.store') }}" method="POST" data-loading-form class="mt-4 space-y-3.5">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700">Nama Petugas <span class="text-red-600">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700">Email <span class="text-red-600">*</span></label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="phone" class="block text-xs font-semibold text-slate-700">No. HP</label>
                    <input id="phone" type="text" name="phone" value="{{ old('phone') }}" class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700">Password <span class="text-red-600">*</span></label>
                    <input id="password" type="password" name="password" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700">Konfirmasi Password <span class="text-red-600">*</span></label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required class="mt-1 w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                </div>
                <button type="submit" class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    Buat Akun Satpam
                </button>
            </form>
        </section>

        <section class="lg:col-span-8">
            <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-xs">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-left text-sm">
                        <thead class="bg-slate-50 text-xs font-semibold uppercase text-slate-500">
                            <tr>
                                <th class="px-5 py-3.5">Petugas</th>
                                <th class="px-5 py-3.5">Kinerja Operasional</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($satpams as $satpam)
                                <tr>
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-slate-900">{{ $satpam->name }}</p>
                                        <p class="text-xs text-slate-500">{{ $satpam->email }} &bull; {{ $satpam->phone ?? '-' }}</p>
                                    </td>
                                    <td class="px-5 py-4 text-xs text-slate-600">
                                        <p>Verifikasi: {{ $satpam->verified_items_count }} &bull; Terima: {{ $satpam->received_items_count }}</p>
                                        <p>Klaim: {{ $satpam->reviewed_claims_count }} &bull; Serah Terima: {{ $satpam->handovers_as_officer_count }}</p>
                                    </td>
                                    <td class="px-5 py-4">
                                        <x-badge :variant="$satpam->status->badgeVariant()">{{ $satpam->status->label() }}</x-badge>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <form action="{{ route('admin.users.status', $satpam) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $satpam->status->value === 'active' ? 'inactive' : 'active' }}">
                                            <button type="submit" class="rounded-lg border px-3 py-1.5 text-xs font-semibold {{ $satpam->status->value === 'active' ? 'border-red-200 bg-red-50 text-red-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">
                                                {{ $satpam->status->value === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-6">{{ $satpams->links() }}</div>
        </section>
    </div>
@endsection
