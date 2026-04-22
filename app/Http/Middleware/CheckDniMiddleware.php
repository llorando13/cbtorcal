<?php

namespace App\Http\Middleware;

use App\Models\Permitidos;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckDniMiddleware
{
    public function handle($request, Closure $next)
    {
        $tipoUsuario = $request->input('rol');

        if ($tipoUsuario == 'entrenador') {
            $telefono = $request->input('telefono');

            $usuario = Permitidos::where('telefono', $telefono)->first();

            if (!$usuario) {
                return abort(403, 'Acceso no autorizado');
            }
        }

        return $next($request);
    }
}
