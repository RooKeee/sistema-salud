<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRol
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!session('usuario_id')) {
            return redirect()->route('login');
        }

        $rolActual = session('usuario_rol');

        if (in_array($rolActual, $roles)) {
            return $next($request);
        }

        return redirect()->back()->with('error', 'No tienes permiso para acceder a esta seccion.');
    }
}