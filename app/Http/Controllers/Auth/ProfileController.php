<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function show(): View
    {
        return view('perfil.show', [
            'usuario' => Auth::user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150'],
        ], [
            'name.required' => 'Ingrese su nombre.',
            'last_name.required' => 'Ingrese sus apellidos.',
            'email.required' => 'Ingrese su correo electrónico.',
            'email.email' => 'Formato de correo no válido.',
        ]);

        $respuesta = $this->authService->actualizarPerfil(Auth::id(), $datos);

        if (!$respuesta['resultado']) {
            return back()->withInput()->with('alerta', [
                'tipo' => 'danger',
                'mensaje' => $respuesta['mensaje'],
            ]);
        }

        return back()->with('alerta', [
            'tipo' => 'success',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'current_password.required' => 'Ingrese su contraseña actual.',
            'password.required' => 'Ingrese la nueva contraseña.',
            'password.min' => 'La nueva contraseña debe tener mínimo 8 caracteres.',
            'password.confirmed' => 'La confirmación no coincide.',
        ]);

        $respuesta = $this->authService->cambiarContrasena(
            Auth::id(),
            $datos['current_password'],
            $datos['password']
        );

        if (!$respuesta['resultado']) {
            return back()->with('alerta', [
                'tipo' => 'danger',
                'mensaje' => $respuesta['mensaje'],
            ]);
        }

        return back()->with('alerta', [
            'tipo' => 'success',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }
}
