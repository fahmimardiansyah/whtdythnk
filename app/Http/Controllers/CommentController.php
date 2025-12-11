<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    /**
     * Menampilkan single article berdasarkan slug.
     */
    public function store(Request $request)
    {
        $request->validate([
            'article_id' => 'required|exists:articles,id',
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        Comment::create([
            'article_id' => $request->article_id,
            'name' => $request->name,
            'email' => $request->email,
            'message' => $request->message,
        ]);

        return back()->with('success', 'Komentar berhasil dikirim!');
    }
}
