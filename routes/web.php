<?php

use Illuminate\Support\Facades\Route;

// The old static site's URLs, kept working for links and search results.
Route::permanentRedirect('index.html', '/');
foreach (['services', 'about', 'contact'] as $page) {
    Route::permanentRedirect("{$page}.html", "/{$page}/");
}
