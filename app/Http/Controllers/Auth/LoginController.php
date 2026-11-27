<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuditoriaService;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    protected AuthService $authService;
    protected AuditoriaService $auditoria;

    public function __construct(AuthService $authService, AuditoriaService $auditoria)
    {
        $this->authService = $authService;
        $this->auditoria = $auditoria;
    }

    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('catalogo.index');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credenciales = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Ingrese su correo electrónico institucional.',
            'email.email' => 'El formato del correo electrónico no es válido.',
            'password.required' => 'Ingrese su contraseña.',
        ]);

        $respuesta = $this->authService->iniciarSesion(
            $credenciales['email'],
            $credenciales['password'],
            $request->ip(),
            $request->userAgent()
        );

        if (!$respuesta['resultado']) {
            return back()->withInput($request->only('email'))->with('alerta', [
                'tipo' => 'danger',
                'mensaje' => $respuesta['mensaje'],
            ]);
        }

        $usuario = $respuesta['datos']['usuario'];
        Auth::login($usuario, $request->boolean('remember'));
        $request->session()->regenerate();

        if ($usuario->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'))->with('alerta', [
                'tipo' => 'success',
                'mensaje' => 'Bienvenido al panel administrativo de la Biblioteca Digital.',
            ]);
        }

        return redirect()->intended(route('catalogo.index'))->with('alerta', [
            'tipo' => 'success',
            'mensaje' => "Bienvenido(a), {$usuario->name}.",
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        $userId = Auth::id();
        $userEmail = Auth::user()?->email;

        if ($userId) {
            $this->auditoria->registrar(
                $userId,
                'LOGOUT',
                "Cierre de sesión del usuario {$userEmail}.",
                'User',
                $userId,
                $request->ip(),
                $request->userAgent()
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('alerta', [
            'tipo' => 'info',
            'mensaje' => 'Ha cerrado su sesión de manera segura.',
        ]);
    }
}
