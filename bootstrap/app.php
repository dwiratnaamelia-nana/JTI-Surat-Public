<?php

use Illuminate\Http\Request;
use App\Exceptions\AppException;
use Illuminate\Support\Facades\DB;
use App\Exceptions\Unauthenticated;
use Illuminate\Foundation\Application;
use App\Exceptions\UnprocessableEntity;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\AuthenticatedMiddleware;
use App\Http\Middleware\GuestMiddleware;
use App\Http\Middleware\StudentMiddleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->appendToGroup('guest', [
            GuestMiddleware::class,
        ]);
        $middleware->appendToGroup('authenticated', [
            AuthenticatedMiddleware::class,
        ]);
        $middleware->appendToGroup('admin', [
            AuthenticatedMiddleware::class,
            AdminMiddleware::class,
        ]);
        $middleware->appendToGroup('student', [
            AuthenticatedMiddleware::class,
            StudentMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->respond(function (Response $response, Throwable $e, Request $request) {
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }

            if (!$request->wantsJson()) {
                return $response;
            }

            $e = match (true) {
                $e instanceof ValidationException     => new UnprocessableEntity($e->errors()),
                $e instanceof AuthenticationException => new Unauthenticated($e->getMessage()),
                $e instanceof HttpException           => new AppException($e->getStatusCode(), $e->getMessage()),
                $e instanceof AppException            => $e,
                default                               => new AppException(500, $e->getMessage()),
            };

            $status = $e->getStatus();
            $production = app()->isProduction();

            $detail = $status === 500 && $production
                ? null
                : $e->getJson();

            return request()->wantsJson()
                ? response()->json($detail, $status)
                : response()->view('error', $detail, $status);
        });
    })->create();
