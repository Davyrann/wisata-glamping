@extends('layouts.dashboard')

@section('title', 'Manajemen Artikel')

@section('content')
<div class="space-y-6">
    {{-- Header halaman --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-primary">Manajemen Artikel</h1>
            <p class="text-sm text-muted-stone mt-1">
                Kelola artikel dan informasi wisata Atara Glamping.
            </p>
        </div>

        <a href="{{ route('staff.articles.create') }}"
           class="inline-flex items-center justify-center px-5 py-3 bg-primary text-white text-sm font-semibold hover:opacity-90">
            + Tambah Artikel
        </a>
    </div>

    {{-- Notifikasi --}}
    @if (session('success'))
        <div class="p-4 bg-green-50 border border-green-200 text-green-800 text-sm">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="p-4 bg-red-50 border border-red-200 text-red-800 text-sm">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 bg-red-50 border border-red-200 text-red-800 text-sm">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Tabel artikel --}}
    <div class="bg-white border border-border-subtle overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-canvas text-muted-stone uppercase text-xs">
                    <tr>
                        <th class="px-5 py-4 min-w-[320px]">Judul Artikel</th>
                        <th class="px-5 py-4 min-w-[140px]">Penulis</th>
                        <th class="px-5 py-4 min-w-[120px]">Tanggal</th>
                        <th class="px-5 py-4 text-right min-w-[160px]">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-border-subtle">
                    @forelse ($articles as $article)
                        <tr class="hover:bg-canvas/50">
                            {{-- Judul, thumbnail, dan slug --}}
                            <td class="px-5 py-4">
                                <div class="flex items-start gap-4 min-w-[300px]">
                                    @if ($article->thumbnail_path)
                                        <img
                                            src="{{ str_starts_with($article->thumbnail_path, 'articles/') ? \Illuminate\Support\Facades\Storage::url($article->thumbnail_path) : asset($article->thumbnail_path) }}"
                                            alt="{{ $article->title }}"
                                            class="w-20 h-16 object-cover border border-border-subtle shrink-0"
                                        >
                                    @else
                                        <div class="w-20 h-16 bg-canvas border border-border-subtle flex items-center justify-center text-xs text-muted-stone shrink-0">
                                            No Image
                                        </div>
                                    @endif

                                    <div class="min-w-0 space-y-2">
                                        <p class="font-semibold text-primary leading-5 break-words">
                                            {{ $article->title }}
                                        </p>

                                        <div class="text-xs text-muted-stone break-all">
                                            <span class="font-medium">Slug:</span>
                                            {{ $article->slug }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            {{-- Penulis --}}
                            <td class="px-5 py-4 whitespace-nowrap text-gray-700">
                                {{ $article->author?->name ?? '-' }}
                            </td>

                            {{-- Tanggal --}}
                            <td class="px-5 py-4 whitespace-nowrap text-gray-700">
                                {{ $article->created_at?->format('d/m/Y') ?? '-' }}
                            </td>

                            {{-- Aksi --}}
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-3 whitespace-nowrap">
                                    <a href="{{ route('articles.show', $article->slug) }}"
                                       target="_blank"
                                       class="text-blue-700 hover:underline">
                                        Lihat
                                    </a>

                                    <a href="{{ route('staff.articles.edit', $article) }}"
                                       class="text-primary hover:underline">
                                        Edit
                                    </a>

                                    <form action="{{ route('staff.articles.destroy', $article) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus artikel ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="text-red-600 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-10 text-center text-muted-stone">
                                Belum ada artikel.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="p-5 border-t border-border-subtle">
            {{ $articles->links() }}
        </div>
    </div>
</div>
@endsection
