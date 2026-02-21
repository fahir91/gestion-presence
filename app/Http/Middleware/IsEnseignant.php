<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsEnseignant
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
         // Vérifie que l'utilisateur est connecté et qu'il est enseignant
        if (Auth::check() && Auth::user()->role === 'enseignant' || Auth::user()->role === 'admin') {
            return $next($request); // l'utilisateur est enseignant, on continue
        }

        // Sinon on bloque l'accès
        abort(403, 'Accès refusé : Enseignant uniquement.');
    }
}
