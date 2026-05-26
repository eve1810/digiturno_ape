<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AsesorAuth
{
    public function handle(Request $request, Closure $next)
    {
        if (!session('asesor_id')) {
            return redirect()->route('asesor.login')
                ->with('error', 'Debe iniciar sesión para acceder al panel.');
        }

        return $next($request);
    }
}
