<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Permitir acceso si el usuario tiene rol 'admin' o 'angel'
        if (!$request->user() || !$request->user()->hasAnyRole(['admin', 'angel', 'club','junta'])) {
            abort(403, 'Acceso denegado');
        }

        return $next($request);
    }
}
