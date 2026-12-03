@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page_title', 'Profil & Keamanan Akun')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Dashboard', 'url' => route('dashboard')],
        ['label' => 'Profil Saya'],
    ]" />
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-2">
        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
            <h2 class="text-lg font-semibold text-slate-900">Informasi Profil</h2>
            <p class="mt-1 text-sm text-slate-500">Perbarui nama, nomor kontak, identitas kampus, atau foto profil.</p>

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" data-loading-form class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div class="flex items-center gap-4">
                    @if ($user->profile_photo)
                        <img src="{{ Storage::disk('public')->url($user->profile_photo) }}" alt="Foto {{ $user->name }}" class="h-16 w-16 rounded-full border border-slate-200 object-cover">
                    @else
                        <div class="flex h-16 w-16 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                            <x-icon name="user" class="h-8 w-8" />
                        </div>
                    @endif
                    <div>
                        <label for="profile_photo" class="block text-sm font-medium text-slate-700">Foto Profil</label>
                        <input id="profile_photo" type="file" name="profile_photo" accept="image/*" class="mt-1 block text-xs text-slate-600">
                        @error('profile_photo')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="name" class="block text-sm font-medium text-slate-700">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700">Email</label>
                        <input id="email" type="email" value="{{ $user->email }}" disabled class="mt-1.5 w-full rounded-lg border border-slate-200 bg-slate-100 px-3.5 py-2 text-sm text-slate-500">
                    </div>

                    <div>
                        <label for="role" class="block text-sm font-medium text-slate-700">Role</label>
                        <input id="role" type="text" value="{{ $user->role->label() }}" disabled class="mt-1.5 w-full rounded-lg border border-slate-200 bg-slate-100 px-3.5 py-2 text-sm text-slate-500">
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="phone" class="block text-sm font-medium text-slate-700">No. HP / WhatsApp</label>
                        <input id="phone" type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                    </div>

                    <div>
                        <label for="student_number" class="block text-sm font-medium text-slate-700">NPM / NIP</label>
                        <input id="student_number" type="text" name="student_number" value="{{ old('student_number', $user->student_number) }}" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                    </div>
                </div>

                <button type="submit" class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                    Simpan Profil
                </button>
            </form>
        </section>

        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs">
            <h2 class="text-lg font-semibold text-slate-900">Ubah Password</h2>
            <p class="mt-1 text-sm text-slate-500">Gunakan password baru minimal 8 karakter untuk menjaga keamanan akun.</p>

            <form action="{{ route('profile.password') }}" method="POST" data-loading-form class="mt-5 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block text-sm font-medium text-slate-700">Password Saat Ini</label>
                    <input id="current_password" type="password" name="current_password" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                    @error('current_password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new_password" class="block text-sm font-medium text-slate-700">Password Baru</label>
                    <input id="new_password" type="password" name="password" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                    @error('password')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="new_password_confirmation" class="block text-sm font-medium text-slate-700">Konfirmasi Password Baru</label>
                    <input id="new_password_confirmation" type="password" name="password_confirmation" required class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm">
                </div>

                <button type="submit" class="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-800">
                    Perbarui Password
                </button>
            </form>
        </section>
    </div>
@endsection
