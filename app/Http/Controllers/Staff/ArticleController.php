<?php

declare(strict_types=1);

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

/**
 * Mengelola CRUD artikel edukasi wisata glamping oleh Staff.
 */
class ArticleController extends Controller
{
    /**
     * Menampilkan daftar artikel.
     */
    public function index(): View
    {
        $articles = Article::query()
            ->with('author')
            ->latest()
            ->paginate(10);

        return view('staff.articles.index', compact('articles'));
    }

    /**
     * Menampilkan formulir tambah artikel.
     */
    public function create(): View
    {
        return view('staff.articles.create');
    }

    /**
     * Menyimpan artikel baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'thumbnail' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $thumbnail = $validated['thumbnail'] ?? null;
        unset($validated['thumbnail']);

        $thumbnailPath = $thumbnail?->store('articles', 'public');

        try {
            DB::transaction(function () use (
                $validated,
                $thumbnailPath,
                $request
            ): void {
                $slug = $this->generateUniqueSlug($validated['title']);

                $article = Article::create([
                    ...$validated,
                    'slug' => $slug,
                    'thumbnail_path' => $thumbnailPath,
                    'author_id' => $request->user()->id,
                ]);

                ActivityLog::record(
                    $request->user(),
                    'staff.article_created',
                    "Staff menambahkan artikel {$article->title}.",
                    $request
                );
            });
        } catch (Throwable $exception) {
            if ($thumbnailPath !== null) {
                Storage::disk('public')->delete($thumbnailPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('staff.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    /**
     * Menampilkan formulir edit artikel.
     */
    public function edit(Article $article): View
    {
        return view('staff.articles.edit', compact('article'));
    }

    /**
     * Memperbarui artikel.
     */
    public function update(
        Request $request,
        Article $article
    ): RedirectResponse {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'thumbnail' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],
        ]);

        $thumbnail = $validated['thumbnail'] ?? null;
        unset($validated['thumbnail']);

        $newThumbnailPath = $thumbnail?->store('articles', 'public');
        $oldThumbnailPath = null;

        try {
            DB::transaction(function () use (
                $article,
                $validated,
                $newThumbnailPath,
                $request,
                &$oldThumbnailPath
            ): void {
                $lockedArticle = Article::query()
                    ->lockForUpdate()
                    ->findOrFail($article->id);

                $oldThumbnailPath = $lockedArticle->thumbnail_path;

                $lockedArticle->update([
                    ...$validated,
                    'slug' => $this->generateUniqueSlug(
                        $validated['title'],
                        $lockedArticle->id
                    ),
                    'thumbnail_path' => $newThumbnailPath
                        ?? $oldThumbnailPath,
                ]);

                ActivityLog::record(
                    $request->user(),
                    'staff.article_updated',
                    "Staff memperbarui artikel {$lockedArticle->title}.",
                    $request
                );
            });
        } catch (Throwable $exception) {
            if ($newThumbnailPath !== null) {
                Storage::disk('public')->delete($newThumbnailPath);
            }

            throw $exception;
        }

        if (
            $newThumbnailPath !== null
            && $oldThumbnailPath !== null
            && str_starts_with($oldThumbnailPath, 'articles/')
        ) {
            Storage::disk('public')->delete($oldThumbnailPath);
        }

        return redirect()
            ->route('staff.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    /**
     * Menghapus artikel.
     */
    public function destroy(
        Request $request,
        Article $article
    ): RedirectResponse {
        $thumbnailPath = null;

        DB::transaction(function () use (
            $article,
            $request,
            &$thumbnailPath
        ): void {
            $lockedArticle = Article::query()
                ->lockForUpdate()
                ->findOrFail($article->id);

            $thumbnailPath = $lockedArticle->thumbnail_path;
            $articleTitle = $lockedArticle->title;

            $lockedArticle->delete();

            ActivityLog::record(
                $request->user(),
                'staff.article_deleted',
                "Staff menghapus artikel {$articleTitle}.",
                $request
            );
        });

        if (
            $thumbnailPath !== null
            && str_starts_with($thumbnailPath, 'articles/')
        ) {
            Storage::disk('public')->delete($thumbnailPath);
        }

        return redirect()
            ->route('staff.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }

    /**
     * Membuat slug unik berdasarkan judul artikel.
     */
    private function generateUniqueSlug(
        string $title,
        ?int $exceptId = null
    ): string {
        $baseSlug = Str::slug($title);

        if ($baseSlug === '') {
            $baseSlug = 'artikel';
        }

        $slug = $baseSlug;
        $counter = 1;

        while (
            Article::query()
                ->where('slug', $slug)
                ->when(
                    $exceptId !== null,
                    fn ($query) => $query->where('id', '!=', $exceptId)
                )
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
