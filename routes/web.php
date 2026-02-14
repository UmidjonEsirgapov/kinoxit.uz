<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\Admin\MovieController as AdminMovieController;

// Frontend
Route::get('/', [MovieController::class, 'index'])->name('home');
Route::get('/movie/{slug}', [MovieController::class, 'show'])->name('movies.show');
Route::get('/genre/{slug}', [MovieController::class, 'byGenre'])->name('movies.genre');
Route::get('/search', [MovieController::class, 'search'])->name('movies.search');

// Sitemap
Route::get('/sitemap.xml', function () {
    return response()->view('sitemap')->header('Content-Type', 'text/xml');
});

// Admin (auth required)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn() => view('admin.dashboard'))->name('dashboard');
    Route::resource('movies', AdminMovieController::class);
    Route::get('/tmdb/search', [AdminMovieController::class, 'searchTMDB'])->name('tmdb.search');
    Route::get('/tmdb/fetch', [AdminMovieController::class, 'fetchFromTMDB'])->name('tmdb.fetch');
});

// Laravel Breeze routes
require __DIR__.'/auth.php';
