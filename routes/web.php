<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CommentController;
use Illuminate\Support\Facades\Route;

// Home Page
Route::get('/', [HomeController::class, 'index'])->name('home');

// Single News Page
Route::get('/article/{slug}', [ArticleController::class, 'show'])->name('article.show');

// Category Page
Route::get('/movie', [CategoryController::class, 'movie'])->name('movie');

Route::get('/music', [CategoryController::class, 'music'])->name('music');

Route::get('/lifestyle', [CategoryController::class, 'lifestyle'])->name('lifestyle');

Route::get('self-improvement', [CategoryController::class, 'self-improvement'])->name('self-improvement');

Route::post('/comments', [CommentController::class, 'store'])->name('comment.store');

// ===============================
//  Example: If Later You Want Controller
// ===============================
//
// Route::get('/', [PageController::class, 'index']);
// Route::get('/category/{slug}', [PageController::class, 'category']);
// Route::get('/news/{slug}', [PageController::class, 'single']);
// Route::get('/contact', [PageController::class, 'contact']);
//
// ===============================

