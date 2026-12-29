<?php

use App\Http\Middleware\EnsureAdmin;
use App\Http\Middleware\RejectInvalidText;
use App\Http\Middleware\SecurityHeaders;
use App\Http\Middleware\UseSiteScheme;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: [__DIR__.'/../routes/web.php', __DIR__.'/../routes/auth.php', __DIR__.'/../routes/admin.php'],
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Refuse un faux nom de domaine, qui se retrouverait dans les liens envoyés par email. Seuls APP_URL et ses sous-domaines passent.
        $middleware->trustHosts();
        $middleware->prepend(UseSiteScheme::class);
        $middleware->append(SecurityHeaders::class);
        $middleware->web(append: RejectInvalidText::class);
        $middleware->alias(['admin' => EnsureAdmin::class]);
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(fn () => route('admin.dashboard'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
