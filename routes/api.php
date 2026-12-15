<?php

use App\Http\Controllers\Api\FactoryProjectController;
use App\Http\Middleware\EnsureFactoryToken;
use Illuminate\Support\Facades\Route;

Route::get('/factory/projects', [FactoryProjectController::class, 'index'])
    ->middleware(EnsureFactoryToken::class)
    ->name('api.factory.projects.index');
