<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Permite el paso solo a usuarios autenticados con rol "admin".
     * Si no hay sesión, Fortify/auth ya redirige a /login antes de llegar aquí.
     * Si hay sesión pero el rol no es admin, se aborta con 403.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || $request->user()->rol !== 'admin') {
            abort(403, 'No tienes permisos para acceder a esta sección.');
        }

        return $next($request);
    }
}