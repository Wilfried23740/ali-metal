<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Un navigateur envoie toujours de l'UTF-8. Un texte mal encodé ferait échouer l'enregistrement en base. */
class RejectInvalidText
{
    public function handle(Request $request, Closure $next): Response
    {
        $input = [$request->query->all(), $request->request->all()];

        array_walk_recursive($input, function (mixed $value): void {
            abort_if(is_string($value) && ! mb_check_encoding($value, 'UTF-8'), 400);
        });

        return $next($request);
    }
}
