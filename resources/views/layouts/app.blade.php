<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Lost &amp; Found Kampus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#0F172A]">
@php
    $authUser = auth()->user();
    $unreadCount = $authUser ? $authUser->unreadNotifications()->count() : 0;
@endphp

<div class="flex min-h-screen">
    {{-- Desktop Sidebar --}}
    <aside id="desktop-sidebar" class="hidden w-64 shrink-0 flex-col bg-[#0F172A] text-white transition-all duration-200 lg:flex">
        <div class="flex h-16 items-center justify-between border-b border-slate-800 px-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 overflow-hidden">
                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-blue-600 text-white">
                    <x-icon name="shield" class="h-4 w-4" />
                </span>
                <div data-sidebar-text class="min-w-0 leading-tight">
                    <span class="block truncate text-sm font-bold text-white">Lost &amp; Found</span>
                    <span class="block truncate text-[11px] text-slate-400">Kampus Unila</span>
                </div>
            </a>
            <button
                type="button"
                data-sidebar-collapse
                class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white"
                aria-label="Perkecil atau perbesar sidebar"
                title="Ubah lebar sidebar"
            >
                <x-icon name="menu" class="h-4 w-4" />
            </button>
        </div>

        <x-sidebar-nav />

        <div class="border-t border-slate-800 p-3">
            <div data-sidebar-text class="mb-3 px-2">
                <p class="truncate text-sm font-semibold text-white">{{ $authUser->name }}</p>
                <p class="truncate text-xs text-slate-400">{{ $authUser->role->label() }}</p>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button
                    type="submit"
                    class="flex w-full items-center justify-center gap-2 rounded-lg border border-slate-700 bg-slate-800/70 px-3 py-2 text-xs font-medium text-slate-200 transition hover:bg-slate-700 hover:text-white"
                >
                    <x-icon name="logout" class="h-4 w-4 shrink-0" />
                    <span data-sidebar-text>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile Drawer Backdrop & Panel --}}
    <div id="mobile-sidebar-backdrop" data-drawer-close class="fixed inset-0 z-40 hidden bg-slate-900/60 lg:hidden"></div>
    <aside id="mobile-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-72 -translate-x-full flex-col bg-[#0F172A] text-white transition-transform duration-200 lg:hidden">
        <div class="flex h-16 items-center justify-between border-b border-slate-800 px-4">
            <span class="text-sm font-bold text-white">Lost &amp; Found Kampus</span>
            <button type="button" data-drawer-close class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white" aria-label="Tutup menu">
                <x-icon name="x-circle" class="h-5 w-5" />
            </button>
        </div>
        <x-sidebar-nav />
        <div class="border-t border-slate-800 p-4">
            <p class="truncate text-sm font-semibold text-white">{{ $authUser->name }}</p>
            <p class="mb-3 truncate text-xs text-slate-400">{{ $authUser->role->label() }}</p>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex w-full items-center justify-center gap-2 rounded-lg border border-slate-700 bg-slate-800 px-3 py-2 text-xs font-medium text-white">
                    <x-icon name="logout" class="h-4 w-4" />
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    {{-- Main Content Shell --}}
    <div class="flex min-w-0 flex-1 flex-col">
        <header class="sticky top-0 z-20 flex h-16 items-center justify-between gap-4 border-b border-slate-200 bg-white px-4 sm:px-6 lg:px-8">
            <div class="flex min-w-0 items-center gap-3">
                <button
                    type="button"
                    data-drawer-open
                    class="rounded-lg border border-slate-200 p-2 text-slate-600 hover:bg-slate-100 lg:hidden"
                    aria-label="Buka menu navigasi"
                >
                    <x-icon name="menu" class="h-5 w-5" />
                </button>
                <h1 class="truncate text-base font-semibold text-slate-900 sm:text-lg">@yield('page_title', 'Dashboard')</h1>
            </div>

            <div class="flex items-center gap-3">
                <a
                    href="{{ route('notifications.index') }}"
                    class="relative rounded-lg border border-slate-200 p-2 text-slate-600 transition hover:bg-slate-100 hover:text-slate-900"
                    aria-label="Notifikasi"
                >
                    <x-icon name="bell" class="h-5 w-5" />
                    @if ($unreadCount > 0)
                        <span class="absolute -right-1 -top-1 flex h-5 min-w-5 items-center justify-center rounded-full bg-red-600 px-1 text-[10px] font-bold text-white">
                            {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                        </span>
                    @endif
                </a>

                <a
                    href="{{ route('profile.edit') }}"
                    class="flex items-center gap-2 rounded-lg border border-slate-200 px-3 py-1.5 text-sm font-medium text-slate-700 transition hover:bg-slate-50"
                >
                    <x-icon name="user" class="h-4 w-4 text-slate-500" />
                    <span class="hidden max-w-36 truncate sm:inline">{{ $authUser->name }}</span>
                </a>
            </div>
        </header>

        <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-7xl">
                @yield('breadcrumbs')
                <x-alert />
                @yield('content')
            </div>
        </main>
    </div>
</div>
@stack('scripts')
</body>
</html>
