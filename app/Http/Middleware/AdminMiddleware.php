<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Verifica si el usuario está autenticado y si cuenta con el rol de administrador
        if (Auth::check() && Auth::user()->isAdmin()) {
            return $next($request);
        }

        // Respuesta en formato JSON para las peticiones de la API REST
        return response()->json([
            'error' => 'Forbidden',
            'message' => 'Acceso denegado. Se requieren privilegios de administrador para modificar los catálogos del sistema.'
        ], 403);
    }
}