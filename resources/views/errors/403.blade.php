<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 Akses Ditolak — Lost &amp; Found Kampus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[#F8FAFC] p-6 text-[#0F172A]">
    <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-600">
            <x-icon name="shield" class="h-6 w-6" />
        </span>
        <p class="mt-4 text-xs font-bold uppercase tracking-wider text-red-600">Error 403</p>
        <h1 class="mt-2 text-2xl font-bold text-slate-900">Akses Tidak Diizinkan</h1>
        <p class="mt-2 text-sm text-slate-600">Maaf, akun Anda tidak memiliki izin untuk mengakses halaman atau tindakan ini.</p>
        <div class="mt-6 flex justify-center gap-3">
            <a href="{{ route('home') }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Beranda</a>
            @auth
                <a href="{{ route('dashboard') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Kembali ke Dashboard</a>
            @endauth
        </div>
    </div>
</body>
</html>
