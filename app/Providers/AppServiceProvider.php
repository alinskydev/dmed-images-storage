<?php

namespace App\Providers;

use App\Controllers\ResourceController;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Route as RouteFacade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Laravel\Sanctum\Sanctum;
use Modules\User\Models\AccessToken;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Password::defaults(function () {
            return Password::min(8)
                ->max(32)
                ->letters()
                ->mixedCase()
                ->numbers()
                ->symbols();
        });

        Sanctum::usePersonalAccessTokenModel(AccessToken::class);

        RouteFacade::bind('model', function (string $value, Route $route) {
            $controller = $route->getController();
            return $controller instanceof ResourceController ? $controller->resolveRouteModel($value) : $value;
        });
    }
}
