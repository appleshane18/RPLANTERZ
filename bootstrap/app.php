<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Needed for Cloudflare/ngrok HTTPS tunnels + future reverse proxies.
        // Without this, CSS/JS become http:// on an https:// page (mixed content = broken design).
        $middleware->trustProxies(at: '*');

        // Already signed-in users opening /login should go to their portal, not Home.
        $middleware->redirectUsersTo(function (Request $request) {
            $role = strtolower((string) ($request->user()?->role ?? ''));

            return match ($role) {
                'owner' => '/owner/dashboard',
                'cashier' => '/cashier/pos',
                'checker' => '/checker/inventory',
                default => '/login?role=employee',
            };
        });

        $middleware->redirectGuestsTo('/login?role=employee');

        // register the aliases for our custom middlewares
        $middleware->alias([
            'role' => \App\Http\Middleware\CheckRole::class,
            'password.change' => \App\Http\Middleware\EnsurePasswordIsChanged::class,
            'force.password.change' => \App\Http\Middleware\EnsurePasswordIsChanged::class,
        ]);

        // automatic check the password change in all web routes
        $middleware->web(append: [
            \App\Http\Middleware\EnsurePasswordIsChanged::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn(Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
