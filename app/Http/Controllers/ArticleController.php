<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    /**
     * Tampilkan daftar artikel untuk admin.
     */
    public function index(Request $request)
    {
        $query = Article::query();

        // Pencarian judul
        if ($request->filled('search')) {
            $query->whereLike('title', '%' . $request->search . '%');
        }

        // Filter status
        if ($request->filter === 'terbit') {
            $query->where('is_published', true);
        } elseif ($request->filter === 'draft') {
            $query->where('is_published', false);
        }

        $articles = $query->orderByDesc('created_at')->paginate(8)->withQueryString();

        return view('admin.articles', compact('articles'));
    }

    /**
     * Simpan artikel baru menggunakan Form Request.
     */
    public function store(StoreArticleRequest $request)
    {
        $validated = $request->validated();
        $isPublished = $request->boolean('is_published');
        $coverPath = null;

        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        Article::create([
            'title' => trim($validated['title']),
            'summary' => trim($validated['summary']),
            'body' => trim($validated['body']),
            'cover_path' => $coverPath,
            'is_published' => $isPublished,
            'published_at' => $isPublished ? Carbon::now() : null,
        ]);

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil disimpan.');
    }

    /**
     * Perbarui artikel menggunakan Form Request.
     */
    public function update(UpdateArticleRequest $request, $id)
    {
        $article = Article::findOrFail($id);
        $validated = $request->validated();
        $isPublished = $request->boolean('is_published');
        $oldCoverPath = $article->cover_path;
        $newCoverPath = null;

        if ($request->hasFile('cover')) {
            $newCoverPath = $request->file('cover')->store('covers', 'public');
            $article->cover_path = $newCoverPath;
        }

        // Set published_at jika baru pertama kali diterbitkan
        if ($isPublished && ! $article->is_published && ! $article->published_at) {
            $article->published_at = Carbon::now();
        }

        $article->title = trim($validated['title']);
        $article->summary = trim($validated['summary']);
        $article->body = trim($validated['body']);
        $article->is_published = $isPublished;

        try {
            $article->save();
        } catch (\Throwable $exception) {
            if ($newCoverPath) {
                Storage::disk('public')->delete($newCoverPath);
            }

            throw $exception;
        }

        if ($newCoverPath && $oldCoverPath) {
            Storage::disk('public')->delete($oldCoverPath);
        }

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil diperbarui.');
    }

    /**
     * Hapus artikel.
     */
    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        $coverPath = $article->cover_path;
        $article->delete();

        if ($coverPath) {
            Storage::disk('public')->delete($coverPath);
        }

        return redirect()->route('admin.articles.index')->with('success', 'Artikel berhasil dihapus.');
    }
}
