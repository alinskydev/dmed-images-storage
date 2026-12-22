<?php

namespace App\Providers;

use App\Controllers\ResourceController;
use App\Helpers\RouteHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Routing\Route;
use Illuminate\Support\Facades\Route as RouteFacade;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Laravel\Sanctum\Sanctum;
use Modules\User\Models\AccessToken;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(ImageManager::class, fn() => new ImageManager(new Driver()));
    }

    public function boot(): void
    {
        $this->registerDeprecationHandler();

        if ($this->app->environment(['local', 'testing'])) {
            Model::preventLazyLoading();
        }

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

        $this->app->booted(function () {
            if (!$this->app->routesAreCached()) {
                RouteHelper::fullRouteNames($this->app['router']->getRoutes());
            }
        });
    }

    private function registerDeprecationHandler(): void
    {
        if (!app()->isProduction()) {
            $previousHandler = set_error_handler(function ($level, $message, $file, $line) use (&$previousHandler) {
                if ($level !== E_DEPRECATED && $level !== E_USER_DEPRECATED) {
                    return $previousHandler($level, $message, $file, $line);
                }

                if (str_contains(str_replace('\\', '/', $file), 'vendor/laravel/framework/src/Illuminate')) {
                    return true;
                }

                throw new \ErrorException($message, 0, $level, $file, $line);
            });
        }
    }
}
