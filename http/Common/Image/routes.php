<?php

use Http\Common\Image\Controllers\ImageController;
use Illuminate\Support\Facades\Route;

Route::prefix('image')
    ->group(function () {
        Route::prefix('image')
            ->group(function () {
                Route::get('{model}/file', [ImageController::class, 'file'])
                    ->middleware('signed:relative')
                    ->name('file');
            });
    });
