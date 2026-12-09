<?php

use App\Http\Controllers\CollectionController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sobre', [HomeController::class, 'about'])->name('about');
Route::get('/episodios', [ProductController::class, 'index'])->name('episodes.index');
Route::get('/guardados', [ProductController::class, 'saved'])->name('episodes.saved');
Route::get('/playlists', [PlaylistController::class, 'index'])->name('playlists.index');
Route::get('/episodios/{product:slug}', [ProductController::class, 'show'])->name('episodes.show');
Route::get('/temas/{collection:slug}', [CollectionController::class, 'show'])->name('collections.show');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});
