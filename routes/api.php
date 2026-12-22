<?php

use App\Middleware\IdempotencyMiddleware;
use Illuminate\Support\Facades\Route;

Route::middleware([
    'api',
    'throttle:api',
    IdempotencyMiddleware::class,
])->group(glob(base_path('http/*/routes.php')));
