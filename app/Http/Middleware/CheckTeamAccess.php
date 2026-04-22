<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckTeamAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
{
    $equipo = $request->route()->parameter('equipo'); // Obtener el equipo de la ruta

    if (auth()->check() && auth()->user()->equipo != $equipo) {
        abort(403, 'Acceso denegado');
    }

    return $next($request);
}
}
