<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Revisa si el usuario ha iniciado sesión Y si es administrador.
        if (auth()->check() && auth()->user()->is_admin) {
            // 2. Si es admin, déjalo continuar a la página que pidió.
            return $next($request);
        }

        // 3. Si NO es admin, redirígelo a la página de inicio.
        return redirect('/');
    }
}