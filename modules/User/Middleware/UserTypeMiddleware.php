<?php

namespace Modules\User\Middleware;

use Illuminate\Http\Request;
use Modules\User\Enums\UserTypeEnum;
use Symfony\Component\HttpFoundation\Response;

class UserTypeMiddleware
{
    public function handle(Request $request, \Closure $next, string $type): Response
    {
        if (user()->type !== $type) {
            abort(403, __('This section is not available for your account type'));
        }

        return $next($request);
    }

    public static function for(UserTypeEnum $type): string
    {
        return static::class . ':' . $type->value;
    }
}
