<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'create'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'auth'])
        ->name('login.auth');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [\App\Http\Controllers\ReviewsController::class, 'index'])->name('home');
    Route::get('/reviews', [\App\Http\Controllers\ReviewsController::class, 'index'])->name('home');
    Route::get('/settings', [\App\Http\Controllers\SettingsController::class, 'index'])->name('settings.index');
    Route::post('/settings', [\App\Http\Controllers\SettingsController::class, 'store'])->name('settings.store');
});

require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
