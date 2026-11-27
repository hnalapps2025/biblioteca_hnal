<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('alerta', [
                'tipo' => 'warning',
                'mensaje' => 'Debe iniciar sesión para acceder al panel administrativo.',
            ]);
        }

        $usuario = auth()->user();

        if (!$usuario->isAdmin() || !$usuario->is_active) {
            abort(403, 'Acceso denegado. Este panel está reservado exclusivamente para administradores institucionales.');
        }

        return $next($request);
    }
}
