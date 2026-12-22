<?php

namespace App\Helpers;

use Illuminate\Routing\RouteCollection;

class RouteHelper
{
    public static function fullRouteNames(RouteCollection $routes): void
    {
        foreach ($routes as $route) {
            $name = $route->getName();

            if (!$name) continue;

            $prefix = str_replace('/', '.', trim($route->getPrefix() ?? '', '/'));
            $full = trim(($prefix !== '' ? $prefix . '.' : '') . $name, '.');

            if ($full !== $name) {
                $route->setAction(array_merge($route->getAction(), [
                    'as' => $full,
                ]));
            }
        }

        $routes->refreshNameLookups();
        $routes->refreshActionLookups();
    }
}
