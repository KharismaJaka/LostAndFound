@extends('layouts.public')

@section('title', 'Masuk — Lost & Found Kampus')

@section('content')
    <div class="mx-auto flex max-w-4xl items-center justify-center px-4 py-10 sm:px-6 lg:py-14">
        <div class="grid w-full overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:grid-cols-12">
            <div class="order-2 flex flex-col justify-between bg-[#0F172A] p-8 text-white md:order-1 md:col-span-5">
                <div>
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white">
                        <x-icon name="shield" class="h-5 w-5" />
                    </span>
                    <h2 class="mt-5 text-2xl font-bold leading-snug">Lost &amp; Found Kampus</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300">
                        Masuk untuk melaporkan barang hilang, menginformasikan barang temuan, mengajukan klaim, atau mengelola verifikasi petugas.
                    </p>
                </div>
                <p class="mt-8 text-xs text-slate-400">Universitas Lampung</p>
            </div>

            <div class="order-1 p-7 sm:p-9 md:order-2 md:col-span-7">
                <h1 class="text-2xl font-bold text-slate-900">Masuk ke Akun</h1>
                <p class="mt-1 text-sm text-slate-600">Gunakan email dan kata sandi akun Anda.</p>

                <div class="mt-5">
                    <x-alert />
                </div>

                <form action="{{ route('login') }}" method="POST" data-loading-form class="space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            autocomplete="email"
                            required
                            placeholder="nama@lostfound.test"
                            class="mt-1.5 w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 {{ $errors->has('email') ? 'border-red-500 bg-red-50/40' : 'border-slate-300' }}"
                        >
                        @error('email')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700">Password</label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            autocomplete="current-password"
                            required
                            placeholder="Masukkan password"
                            class="mt-1.5 w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 {{ $errors->has('password') ? 'border-red-500 bg-red-50/40' : 'border-slate-300' }}"
                        >
                        @error('password')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between">
                        <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-blue-600">
                            <span>Ingat saya</span>
                        </label>
                    </div>

                    <button
                        type="submit"
                        data-loading-text="Memeriksa akun..."
                        class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700"
                    >
                        Masuk
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-slate-600">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-semibold text-blue-600 hover:text-blue-700">Daftar sebagai Pengguna</a>
                </p>
            </div>
        </div>
    </div>
@endsection