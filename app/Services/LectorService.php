<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class LectorService
{
    protected AuditoriaService $auditoria;

    public function __construct(AuditoriaService $auditoria)
    {
        $this->auditoria = $auditoria;
    }

    public function obtenerLectores(array $filtros = [], int $perPage = 15): array
    {
        try {
            $query = User::where('role', 'LECTOR')->orderByDesc('created_at');

            if (!empty($filtros['q'])) {
                $termino = trim($filtros['q']);
                $query->where(function ($q) use ($termino) {
                    $q->where('name', 'like', "%{$termino}%")
                      ->orWhere('last_name', 'like', "%{$termino}%")
                      ->orWhere('email', 'like', "%{$termino}%");
                });
            }

            if (isset($filtros['estado']) && $filtros['estado'] !== '') {
                $query->where('is_active', (bool) $filtros['estado']);
            }

            if (isset($filtros['verificado']) && $filtros['verificado'] !== '') {
                if ($filtros['verificado'] == '1') {
                    $query->whereNotNull('email_verified_at');
                } else {
                    $query->whereNull('email_verified_at');
                }
            }

            $lectores = $query->paginate($perPage);

            return [
                'resultado' => true,
                'mensaje' => 'Lectores obtenidos correctamente.',
                'datos' => [
                    'items' => $lectores->items(),
                    'total' => $lectores->total(),
                    'pagina_actual' => $lectores->currentPage(),
                    'ultima_pagina' => $lectores->lastPage(),
                    'paginador' => $lectores,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al consultar lectores', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Error al consultar el listado de lectores.',
                'datos' => []
            ];
        }
    }

    public function obtenerLector(int $id): array
    {
        try {
            $lector = User::with(['downloadLogs' => function ($q) {
                $q->latest('downloaded_at')->limit(20);
            }])->where('role', 'LECTOR')->find($id);

            if (!$lector) {
                return [
                    'resultado' => false,
                    'mensaje' => 'El lector solicitado no existe.',
                    'datos' => []
                ];
            }

            return [
                'resultado' => true,
                'mensaje' => 'Perfil del lector obtenido correctamente.',
                'datos' => [
                    'lector' => $lector,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al obtener perfil del lector', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'No fue posible consultar el perfil del lector.',
                'datos' => []
            ];
        }
    }

    public function cambiarEstado(int $id, bool $activo, int $adminId = 1): array
    {
        try {
            $lector = User::where('role', 'LECTOR')->find($id);

            if (!$lector) {
                return [
                    'resultado' => false,
                    'mensaje' => 'El lector no existe.',
                    'datos' => []
                ];
            }

            $lector->is_active = $activo;
            // Si se activa, limpiar posibles bloqueos de fuerza bruta
            if ($activo) {
                $lector->failed_login_attempts = 0;
                $lector->lockout_until = null;
            }
            $lector->save();

            $accion = $activo ? 'USER_ACTIVATE' : 'USER_SUSPEND';
            $estadoTxt = $activo ? 'ACTIVADO' : 'SUSPENDIDO';

            $this->auditoria->registrar(
                $adminId,
                $accion,
                "Lector '{$lector->email}' marcado como {$estadoTxt}.",
                'User',
                $lector->id
            );

            return [
                'resultado' => true,
                'mensaje' => "El lector ha sido {$estadoTxt} exitosamente.",
                'datos' => [
                    'lector' => $lector,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al cambiar estado de lector', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Ocurrió un error al modificar el estado del lector.',
                'datos' => []
            ];
        }
    }
}
