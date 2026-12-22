<?php

use Http\Common\Auth\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')
    ->middleware('throttle:auth')
    ->group(function () {
        Route::post('register', [AuthController::class, 'register'])->name('register');
        Route::post('login', [AuthController::class, 'login'])->name('login');
        Route::post('logout', [AuthController::class, 'logout'])
            ->middleware(['auth:sanctum'])
            ->name('logout');
    });
