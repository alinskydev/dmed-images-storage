<?php

use App\Middleware\IdempotencyMiddleware;
use Illuminate\Support\Facades\Route;
use Modules\User\Enums\UserTypeEnum;
use Modules\User\Middleware\UserTypeMiddleware;

Route::middleware([
    'api',
    'throttle:api',
])->group(function () {
    Route::prefix('admin')
        ->middleware([
            'auth:sanctum',
            UserTypeMiddleware::for(UserTypeEnum::ADMIN),
            IdempotencyMiddleware::class,
        ])
        ->group(glob(base_path('http/Admin/*/routes.php')));

    Route::prefix('client')
        ->middleware([
            'auth:sanctum',
            UserTypeMiddleware::for(UserTypeEnum::CLIENT),
            IdempotencyMiddleware::class,
        ])
        ->group(glob(base_path('http/Client/*/routes.php')));

    Route::prefix('common')
        ->group(glob(base_path('http/Common/*/routes.php')));
});
