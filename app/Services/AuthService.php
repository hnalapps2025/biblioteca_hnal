<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthService
{
    protected AuditoriaService $auditoria;

    public function __construct(AuditoriaService $auditoria)
    {
        $this->auditoria = $auditoria;
    }

    /**
     * Valida credenciales, controla fuerza bruta e inicia sesión lógica.
     */
    public function iniciarSesion(string $email, string $password, ?string $ipAddress = null, ?string $userAgent = null): array
    {
        try {
            $ip = $ipAddress ?? request()->ip();
            $maxIntentos = (int) config('auth.max_attempts', env('AUTH_MAX_LOGIN_ATTEMPTS', 5));
            $minutosBloqueo = (int) config('auth.lockout_minutes', env('AUTH_LOCKOUT_MINUTES', 15));

            $usuario = User::where('email', strtolower(trim($email)))->first();

            // Mensaje genérico para proteger la enumeración de cuentas
            $mensajeGenerico = 'Credenciales incorrectas o cuenta no autorizada.';

            if (!$usuario) {
                $this->auditoria->registrar(
                    null,
                    'LOGIN_FAILED',
                    "Intento de acceso fallido con correo no registrado: {$email}",
                    'User',
                    null,
                    $ip,
                    $userAgent
                );

                return [
                    'resultado' => false,
                    'mensaje' => $mensajeGenerico,
                    'datos' => []
                ];
            }

            // Comprobar bloqueo temporal por intentos fallidos
            if ($usuario->lockout_until && $usuario->lockout_until->isFuture()) {
                $minutosRestantes = (int) ceil(now()->diffInSeconds($usuario->lockout_until) / 60);

                $this->auditoria->registrar(
                    $usuario->id,
                    'LOGIN_BLOCKED',
                    "Intento de acceso en cuenta bloqueada temporalmente: {$usuario->email}",
                    'User',
                    $usuario->id,
                    $ip,
                    $userAgent
                );

                return [
                    'resultado' => false,
                    'mensaje' => "Cuenta bloqueada temporalmente por múltiples intentos fallidos. Intente nuevamente en {$minutosRestantes} minutos.",
                    'datos' => [
                        'bloqueado' => true,
                        'minutos_restantes' => $minutosRestantes,
                    ]
                ];
            }

            // Comprobar si el usuario está activo
            if (!$usuario->is_active) {
                $this->auditoria->registrar(
                    $usuario->id,
                    'LOGIN_REJECTED',
                    "Intento de acceso de usuario suspendido: {$usuario->email}",
                    'User',
                    $usuario->id,
                    $ip,
                    $userAgent
                );

                return [
                    'resultado' => false,
                    'mensaje' => 'Esta cuenta se encuentra inactiva o suspendida. Comuníquese con la administración.',
                    'datos' => []
                ];
            }

            // Verificar contraseña
            if (!Hash::check($password, $usuario->password)) {
                $usuario->failed_login_attempts++;

                if ($usuario->failed_login_attempts >= $maxIntentos) {
                    $usuario->lockout_until = now()->addMinutes($minutosBloqueo);
                    $usuario->save();

                    $this->auditoria->registrar(
                        $usuario->id,
                        'ACCOUNT_LOCKED',
                        "Cuenta bloqueada temporalmente por {$minutosBloqueo} minutos tras {$maxIntentos} intentos.",
                        'User',
                        $usuario->id,
                        $ip,
                        $userAgent
                    );

                    return [
                        'resultado' => false,
                        'mensaje' => "Ha superado el límite de intentos fallidos. Su cuenta ha sido bloqueada temporalmente por {$minutosBloqueo} minutos.",
                        'datos' => [
                            'bloqueado' => true,
                        ]
                    ];
                }

                $usuario->save();

                $this->auditoria->registrar(
                    $usuario->id,
                    'LOGIN_FAILED',
                    "Contraseña incorrecta para el usuario: {$usuario->email} (Intento {$usuario->failed_login_attempts}/{$maxIntentos})",
                    'User',
                    $usuario->id,
                    $ip,
                    $userAgent
                );

                return [
                    'resultado' => false,
                    'mensaje' => $mensajeGenerico,
                    'datos' => []
                ];
            }

            // Acceso correcto: resetear contadores y registrar auditoría
            $usuario->failed_login_attempts = 0;
            $usuario->lockout_until = null;
            $usuario->last_login_at = now();
            $usuario->last_login_ip = $ip;
            $usuario->save();

            $this->auditoria->registrar(
                $usuario->id,
                'LOGIN',
                "Inicio de sesión exitoso como {$usuario->role}.",
                'User',
                $usuario->id,
                $ip,
                $userAgent
            );

            return [
                'resultado' => true,
                'mensaje' => 'Inicio de sesión exitoso.',
                'datos' => [
                    'usuario' => $usuario,
                    'id' => $usuario->id,
                    'name' => $usuario->name,
                    'last_name' => $usuario->last_name,
                    'email' => $usuario->email,
                    'role' => $usuario->role,
                    'is_verified' => $usuario->hasVerifiedEmail(),
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error en proceso de autenticación', [
                'email' => $email,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Ocurrió un error al procesar el inicio de sesión.',
                'datos' => []
            ];
        }
    }

    /**
     * Registra un nuevo lector en la plataforma.
     */
    public function registrarLector(array $datos, ?string $ipAddress = null): array
    {
        return DB::transaction(function () use ($datos, $ipAddress) {
            try {
                $email = strtolower(trim($datos['email']));

                if (User::where('email', $email)->exists()) {
                    return [
                        'resultado' => false,
                        'mensaje' => 'El correo electrónico ingresado ya se encuentra registrado.',
                        'datos' => []
                    ];
                }

                $usuario = User::create([
                    'name' => trim($datos['name']),
                    'last_name' => trim($datos['last_name'] ?? ''),
                    'email' => $email,
                    'password' => Hash::make($datos['password']),
                    'role' => 'LECTOR',
                    'is_active' => true,
                    'terms_accepted_at' => now(),
                    'last_login_ip' => $ipAddress ?? request()->ip(),
                ]);

                // Disparar evento para enviar correo de verificación
                event(new Registered($usuario));

                $this->auditoria->registrar(
                    $usuario->id,
                    'REGISTER',
                    "Registro de nueva cuenta de lector: {$usuario->email}",
                    'User',
                    $usuario->id,
                    $ipAddress
                );

                return [
                    'resultado' => true,
                    'mensaje' => 'Registro completado con éxito. Se ha enviado un correo para verificar su cuenta.',
                    'datos' => [
                        'usuario' => $usuario,
                        'id' => $usuario->id,
                        'email' => $usuario->email,
                    ]
                ];
            } catch (\Throwable $e) {
                Log::error('Error al registrar lector', [
                    'error' => $e->getMessage()
                ]);

                return [
                    'resultado' => false,
                    'mensaje' => 'No fue posible completar el registro. Intente nuevamente.',
                    'datos' => []
                ];
            }
        });
    }

    /**
     * Actualiza el perfil de un usuario.
     */
    public function actualizarPerfil(int $userId, array $datos): array
    {
        return DB::transaction(function () use ($userId, $datos) {
            try {
                $usuario = User::find($userId);

                if (!$usuario) {
                    return [
                        'resultado' => false,
                        'mensaje' => 'Usuario no encontrado.',
                        'datos' => []
                    ];
                }

                $anterior = $usuario->only(['name', 'last_name', 'email']);
                $nuevoEmail = strtolower(trim($datos['email']));
                $emailCambio = $nuevoEmail !== $usuario->email;

                if ($emailCambio && User::where('email', $nuevoEmail)->where('id', '!=', $userId)->exists()) {
                    return [
                        'resultado' => false,
                        'mensaje' => 'El correo electrónico ya se encuentra en uso por otra cuenta.',
                        'datos' => []
                    ];
                }

                $usuario->name = trim($datos['name']);
                $usuario->last_name = trim($datos['last_name'] ?? '');

                if ($emailCambio) {
                    $usuario->email = $nuevoEmail;
                    $usuario->email_verified_at = null;
                }

                $usuario->save();

                if ($emailCambio) {
                    $usuario->sendEmailVerificationNotification();
                }

                $this->auditoria->registrar(
                    $userId,
                    'PROFILE_UPDATE',
                    "Actualización de datos del perfil." . ($emailCambio ? " Se modificó correo a {$nuevoEmail}." : ''),
                    'User',
                    $userId,
                    null,
                    null,
                    $anterior,
                    $usuario->only(['name', 'last_name', 'email'])
                );

                return [
                    'resultado' => true,
                    'mensaje' => 'Perfil actualizado correctamente.' . ($emailCambio ? ' Debe verificar su nuevo correo electrónico.' : ''),
                    'datos' => [
                        'usuario' => $usuario,
                        'email_cambio' => $emailCambio,
                    ]
                ];
            } catch (\Throwable $e) {
                Log::error('Error al actualizar perfil', [
                    'usuario_id' => $userId,
                    'error' => $e->getMessage()
                ]);

                return [
                    'resultado' => false,
                    'mensaje' => 'Ocurrió un error al actualizar los datos personales.',
                    'datos' => []
                ];
            }
        });
    }

    /**
     * Permite al usuario cambiar su propia contraseña.
     */
    public function cambiarContrasena(int $userId, string $actual, string $nueva): array
    {
        try {
            $usuario = User::find($userId);

            if (!$usuario) {
                return [
                    'resultado' => false,
                    'mensaje' => 'Usuario no encontrado.',
                    'datos' => []
                ];
            }

            if (!Hash::check($actual, $usuario->password)) {
                return [
                    'resultado' => false,
                    'mensaje' => 'La contraseña actual ingresada es incorrecta.',
                    'datos' => []
                ];
            }

            $usuario->password = Hash::make($nueva);
            $usuario->save();

            $this->auditoria->registrar(
                $userId,
                'PASSWORD_CHANGE',
                'Cambio voluntario de contraseña.',
                'User',
                $userId
            );

            return [
                'resultado' => true,
                'mensaje' => 'Contraseña modificada correctamente.',
                'datos' => []
            ];
        } catch (\Throwable $e) {
            Log::error('Error al cambiar contraseña', [
                'usuario_id' => $userId,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Ocurrió un error al cambiar la contraseña.',
                'datos' => []
            ];
        }
    }
}
