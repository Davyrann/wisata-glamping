@extends('layouts.dashboard')

@section('title', 'Edit Artikel')

@section('content')
<div class="max-w-4xl space-y-6">
    <div>
        <a href="{{ route('staff.articles.index') }}"
           class="text-sm text-muted-stone hover:text-primary">
            &larr; Kembali ke daftar artikel
        </a>

        <h1 class="text-2xl font-bold text-primary mt-3">Edit Artikel</h1>
        <p class="text-sm text-muted-stone mt-1">
            Perbarui informasi artikel yang sudah tersedia.
        </p>
    </div>

    @if ($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-800 text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('staff.articles.update', $article) }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white border border-border-subtle p-6 space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label for="title" class="block text-sm font-semibold text-primary mb-2">
                Judul Artikel
            </label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title', $article->title) }}"
                required
                maxlength="255"
                class="w-full border border-border-subtle px-4 py-3 text-sm focus:outline-none focus:border-primary"
            >
            @error('title')
                <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-semibold text-primary mb-2">
                Thumbnail Saat Ini
            </label>

            @if ($article->thumbnail_path)
                <img
                    src="{{ str_starts_with($article->thumbnail_path, 'articles/') ? \Illuminate\Support\Facades\Storage::url($article->thumbnail_path) : asset($article->thumbnail_path) }}"
                    alt="{{ $article->title }}"
                    class="w-64 aspect-video object-cover border border-border-subtle mb-3"
                >
            @else
                <p class="text-sm text-muted-stone mb-3">Belum ada thumbnail.</p>
            @endif

            <label for="thumbnail" class="block text-sm font-semibold text-primary mb-2">
                Ganti Thumbnail (Opsional)
            </label>
            <input
                type="file"
                id="thumbnail"
                name="thumbnail"
                accept=".jpg,.jpeg,.png,.webp"
                class="w-full border border-border-subtle px-4 py-3 text-sm"
            >
            <p class="text-xs text-muted-stone mt-2">
                Format JPG, JPEG, PNG, atau WEBP. Maksimal 5 MB.
                Kosongkan jika tidak ingin mengganti gambar.
            </p>
            @error('thumbnail')
                <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="content" class="block text-sm font-semibold text-primary mb-2">
                Isi Artikel
            </label>
            <textarea
                id="content"
                name="content"
                rows="14"
                required
                class="w-full border border-border-subtle px-4 py-3 text-sm leading-relaxed focus:outline-none focus:border-primary"
            >{{ old('content', $article->content) }}</textarea>
            @error('content')
                <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
            @enderror
            <p class="text-xs text-muted-stone mt-2">
                Pisahkan paragraf menggunakan baris kosong.
            </p>
        </div>

        <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-border-subtle">
            <a href="{{ route('staff.articles.index') }}"
               class="px-5 py-3 text-center border border-border-subtle text-sm font-semibold text-primary hover:bg-canvas">
                Batal
            </a>

            <button type="submit"
                    class="px-5 py-3 bg-primary text-white text-sm font-semibold hover:opacity-90">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection
