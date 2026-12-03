@extends('layouts.app')

@section('title', 'Ajukan Klaim Kepemilikan')
@section('page_title', 'Ajukan Klaim Kepemilikan')

@section('breadcrumbs')
    <x-breadcrumbs :items="[
        ['label' => 'Katalog', 'url' => route('items.index')],
        ['label' => $item->name, 'url' => route('items.show', $item)],
        ['label' => 'Ajukan Klaim'],
    ]" />
@endsection

@section('content')
    <div class="grid gap-6 lg:grid-cols-12">
        <aside class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs lg:col-span-5">
            <span class="text-xs font-semibold uppercase tracking-wider text-blue-600">Barang Temuan</span>
            <h2 class="mt-1 text-xl font-bold text-slate-900">{{ $item->name }}</h2>

            @if ($item->images->isNotEmpty())
                <img src="{{ Storage::disk('public')->url($item->images->first()->image_path) }}" alt="Foto {{ $item->name }}" class="mt-4 h-48 w-full rounded-lg object-cover">
            @endif

            <dl class="mt-4 space-y-2.5 border-t border-slate-100 pt-4 text-sm">
                <div>
                    <dt class="text-xs font-semibold uppercase text-slate-500">Kode Inventaris</dt>
                    <dd class="font-medium text-slate-900">{{ $item->inventory_code }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase text-slate-500">Kategori &amp; Lokasi Ditemukan</dt>
                    <dd class="font-medium text-slate-900">{{ $item->category->name }} &bull; {{ $item->location->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase text-slate-500">Disimpan di</dt>
                    <dd class="font-medium text-blue-700">{{ $item->storageLocation?->name ?? 'Pos Satpam' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-semibold uppercase text-slate-500">Deskripsi Publik</dt>
                    <dd class="text-slate-700">{{ $item->description }}</dd>
                </div>
            </dl>
        </aside>

        <section class="rounded-xl border border-slate-200 bg-white p-6 shadow-xs lg:col-span-7">
            <h2 class="text-lg font-bold text-slate-900">Formulir Verifikasi Kepemilikan</h2>
            <p class="mt-1 text-sm text-slate-600">
                Berikan ciri khusus dan bukti pendukung yang hanya diketahui oleh pemilik asli. Berkas bukti disimpan secara privat dan hanya dapat dilihat oleh Satpam.
            </p>

            <form action="{{ route('user.claims.store', $item) }}" method="POST" enctype="multipart/form-data" data-loading-form class="mt-5 space-y-5">
                @csrf

                <div>
                    <label for="ownership_description" class="block text-sm font-medium text-slate-700">
                        Penjelasan Ciri Khusus &amp; Bukti Kepemilikan <span class="text-red-600">*</span>
                    </label>
                    <textarea
                        id="ownership_description"
                        name="ownership_description"
                        rows="5"
                        required
                        placeholder="Jelaskan ciri khusus barang, nomor seri, isi di dalam barang, stiker, atau tanggal/tempat terakhir barang tertinggal..."
                        class="mt-1.5 w-full rounded-lg border px-3.5 py-2.5 text-sm {{ $errors->has('ownership_description') ? 'border-red-500' : 'border-slate-300' }}"
                    >{{ old('ownership_description') }}</textarea>
                    @error('ownership_description')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                @if ($myLostItems->isNotEmpty())
                    <div>
                        <label for="lost_item_id" class="block text-sm font-medium text-slate-700">Tautkan Laporan Kehilangan Anda (Opsional)</label>
                        <select id="lost_item_id" name="lost_item_id" class="mt-1.5 w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm">
                            <option value="">Tidak ditautkan</option>
                            @foreach ($myLostItems as $lostItem)
                                <option value="{{ $lostItem->id }}" {{ (int) old('lost_item_id') === $lostItem->id ? 'selected' : '' }}>
                                    {{ $lostItem->name }} ({{ $lostItem->event_date->format('d/m/Y') }})
                                </option>
                            @endforeach
                        </select>
                        <p class="mt-1 text-xs text-slate-500">Jika barang kembali, laporan kehilangan yang ditautkan akan otomatis diselesaikan.</p>
                    </div>
                @endif

                <div>
                    <label for="evidences" class="block text-sm font-medium text-slate-700">
                        Unggah Bukti Pendukung Privat (Opsional — JPG, PNG, WEBP, PDF, maks. 4MB/file)
                    </label>
                    <input
                        id="evidences"
                        type="file"
                        name="evidences[]"
                        multiple
                        accept="image/jpeg,image/png,image/webp,application/pdf"
                        data-image-preview="claim-evidence-preview"
                        class="mt-1.5 block w-full rounded-lg border border-slate-300 p-2 text-sm"
                    >
                    <div id="claim-evidence-preview" class="mt-3 hidden grid grid-cols-2 gap-3 sm:grid-cols-4"></div>
                    @error('evidences.*')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-wrap justify-end gap-3 border-t border-slate-100 pt-5">
                    <a href="{{ route('items.show', $item) }}" class="rounded-lg border border-slate-200 px-4 py-2.5 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Batal
                    </a>
                    <button type="submit" data-loading-text="Mengirim klaim..." class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-blue-700">
                        Kirim Pengajuan Klaim
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection
