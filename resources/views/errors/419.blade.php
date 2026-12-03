<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>419 Sesi Kedaluwarsa — Lost &amp; Found Kampus</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-[#F8FAFC] p-6 text-[#0F172A]">
    <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 text-center shadow-sm">
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-full bg-amber-50 text-amber-600">
            <x-icon name="clock" class="h-6 w-6" />
        </span>
        <p class="mt-4 text-xs font-bold uppercase tracking-wider text-amber-600">Error 419</p>
        <h1 class="mt-2 text-2xl font-bold text-slate-900">Sesi Formulir Kedaluwarsa</h1>
        <p class="mt-2 text-sm text-slate-600">Sesi Anda telah berakhir karena tidak ada aktivitas. Silakan muat ulang halaman dan coba lagi.</p>
        <div class="mt-6 flex justify-center gap-3">
            <a href="{{ url()->previous() }}" class="rounded-lg border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Muat Ulang</a>
            <a href="{{ route('login') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Masuk</a>
        </div>
    </div>
</body>
</html>
