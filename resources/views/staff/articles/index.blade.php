@extends('layouts.dashboard', [
    'title' => 'Manajemen Artikel',
    'subtitle' => 'Panel Staff Glamping / Manajemen Artikel'
])

@section('content')
<div class="mb-7 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div>
        <p class="text-xs tracking-[0.14em] uppercase text-text-muted mb-2">
            Operasional Staf
        </p>
        <h1 class="font-display text-[clamp(1.8rem,3vw,2.5rem)] font-semibold leading-tight">
            Manajemen Artikel
        </h1>
        <p class="text-sm text-text-muted mt-2">
            Kelola artikel panduan dan edukasi wisata Atara Glamping.
        </p>
    </div>

    <a href="{{ route('staff.articles.create') }}"
       class="inline-flex items-center justify-center w-full sm:w-auto px-5 min-h-11 rounded-[10px] bg-pine-700 hover:bg-pine-600 text-white text-sm font-semibold transition-colors">
        + Tambah Artikel
    </a>
</div>

<section class="bg-surface border border-line rounded-[10px] overflow-hidden">
    <div class="p-5 border-b border-line">
        <h2 class="font-semibold text-base">Daftar Artikel</h2>
        <p class="text-xs text-text-muted mt-1">
            Total {{ $articles->total() }} artikel tersimpan.
        </p>
    </div>

    @if ($articles->isEmpty())
        <div class="p-10 text-center text-sm text-text-muted">
            Belum ada artikel.
        </div>
    @else
        {{-- Tampilan Kartu Mobile --}}
        <div class="md:hidden divide-y divide-line">
            @foreach ($articles as $article)
                <article class="p-4 space-y-3">
                    <div class="flex items-start gap-3">
                        @if ($article->thumbnail_path)
                            <img
                                src="{{ str_starts_with($article->thumbnail_path, 'articles/') ? Storage::url($article->thumbnail_path) : asset($article->thumbnail_path) }}"
                                alt="{{ $article->title }}"
                                class="w-20 h-16 object-cover rounded-md border border-line shrink-0 bg-sunken"
                            >
                        @else
                            <div class="w-20 h-16 rounded-md bg-sunken border border-line flex items-center justify-center text-xs text-text-muted shrink-0">
                                No Image
                            </div>
                        @endif
                        <div class="min-w-0 flex-1 space-y-1">
                            <h3 class="font-semibold text-sm leading-snug wrap-break-word">{{ $article->title }}</h3>
                            <p class="text-xs font-mono text-text-muted break-all">{{ $article->slug }}</p>
                            <p class="text-xs text-text-muted">
                                {{ $article->author?->name ?? '-' }} · {{ $article->created_at?->format('d/m/Y') ?? '-' }}
                            </p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 pt-1">
                        <a href="{{ route('articles.show', $article->slug) }}" target="_blank"
                           class="flex-1 inline-flex items-center justify-center min-h-11 px-3 rounded-md border border-line-strong hover:bg-sunken text-xs font-semibold">
                            Lihat
                        </a>
                        <a href="{{ route('staff.articles.edit', $article) }}"
                           class="flex-1 inline-flex items-center justify-center min-h-11 px-3 rounded-md border border-line-strong hover:bg-sunken text-xs font-semibold">
                            Edit
                        </a>
                        <form action="{{ route('staff.articles.destroy', $article) }}" method="POST" class="flex-1"
                              data-confirm="Yakin ingin menghapus artikel ini?"
                              data-confirm-title="Hapus Artikel"
                              data-confirm-label="Ya, Hapus"
                              data-confirm-tone="danger">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-full min-h-11 px-3 rounded-md border border-cancelled-fg/30 text-cancelled-fg hover:bg-cancelled-bg text-xs font-semibold">
                                Hapus
                            </button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Tampilan Tabel Desktop --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-sunken text-text-muted uppercase text-xs">
                    <tr>
                        <th class="px-5 py-3.5 font-semibold">Judul Artikel</th>
                        <th class="px-5 py-3.5 font-semibold">Penulis</th>
                        <th class="px-5 py-3.5 font-semibold">Tanggal</th>
                        <th class="px-5 py-3.5 font-semibold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line">
                    @foreach ($articles as $article)
                        <tr>
                            <td class="px-5 py-4">
                                <div class="flex items-start gap-4">
                                    @if ($article->thumbnail_path)
                                        <img
                                            src="{{ str_starts_with($article->thumbnail_path, 'articles/') ? Storage::url($article->thumbnail_path) : asset($article->thumbnail_path) }}"
                                            alt="{{ $article->title }}"
                                            class="w-20 h-16 object-cover rounded-md border border-line shrink-0 bg-sunken"
                                        >
                                    @else
                                        <div class="w-20 h-16 rounded-md bg-sunken border border-line flex items-center justify-center text-xs text-text-muted shrink-0">
                                            No Image
                                        </div>
                                    @endif
                                    <div class="min-w-0 space-y-1">
                                        <p class="font-semibold leading-5 wrap-break-word">{{ $article->title }}</p>
                                        <p class="text-xs font-mono text-text-muted break-all">{{ $article->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-text-muted">
                                {{ $article->author?->name ?? '-' }}
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-text-muted tabular-nums">
                                {{ $article->created_at?->format('d/m/Y') ?? '-' }}
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2 whitespace-nowrap">
                                    <a href="{{ route('articles.show', $article->slug) }}" target="_blank"
                                       class="inline-flex items-center min-h-10 px-3 rounded-md border border-line-strong hover:bg-sunken text-xs font-semibold">
                                        Lihat
                                    </a>
                                    <a href="{{ route('staff.articles.edit', $article) }}"
                                       class="inline-flex items-center min-h-10 px-3 rounded-md border border-line-strong hover:bg-sunken text-xs font-semibold">
                                        Edit
                                    </a>
                                    <form action="{{ route('staff.articles.destroy', $article) }}" method="POST"
                                          data-confirm="Yakin ingin menghapus artikel ini?"
                                          data-confirm-title="Hapus Artikel"
                                          data-confirm-label="Ya, Hapus"
                                          data-confirm-tone="danger">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="min-h-10 px-3 rounded-md border border-cancelled-fg/30 text-cancelled-fg hover:bg-cancelled-bg text-xs font-semibold">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-5 border-t border-line">
            {{ $articles->links() }}
        </div>
    @endif
</section>
@endsection
