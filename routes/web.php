<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AnimeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminAuthController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/anime', [AnimeController::class, 'index'])->name('anime.index');
Route::get('/anime/{id}', [AnimeController::class, 'show'])->name('anime.show');
Route::get('/anime/{animeId}/episode/{episodeNumber}', [AnimeController::class, 'episode'])->name('anime.episode');
Route::get('/watchlist', function() {
    return view('watchlist');
})->name('watchlist');

// API Routes for AJAX
Route::get('/api/ads', [AdminController::class, 'getAds']);

// Admin Authentication Routes
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// Admin Panel Routes (Protected)
Route::middleware('admin.auth')->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    
    // Anime Management
    Route::get('/admin/anime', [AdminController::class, 'animeIndex'])->name('admin.anime.index');
    Route::get('/admin/anime/create', [AdminController::class, 'animeCreate'])->name('admin.anime.create');
    Route::post('/admin/anime', [AdminController::class, 'animeStore'])->name('admin.anime.store');
    Route::get('/admin/anime/{id}/edit', [AdminController::class, 'animeEdit'])->name('admin.anime.edit');
    Route::put('/admin/anime/{id}', [AdminController::class, 'animeUpdate'])->name('admin.anime.update');
    Route::delete('/admin/anime/{id}', [AdminController::class, 'animeDestroy'])->name('admin.anime.destroy');
    
    // Episode Management
    Route::get('/admin/episodes', [AdminController::class, 'episodesIndex'])->name('admin.episodes.index');
    Route::get('/admin/episodes/create', [AdminController::class, 'episodeCreate'])->name('admin.episodes.create');
    Route::post('/admin/episodes', [AdminController::class, 'episodeStore'])->name('admin.episodes.store');
    Route::get('/admin/episodes/{id}/edit', [AdminController::class, 'episodeEdit'])->name('admin.episodes.edit');
    Route::put('/admin/episodes/{id}', [AdminController::class, 'episodeUpdate'])->name('admin.episodes.update');
    Route::delete('/admin/episodes/{id}', [AdminController::class, 'episodeDestroy'])->name('admin.episodes.destroy');
    
    // Ad Management
    Route::get('/admin/ads', [AdminController::class, 'adsIndex'])->name('admin.ads.index');
    Route::get('/admin/ads/create', [AdminController::class, 'adCreate'])->name('admin.ads.create');
    Route::post('/admin/ads', [AdminController::class, 'adStore'])->name('admin.ads.store');
    Route::get('/admin/ads/{id}/edit', [AdminController::class, 'adEdit'])->name('admin.ads.edit');
    Route::put('/admin/ads/{id}', [AdminController::class, 'adUpdate'])->name('admin.ads.update');
    Route::delete('/admin/ads/{id}', [AdminController::class, 'adDestroy'])->name('admin.ads.destroy');
    
    // Other Admin Routes
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/admin/settings', [AdminController::class, 'settings'])->name('admin.settings');
});

// Error Pages
Route::fallback(function () {
    return view('errors.404');
});