<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Agregamos la validación por tu correo específico
        $adminEmail = 'benjalpz01@icloud.com'; 

        if (auth()->check() && auth()->user()->email === $adminEmail) {
            return $next($request);
        }

       // Cambia la línea 23 por esto para debugear:
abort(403, 'Intentaste entrar con: ' . (auth()->user()->email ?? 'Nadie logueado'));
    }
}