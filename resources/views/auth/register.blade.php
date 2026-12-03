@extends('layouts.public')

@section('title', 'Daftar — Lost & Found Kampus')

@section('content')
    <div class="mx-auto flex max-w-4xl items-center justify-center px-4 py-10 sm:px-6 lg:py-14">
        <div class="grid w-full overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:grid-cols-12">
            <div class="order-2 flex flex-col justify-between bg-[#0F172A] p-8 text-white md:order-1 md:col-span-5">
                <div>
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-blue-600 text-white">
                        <x-icon name="user" class="h-5 w-5" />
                    </span>
                    <h2 class="mt-5 text-2xl font-bold leading-snug">Daftar Akun Warga Kampus</h2>
                    <p class="mt-3 text-sm leading-relaxed text-slate-300">
                        Satu akun dapat melaporkan barang hilang maupun barang temuan. Pendaftaran akan diverifikasi oleh Admin sebelum akun aktif.
                    </p>
                </div>
                <p class="mt-8 text-xs text-slate-400">Role ditetapkan otomatis sebagai Pengguna.</p>
            </div>

            <div class="order-1 p-7 sm:p-9 md:order-2 md:col-span-7">
                <h1 class="text-2xl font-bold text-slate-900">Buat Akun Baru</h1>
                <p class="mt-1 text-sm text-slate-600">Lengkapi data diri Anda dengan benar.</p>

                <div class="mt-5">
                    <x-alert />
                </div>

                <form action="{{ route('register') }}" method="POST" data-loading-form class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700">Nama Lengkap <span class="text-red-600">*</span></label>
                        <input
                            id="name"
                            type="text"
                            name="name"
                            value="{{ old('name') }}"
                            autocomplete="name"
                            required
                            placeholder="Contoh: Andi Pratama"
                            class="mt-1.5 w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 {{ $errors->has('name') ? 'border-red-500' : 'border-slate-300' }}"
                        >
                        @error('name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700">Email <span class="text-red-600">*</span></label>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                autocomplete="email"
                                required
                                placeholder="nama@email.com"
                                class="mt-1.5 w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 {{ $errors->has('email') ? 'border-red-500' : 'border-slate-300' }}"
                            >
                            @error('email')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-slate-700">No. HP / WhatsApp</label>
                            <input
                                id="phone"
                                type="text"
                                name="phone"
                                value="{{ old('phone') }}"
                                autocomplete="tel"
                                placeholder="0812xxxxxxxx"
                                class="mt-1.5 w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 {{ $errors->has('phone') ? 'border-red-500' : 'border-slate-300' }}"
                            >
                            @error('phone')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="student_number" class="block text-sm font-medium text-slate-700">NPM / NIP (Opsional)</label>
                        <input
                            id="student_number"
                            type="text"
                            name="student_number"
                            value="{{ old('student_number') }}"
                            placeholder="Contoh: 2217051001"
                            class="mt-1.5 w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 {{ $errors->has('student_number') ? 'border-red-500' : 'border-slate-300' }}"
                        >
                        @error('student_number')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="password" class="block text-sm font-medium text-slate-700">Password <span class="text-red-600">*</span></label>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                autocomplete="new-password"
                                required
                                placeholder="Minimal 8 karakter"
                                class="mt-1.5 w-full rounded-lg border px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400 {{ $errors->has('password') ? 'border-red-500' : 'border-slate-300' }}"
                            >
                            <p class="mt-1 text-xs text-slate-500">Minimal 8 karakter.</p>
                            @error('password')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-slate-700">Konfirmasi Password <span class="text-red-600">*</span></label>
                            <input
                                id="password_confirmation"
                                type="password"
                                name="password_confirmation"
                                autocomplete="new-password"
                                required
                                placeholder="Ulangi password"
                                class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 placeholder:text-slate-400"
                            >
                        </div>
                    </div>

                    <button
                        type="submit"
                        data-loading-text="Mendaftarkan akun..."
                        class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700"
                    >
                        Daftar Sekarang
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-slate-600">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
@endsection