@extends('layouts.dashboard', [
    'title' => 'Edit Artikel',
    'subtitle' => 'Panel Staff Glamping / Edit Artikel'
])

@section('content')
<div class="max-w-3xl">
    <div class="mb-6">
        <a href="{{ route('staff.articles.index') }}" class="text-xs font-semibold text-pine-700 hover:underline inline-flex items-center min-h-10">
            ← Kembali ke daftar artikel
        </a>
        <h1 class="font-display text-2xl font-semibold mt-1">Edit Artikel</h1>
        <p class="text-sm text-text-muted mt-1">Perbarui informasi artikel yang sudah tersedia.</p>
    </div>

    <form action="{{ route('staff.articles.update', $article) }}" method="POST" enctype="multipart/form-data"
          class="bg-surface border border-line rounded-[10px] p-5 sm:p-7 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block text-sm font-semibold mb-2">Judul Artikel</label>
            <input type="text" id="title" name="title" value="{{ old('title', $article->title) }}" required maxlength="255"
                   class="w-full min-h-11 rounded-md border border-line-strong bg-surface px-3.5 text-sm focus:outline-2 focus:outline-pine-700">
            @error('title') <p class="text-danger text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <p class="block text-sm font-semibold mb-2">Thumbnail Saat Ini</p>
            @if ($article->thumbnail_path)
                <img
                    src="{{ str_starts_with($article->thumbnail_path, 'articles/') ? Storage::url($article->thumbnail_path) : asset($article->thumbnail_path) }}"
                    alt="{{ $article->title }}"
                    class="w-64 max-w-full aspect-video object-cover rounded-md border border-line mb-3 bg-sunken"
                >
            @else
                <p class="text-sm text-text-muted mb-3">Belum ada thumbnail.</p>
            @endif

            <label for="thumbnail" class="block text-sm font-semibold mb-2">Ganti Thumbnail (Opsional)</label>
            <input type="file" id="thumbnail" name="thumbnail" accept=".jpg,.jpeg,.png,.webp"
                   class="w-full rounded-md border border-line-strong bg-surface px-3.5 py-2.5 text-sm">
            <p class="text-xs text-text-muted mt-1.5">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB. Kosongkan jika tidak ingin mengganti gambar.
            </p>
            @error('thumbnail') <p class="text-danger text-xs mt-1.5">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="content" class="block text-sm font-semibold mb-2">Isi Artikel</label>
            <textarea id="content" name="content" rows="12" required
                      class="w-full rounded-md border border-line-strong bg-surface p-3.5 text-sm leading-relaxed focus:outline-2 focus:outline-pine-700">{{ old('content', $article->content) }}</textarea>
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
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
