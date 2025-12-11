<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {

        // 3. Latest News → artikel paling baru (lebih banyak)
        $latestArticles = Article::with(['category', 'user'])
            ->latest()
            ->paginate(6);

        return view('self-improvement', 'movie', 'music', 'lifestyle', compact(
            'latestArticles'
        ));
    }
}
