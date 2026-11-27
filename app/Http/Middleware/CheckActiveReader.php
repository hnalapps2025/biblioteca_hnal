<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckActiveReader
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('alerta', [
                'tipo' => 'info',
                'mensaje' => 'El catálogo digital es privado. Debe identificarse para acceder a las publicaciones.',
            ]);
        }

        $usuario = Auth::user();

        if (!$usuario->is_active) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->with('alerta', [
                'tipo' => 'danger',
                'mensaje' => 'Su cuenta se encuentra inactiva o suspendida. Comuníquese con la institución.',
            ]);
        }

        // Si es lector y no ha verificado su correo, requerir verificación
        if ($usuario->isLector() && !$usuario->hasVerifiedEmail()) {
            if (!$request->routeIs('verification.*') && !$request->routeIs('logout')) {
                return redirect()->route('verification.notice');
            }
        }

        return $next($request);
    }
}
