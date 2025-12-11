<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // 1. Hero Slider → 3 artikel terbaru
        $heroArticles = Article::with('category')
            ->latest()
            ->take(3)
            ->get();

        // 2. Featured (Artikel populer — sementara random / nanti bisa pakai views/likes)
        $featuredArticles = Article::where('is_featured', true)
            ->latest()
            ->take(5)
            ->get();

        // 3. Latest News → artikel paling baru (lebih banyak)
        $latestArticles = Article::with(['category'])
            ->latest()
            ->paginate(6);

        return view('index', compact(
            'heroArticles',
            'featuredArticles',
            'latestArticles'
        ));
    }
}
