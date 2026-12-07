<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    /**
     * Tampilkan landing page publik.
     */
    public function landing()
    {
        // Pilih buah yang tersedia untuk beranda.
        $featuredProducts = Product::availableForSale()->where('stock', '>', 0)
            ->with('reviews')
            ->orderBy('name')
            ->get()
            ->unique('category_id')
            ->take(6)
            ->values();

        // 3 artikel terbit terbaru
        $latestArticles = Article::where('is_published', true)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        // Ulasan pembeli riil untuk testimoni
        $customerReviews = Review::with(['user', 'product'])
            ->where('rating', '>=', 4)
            ->orderByDesc('created_at')
            ->take(3)
            ->get();

        return view('landing', compact('featuredProducts', 'latestArticles', 'customerReviews'));
    }

    /**
     * Tampilkan arsip artikel publik.
     */
    public function articlesIndex(Request $request)
    {
        $query = Article::where('is_published', true);

        if ($request->filled('search')) {
            $query->whereLike('title', '%' . $request->search . '%');
        }

        $articles = $query->orderByDesc('published_at')->paginate(9);

        return view('articles.index', compact('articles'));
    }

    /**
     * Tampilkan detail artikel publik.
     */
    public function articlesShow($id)
    {
        $article = Article::where('is_published', true)->findOrFail($id);

        $relatedArticles = Article::where('is_published', true)
            ->where('id', '!=', $id)
            ->orderByDesc('published_at')
            ->take(3)
            ->get();

        return view('articles.show', compact('article', 'relatedArticles'));
    }
}
