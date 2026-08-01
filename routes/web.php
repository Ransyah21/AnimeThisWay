<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimeController;

// 1. Halaman Utama / Home
Route::get('/', [AnimeController::class, 'index'])->name('home');

// 2. Halaman Static (About & Tools)
Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/local-player', function () {
    return view('local-player');
});

// 3. Detail Anime
Route::get('/anime/{slug}', [AnimeController::class, 'show'])->name('anime.show');

// 4. Halaman Nonton / Watch Episode
Route::get('/watch/{slug}/episode-{eps}', [AnimeController::class, 'watch'])->name('watch');

// 5. Route Streaming Video & Subtitle HDD
Route::get('/stream-video/{slug}/{filename}', [AnimeController::class, 'streamVideo'])->name('stream.video');
Route::get('/stream-subtitle/{slug}/{eps}', [AnimeController::class, 'streamSubtitle'])->name('stream.subtitle');
Route::get('/offline-shell', function () {
    return view('offline-shell');
})->name('offline.shell');