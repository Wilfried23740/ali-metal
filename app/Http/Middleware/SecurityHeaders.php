<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->add([
            'X-Content-Type-Options' => 'nosniff',
            'X-Frame-Options' => 'SAMEORIGIN',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), geolocation=(), microphone=()',
        ]);

        if (app()->isProduction() && str_starts_with((string) config('app.url'), 'https://')) {
            $response->headers->set('Strict-Transport-Security', 'max-age=15552000');
        }

        if (config('app.search_hidden')) {
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        // Le serveur de développement de Vite et la page d'erreur détaillée utilisent des scripts en ligne.
        if (! Vite::isRunningHot() && ! ($response->isServerError() && config('app.debug'))) {
            $response->headers->set('Content-Security-Policy', $this->policy());
        }

        return $response;
    }

    /** Aucun script en ligne ni externe. Alpine évalue ses expressions, d'où « unsafe-eval ». */
    private function policy(): string
    {
        $site = rtrim((string) config('app.url'), '/');

        return implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-eval'",
            "style-src 'self' 'unsafe-inline'",
            "img-src 'self' data: blob: $site",
            "font-src 'self'",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'self'",
        ]);
    }
}
