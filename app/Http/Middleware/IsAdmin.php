<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Vérifie que l'utilisateur est connecté et qu'il est admin
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request); // l'utilisateur est admin, on continue
        }

        // Sinon on bloque l'accès
        abort(403, 'Accès refusé : Admin uniquement.');
    }
}
