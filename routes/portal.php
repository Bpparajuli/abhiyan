<?php

use App\Http\Controllers\Portal\CustomerPortalController;
use Illuminate\Support\Facades\Route;

Route::prefix('portal')->name('portal.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/register', [CustomerPortalController::class, 'showRegister'])->name('register');
        Route::post('/register', [CustomerPortalController::class, 'register'])->middleware('throttle:10,1')->name('register.submit');
    });

    Route::middleware(['auth', 'active'])->group(function () {
        Route::get('/dashboard', [CustomerPortalController::class, 'dashboard'])->name('dashboard');
        Route::put('/profile', [CustomerPortalController::class, 'updateProfile'])->name('profile.update');
    });
});
