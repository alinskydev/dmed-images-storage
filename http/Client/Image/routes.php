<?php

use Http\Client\Image\Controllers\ImageController;
use Illuminate\Support\Facades\Route;

Route::prefix('image')
    ->group(function () {
        Route::prefix('image')
            ->group(function () {
                Route::get('{model}/download', [ImageController::class, 'download'])->name('download');

                Route::apiResource('', ImageController::class)
                    ->only(['index', 'show', 'create', 'delete'])
                    ->middlewareFor('create', 'throttle:upload');
            });
    });
