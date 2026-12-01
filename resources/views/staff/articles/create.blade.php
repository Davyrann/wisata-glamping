@extends('layouts.dashboard', [
    'title' => 'Tambah Artikel',
    'subtitle' => 'Panel Staff Glamping / Tambah Artikel'
])

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('staff.articles.index') }}" class="text-xs font-semibold text-pine-700 hover:underline inline-flex items-center min-h-10">
            ← Kembali ke daftar artikel
        </a>
        <h1 class="font-display text-2xl font-semibold mt-1">Tambah Artikel</h1>
        <p class="text-sm text-text-muted mt-1">
            Isi informasi artikel panduan wisata yang akan ditampilkan di halaman publik.
        </p>
    </div>

    <form action="{{ route('staff.articles.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-surface border border-line rounded-[10px] p-5 sm:p-7 space-y-5">
        @csrf

        <div>
            <label for="title" class="block text-sm font-semibold mb-2">Judul Artikel</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required maxlength="255"
                   placeholder="Contoh: Tips Menikmati Liburan Glamping"
                   class="w-full min-h-11 rounded-md border border-line-strong bg-surface px-3.5 text-sm focus:outline-2 focus:outline-pine-700">
            @error('title') <p class="text-danger text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="thumbnail" class="block text-sm font-semibold mb-2">Thumbnail Artikel</label>
            <input type="file" id="thumbnail" name="thumbnail" accept=".jpg,.jpeg,.png,.webp"
                   class="w-full rounded-md border border-line-strong bg-surface px-3.5 py-2.5 text-sm">
            <p class="text-xs text-text-muted mt-1.5">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB. Boleh dikosongkan.
            </p>
            @error('thumbnail') <p class="text-danger text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="content" class="block text-sm font-semibold mb-2">Isi Artikel</label>
            <textarea id="content" name="content" rows="12" required
                      placeholder="Tuliskan isi artikel di sini..."
                      class="w-full rounded-md border border-line-strong bg-surface p-3.5 text-sm leading-relaxed focus:outline-2 focus:outline-pine-700">{{ old('content') }}</textarea>
            @error('content') <p class="text-danger text-xs mt-1.5">{{ $message }}</p> @enderror
            <p class="text-xs text-text-muted mt-1.5">Pisahkan paragraf menggunakan baris kosong.</p>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-line">
            <a href="{{ route('staff.articles.index') }}"
               class="inline-flex items-center justify-center min-h-11 px-5 rounded-[10px] border border-line-strong text-sm font-semibold hover:bg-sunken">
                Batal
            </a>
            <button type="submit"
                    class="min-h-11 px-5 rounded-[10px] bg-pine-700 hover:bg-pine-600 text-white text-sm font-semibold transition-colors">
                Simpan Artikel
            </button>
        </div>
    </form>
</div>
@endsection
