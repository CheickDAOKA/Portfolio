<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Réserve l'administration à l'environnement local (APP_ENV=local)
 * ET aux requêtes venant de la machine elle-même.
 */
class LocalOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        // REMOTE_ADDR directement (et non $request->ip()) : les proxies étant de confiance,
        // un en-tête X-Forwarded-For forgé ne doit pas permettre de se faire passer pour 127.0.0.1.
        abort_unless(
            app()->environment('local') && in_array($request->server('REMOTE_ADDR'), ['127.0.0.1', '::1'], true),
            404
        );

        return $next($request);
    }
}
