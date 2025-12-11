<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    /**
     * Menampilkan single article berdasarkan slug.
     */
    public function show($slug)
    {
        // Ambil article berdasarkan slug
        $article = Article::with('category')->where('slug', $slug)->firstOrFail();

        // Tambah views
        $article->increment('views');

        // Data untuk widget sidebar (ambil 5 artikel terbaru)
        $latestArticles = Article::latest()->take(5)->get();

        // Data untuk artikel terkait berdasarkan kategori
        $relatedArticles = Article::where('category_id', $article->category_id)
            ->where('id', '!=', $article->id)
            ->latest()
            ->take(3)
            ->get();

        return view('article', [
            'article' => $article,
            'latestArticles' => $latestArticles,
            'relatedArticles' => $relatedArticles
        ]);
    }
}
