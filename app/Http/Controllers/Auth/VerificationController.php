<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\AuditoriaService;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class VerificationController extends Controller
{
    protected AuditoriaService $auditoria;

    public function __construct(AuditoriaService $auditoria)
    {
        $this->auditoria = $auditoria;
    }

    public function showNotice(): View|RedirectResponse
    {
        if (Auth::user()?->hasVerifiedEmail()) {
            return redirect()->route('catalogo.index');
        }

        return view('auth.verify-email');
    }

    public function verify(EmailVerificationRequest $request): RedirectResponse
    {
        $request->fulfill();

        $this->auditoria->registrar(
            Auth::id(),
            'EMAIL_VERIFIED',
            'Correo electrónico verificado exitosamente.',
            'User',
            Auth::id()
        );

        return redirect()->route('catalogo.index')->with('alerta', [
            'tipo' => 'success',
            'mensaje' => '¡Su correo electrónico ha sido verificado! Ahora tiene acceso completo al catálogo digital.',
        ]);
    }

    public function resend(Request $request): RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->route('catalogo.index');
        }

        $request->user()->sendEmailVerificationNotification();

        return back()->with('alerta', [
            'tipo' => 'info',
            'mensaje' => 'Se ha enviado un nuevo enlace de verificación a su correo electrónico.',
        ]);
    }
}
