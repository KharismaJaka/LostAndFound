<?php

use App\Exceptions\DomainException;
use App\Http\Middleware\EnsureAccountIsActive;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'role' => RoleMiddleware::class,
            'active' => EnsureAccountIsActive::class,
        ]);

        $middleware->redirectUsersTo(function (Request $request): string {
            $user = $request->user();
            if (! $user) {
                return route('home');
            }

            if (! $user->isActive()) {
                return route('account.status');
            }

            return match (true) {
                $user->isAdmin() => route('admin.dashboard'),
                $user->isSatpam() => route('satpam.dashboard'),
                default => route('user.dashboard'),
            };
        });
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        $exceptions->render(function (DomainException $e, Request $request) {
            if ($request->is('api/*') || $request->expectsJson()) {
                return response()->json([
                    'message' => $e->getMessage(),
                ], $e->statusCode);
            }

            if ($e->statusCode === 403) {
                abort(403, $e->getMessage());
            }

            return back()->withInput()->with('error', $e->getMessage());
        });
    })->create();
