@extends('layouts.public')

@section('title', 'Status Verifikasi Akun — Lost & Found Kampus')

@section('content')
    <div class="mx-auto max-w-xl px-4 py-14 sm:px-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
            <x-alert />

            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 items-center justify-center rounded-xl {{ $user->status->value === 'rejected' ? 'bg-red-50 text-red-600' : 'bg-amber-50 text-amber-600' }}">
                    <x-icon :name="$user->status->value === 'rejected' ? 'x-circle' : 'clock'" class="h-6 w-6" />
                </span>
                <div>
                    <x-badge :variant="$user->status->badgeVariant()">{{ $user->status->label() }}</x-badge>
                    <h1 class="mt-1 text-xl font-bold text-slate-900">Status Akun: {{ $user->name }}</h1>
                </div>
            </div>

            @if ($user->status->value === 'pending')
                <div class="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                    <p class="font-semibold">Pendaftaran Anda sedang menunggu verifikasi Admin.</p>
                    <p class="mt-1 text-amber-800">
                        Setelah Admin menyetujui pendaftaran Anda, Anda dapat mengakses seluruh fitur pelaporan barang hilang, barang temuan, dan klaim kepemilikan.
                    </p>
                </div>
            @elseif ($user->status->value === 'rejected')
                <div class="mt-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-900">
                    <p class="font-semibold">Pendaftaran akun Anda ditolak.</p>
                    <p class="mt-1 text-red-800">
                        <strong>Alasan penolakan:</strong> {{ $user->rejection_reason ?? 'Tidak ada keterangan tambahan.' }}
                    </p>
                </div>
            @endif

            <dl class="mt-6 divide-y divide-slate-100 border-t border-slate-100 text-sm">
                <div class="flex justify-between py-2.5">
                    <dt class="text-slate-500">Email</dt>
                    <dd class="font-medium text-slate-900">{{ $user->email }}</dd>
                </div>
                <div class="flex justify-between py-2.5">
                    <dt class="text-slate-500">NPM / NIP</dt>
                    <dd class="font-medium text-slate-900">{{ $user->student_number ?? '-' }}</dd>
                </div>
            </dl>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                <a href="{{ route('home') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Kembali ke Beranda
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-800">
                        Keluar dari Akun
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
