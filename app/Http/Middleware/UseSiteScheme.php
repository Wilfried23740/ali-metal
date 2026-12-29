<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Chez un hébergeur, le chiffrement s'arrête souvent avant PHP, qui croit la page demandée en http.
 * L'adresse du site fait foi : liens, redirections et retour après connexion restent en https.
 */
class UseSiteScheme
{
    public function handle(Request $request, Closure $next): Response
    {
        if (str_starts_with((string) config('app.url'), 'https://')) {
            $request->server->set('HTTPS', 'on');
        }

        return $next($request);
    }
}
