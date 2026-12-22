<?php

use Illuminate\Support\Facades\Route;

Route::middleware([
    'api',
    'throttle:api',
])->group(glob(base_path('http/*/routes.php')));
