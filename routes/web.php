<?php

use App\Http\Controllers\EpisodeController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PlaylistController;
use App\Http\Controllers\PodcastController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sobre', [HomeController::class, 'about'])->name('about');
Route::get('/episodios', [EpisodeController::class, 'index'])->name('episodes.index');
Route::get('/guardados', [EpisodeController::class, 'saved'])->name('episodes.saved');
Route::get('/playlists', [PlaylistController::class, 'index'])->name('playlists.index');
Route::get('/episodios/{episode:slug}', [EpisodeController::class, 'show'])->name('episodes.show');
Route::get('/podcasts/{podcast:slug}', [PodcastController::class, 'show'])->name('podcasts.show');

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
})->name('fallback');
