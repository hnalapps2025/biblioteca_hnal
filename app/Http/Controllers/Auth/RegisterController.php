<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function showRegistrationForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('catalogo.index');
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['accepted'],
        ], [
            'name.required' => 'Ingrese sus nombres completos.',
            'last_name.required' => 'Ingrese sus apellidos.',
            'email.required' => 'Ingrese su correo electrónico.',
            'email.email' => 'El formato del correo electrónico no es válido.',
            'email.unique' => 'Este correo ya se encuentra registrado.',
            'password.required' => 'Defina una contraseña segura.',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
            'terms.accepted' => 'Debe aceptar los términos y condiciones de la biblioteca institucional.',
        ]);

        $respuesta = $this->authService->registrarLector($datos, $request->ip());

        if (!$respuesta['resultado']) {
            return back()->withInput()->with('alerta', [
                'tipo' => 'danger',
                'mensaje' => $respuesta['mensaje'],
            ]);
        }

        $usuario = $respuesta['datos']['usuario'];
        Auth::login($usuario);

        return redirect()->route('verification.notice')->with('alerta', [
            'tipo' => 'success',
            'mensaje' => 'Registro completado. Por favor, revise su correo para activar su acceso al catálogo.',
        ]);
    }
}
