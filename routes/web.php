<?php

use App\Http\Controllers\Auth\GoogleAuthController;
use Illuminate\Support\Facades\Route;

Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

// The old static site's URLs, kept working for links and search results.
Route::permanentRedirect('index.html', '/');
foreach (['services', 'about', 'contact'] as $page) {
    Route::permanentRedirect("{$page}.html", "/{$page}/");
}
