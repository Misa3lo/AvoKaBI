<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Verificamos si el usuario es administrador
        // Nota: Asegúrate de que 'role' esté en tu tabla de usuarios
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        // Si no es admin, lo regresamos con un error
        return redirect()->route('inicio')->with('error', 'Acceso denegado. Se requieren permisos de administrador.');
    }
}
