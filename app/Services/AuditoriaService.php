<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Log;

class AuditoriaService
{
    /**
     * Registra una acción relevante en el sistema.
     */
    public function registrar(
        ?int $userId,
        string $action,
        string $description,
        ?string $entityType = null,
        ?int $entityId = null,
        ?string $ip = null,
        ?string $userAgent = null,
        ?array $before = null,
        ?array $after = null
    ): array {
        try {
            $log = AuditLog::create([
                'user_id' => $userId,
                'action' => strtoupper($action),
                'description' => $description,
                'entity_type' => $entityType,
                'entity_id' => $entityId,
                'ip_address' => $ip ?? request()->ip(),
                'user_agent' => $userAgent ?? substr(request()->userAgent() ?? '', 0, 500),
                'payload_before' => $before ? json_encode($before, JSON_UNESCAPED_UNICODE) : null,
                'payload_after' => $after ? json_encode($after, JSON_UNESCAPED_UNICODE) : null,
                'created_at' => now(),
            ]);

            return [
                'resultado' => true,
                'mensaje' => 'Registro de auditoría guardado correctamente.',
                'datos' => [
                    'id' => $log->id,
                    'action' => $log->action,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al registrar auditoría', [
                'error' => $e->getMessage(),
                'action' => $action
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'No fue posible registrar la auditoría.',
                'datos' => []
            ];
        }
    }

    /**
     * Consulta el listado de logs de auditoría con filtros.
     */
    public function obtenerLogs(array $filtros = [], int $perPage = 20): array
    {
        try {
            $query = AuditLog::with('user')->orderByDesc('created_at');

            if (!empty($filtros['usuario'])) {
                $termino = trim($filtros['usuario']);
                $query->whereHas('user', function ($q) use ($termino) {
                    $q->where('name', 'like', "%{$termino}%")
                      ->orWhere('last_name', 'like', "%{$termino}%")
                      ->orWhere('email', 'like', "%{$termino}%");
                });
            }

            if (!empty($filtros['accion'])) {
                $query->where('action', $filtros['accion']);
            }

            if (!empty($filtros['fecha_desde'])) {
                $query->whereDate('created_at', '>=', $filtros['fecha_desde']);
            }

            if (!empty($filtros['fecha_hasta'])) {
                $query->whereDate('created_at', '<=', $filtros['fecha_hasta']);
            }

            $paginado = $query->paginate($perPage);

            return [
                'resultado' => true,
                'mensaje' => 'Registros de auditoría obtenidos correctamente.',
                'datos' => [
                    'items' => $paginado->items(),
                    'total' => $paginado->total(),
                    'pagina_actual' => $paginado->currentPage(),
                    'ultima_pagina' => $paginado->lastPage(),
                    'paginador' => $paginado,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al consultar auditoría', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Ocurrió un error al consultar el registro de auditoría.',
                'datos' => []
            ];
        }
    }
}
