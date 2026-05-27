<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
            'school.scope' => \App\Http\Middleware\SchoolScopeMiddleware::class,
            'student.auth' => \App\Http\Middleware\StudentAuthMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->render(function (Throwable $e, \Illuminate\Http\Request $request) {
            if ($e instanceof \Illuminate\Session\TokenMismatchException) {
                // If the CSRF token expires during logout (or any other POST), gracefully redirect to login
                return redirect()->route('login')->with('success', 'Your session expired. You have been logged out successfully.');
            }

            if ($request->is('api/*') || $request->wantsJson() || $request->expectsJson()) {
                $status = method_exists($e, 'getStatusCode') ? $e->getStatusCode() : 500;
                // Don't leak DB errors to clients in production, but since this is local we show it
                return response()->json([
                    'error' => true,
                    'message' => $e->getMessage() ?: 'Server Error',
                    'status' => $status
                ], $status);
            }
        });
    })->create();
