<?php

use App\Http\Controllers\Api\FactoryProjectController;
use App\Http\Controllers\Api\OnboardingStepController;
use App\Http\Middleware\EnsureFactoryToken;
use Illuminate\Support\Facades\Route;

Route::middleware(EnsureFactoryToken::class)->prefix('factory')->name('api.factory.')->group(function (): void {
    Route::get('projects', [FactoryProjectController::class, 'index'])->name('projects.index');
    Route::get('onboarding', [OnboardingStepController::class, 'index'])->name('onboarding.index');
    Route::put('onboarding/{project:slug}/{type}', [OnboardingStepController::class, 'update'])->name('onboarding.update');
});
