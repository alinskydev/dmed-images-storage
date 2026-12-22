<?php

use App\Base\Application;
use App\Middleware\LocaleMiddleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\AccessDeniedHttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        apiPrefix: '',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->append(LocaleMiddleware::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (Throwable $e, $request) {
            $isProduction = app()->environment('production');

            if ($e instanceof NotFoundHttpException) {
                if ($e->getPrevious() instanceof ModelNotFoundException) {
                    return response()->json(['message' => __('Record not found')], 404);
                } else {
                    return response()->json(['message' => __('Page not found')], 404);
                }
            }

            if ($e instanceof AuthenticationException) {
                return response()->json(['message' => __('Unauthenticated')], 401);
            }

            if ($e instanceof AccessDeniedHttpException) {
                return response()->json([
                    'message' => $e->getMessage() ?: __('You do not have access to perform this action'),
                ], 403);
            }

            if ($e instanceof QueryException && $isProduction) {
                return response()->json(['message' => __('Invalid input data')], 400);
            }

            if ($e instanceof ValidationException) {
                return response()->json([
                    'message' => $e->getMessage(),
                    'errors' => $e->errors(),
                ], $e->status);
            }

            $message = $e->getMessage();

            if ($e instanceof ThrottleRequestsException && isset($e->getHeaders()['Retry-After'])) {
                $message = __('Try again later');
            }

            if (str_starts_with($message, 'SQLSTATE[22003]')) {
                $message = __('Value exceeds the limit');
            }

            if (str_starts_with($message, 'SQLSTATE[22P02]')) {
                $message = __('Invalid input data');
            }

            if (str_starts_with($message, 'SQLSTATE[23503]')) {
                $message = __('This record cannot be deleted because it is used in other sections');
            }

            return response()->json(
                ['message' => $message ?: __('An error occurred')],
                method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 400,
                method_exists($e, 'getHeaders') ? $e->getHeaders() : [],
            );
        });

        $exceptions->respond(function (Response $response, Throwable $e) {
            if (config('app.debug') && $response instanceof JsonResponse) {
                $response->setData([
                    ...$response->getData(true),
                    'debug' => [
                        'message' => $e->getMessage(),
                        'exception' => $e::class,
                        'file' => $e->getFile(),
                        'line' => $e->getLine(),
                        'trace' => array_map(fn($item) => Arr::except($item, 'args'), $e->getTrace()),
                    ],
                ]);
            }

            return $response;
        });
    })
    ->booting(function () {
        Route::pattern('id', '[0-9]+');
        Route::pattern('model', '[0-9]+');

        RateLimiter::for('api', function (Request $request) {
            $limit = App::environment('production') ? 300 : 1000;
            return Limit::perMinute($limit)->by($request->user()?->id ?: $request->ip());
        });

        RateLimiter::for('auth', function (Request $request) {
            $limitByIp = Limit::perMinute(5);
            $limitByUsername = $request->filled('username') ? Limit::perHour(10) : Limit::none();

            return [
                $limitByIp->by($request->path() . '|' . $request->ip()),
                $limitByUsername->by($request->path() . '|' . $request->input('username') . '|' . $request->ip()),
            ];
        });

        RateLimiter::for('upload', function (Request $request) {
            $userId = $request->user()->id;

            return [
                Limit::perMinute(30)->by("upload:minute:$userId"),
                Limit::perDay(1000)->by("upload:day:$userId"),
            ];
        });
    })
    ->create();
