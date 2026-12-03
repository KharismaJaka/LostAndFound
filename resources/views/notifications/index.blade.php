@extends('layouts.app')

@section('title', 'Notifikasi')
@section('page_title', 'Notifikasi')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Notifikasi'],
    ]" />
@endsection

@section('content')
    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold text-slate-900">Pusat Notifikasi</h2>
            <p class="text-sm text-slate-500">Pantau pembaruan akun, verifikasi laporan, klaim, dan serah terima barang.</p>
        </div>
        @if ($notifications->isNotEmpty())
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                    Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>

    @if ($notifications->isEmpty())
        <x-empty-state
            icon="bell"
            title="Belum Ada Notifikasi"
            description="Notifikasi terkait aktivitas laporan, klaim, atau verifikasi akun Anda akan muncul di sini."
        />
    @else
        <div class="space-y-3">
            @foreach ($notifications as $notification)
                @php
                    $isUnread = $notification->read_at === null;
                @endphp
                <div class="flex flex-col justify-between gap-4 rounded-xl border p-4 sm:flex-row sm:items-center {{ $isUnread ? 'border-blue-200 bg-blue-50/40' : 'border-slate-200 bg-white' }}">
                    <div class="flex items-start gap-3">
                        <span class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full {{ $isUnread ? 'bg-blue-600' : 'bg-slate-300' }}"></span>
                        <div>
                            <h3 class="text-sm font-semibold text-slate-900">{{ $notification->data['title'] ?? 'Notifikasi' }}</h3>
                            <p class="mt-1 text-sm text-slate-600">{{ $notification->data['message'] ?? '' }}</p>
                            <p class="mt-1.5 text-xs text-slate-400">{{ $notification->created_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    <form action="{{ route('notifications.read', $notification->id) }}" method="POST" class="shrink-0">
                        @csrf
                        <button
                            type="submit"
                            class="rounded-lg border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 hover:border-blue-600 hover:text-blue-600"
                        >
                            {{ ! empty($notification->data['url']) ? 'Buka Tautan' : 'Tandai Dibaca' }}
                        </button>
                    </form>
                </div>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $notifications->links() }}
        </div>
    @endif
@endsection
