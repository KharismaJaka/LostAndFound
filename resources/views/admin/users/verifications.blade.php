@extends('layouts.app')

@section('title', 'Verifikasi Pengguna')
@section('page_title', 'Verifikasi Pendaftaran Pengguna')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard Admin', 'url' => route('admin.dashboard')],
        ['label' => 'Verifikasi Pengguna'],
    ]" />
@endsection

@section('content')
    <div class="mb-5 flex flex-wrap gap-2">
        @foreach (['pending' => 'Menunggu', 'active' => 'Disetujui', 'rejected' => 'Ditolak'] as $key => $label)
            <a href="{{ route('admin.users.verifications', ['status' => $key]) }}" class="rounded-lg border px-3.5 py-2 text-xs font-semibold {{ $status === $key ? 'border-blue-600 bg-blue-600 text-white' : 'border-slate-200 bg-white text-slate-700' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if ($users->isEmpty())
        <x-empty-state icon="users" title="Tidak Ada Pendaftaran" description="Tidak ada akun pengguna pada filter status ini." />
    @else
        <div class="space-y-4">
            @foreach ($users as $account)
                <article class="rounded-xl border border-slate-200 bg-white p-5 shadow-xs">
                    <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-base font-bold text-slate-900">{{ $account->name }}</h2>
                                <x-badge :variant="$account->status->badgeVariant()">{{ $account->status->label() }}</x-badge>
                            </div>
                            <p class="mt-1 text-sm text-slate-600">{{ $account->email }} &bull; HP: {{ $account->phone ?? '-' }} &bull; NPM/NIP: {{ $account->student_number ?? '-' }}</p>
                            <p class="mt-1 text-xs text-slate-400">Mendaftar {{ $account->created_at->translatedFormat('d M Y, H:i') }}</p>
                            @if ($account->rejection_reason)
                                <p class="mt-2 text-xs text-red-700"><strong>Alasan penolakan:</strong> {{ $account->rejection_reason }}</p>
                            @endif
                        </div>

                        @if ($account->status->value === 'pending')
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-start">
                                <form action="{{ route('admin.users.verify', $account) }}" method="POST" data-confirm="Setujui pendaftaran akun {{ $account->name }}?">
                                    @csrf
                                    <input type="hidden" name="decision" value="approve">
                                    <button type="submit" class="w-full rounded-lg bg-emerald-600 px-4 py-2 text-xs font-semibold text-white hover:bg-emerald-700 sm:w-auto">
                                        Setujui Akun
                                    </button>
                                </form>

                                <form action="{{ route('admin.users.verify', $account) }}" method="POST" data-confirm="Tolak pendaftaran akun {{ $account->name }}?" class="flex flex-col gap-2 sm:flex-row">
                                    @csrf
                                    <input type="hidden" name="decision" value="reject">
                                    <input type="text" name="rejection_reason" required placeholder="Alasan penolakan wajib diisi..." class="rounded-lg border border-slate-300 px-3 py-1.5 text-xs">
                                    <button type="submit" class="rounded-lg border border-red-200 bg-red-50 px-3.5 py-2 text-xs font-semibold text-red-700 hover:bg-red-100">
                                        Tolak
                                    </button>
                                </form>
                            </div>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-6">{{ $users->links() }}</div>
    @endif
@endsection
