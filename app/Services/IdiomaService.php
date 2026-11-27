<?php

namespace App\Services;

use App\Models\Language;
use Illuminate\Support\Facades\Log;

class IdiomaService
{
    protected AuditoriaService $auditoria;

    public function __construct(AuditoriaService $auditoria)
    {
        $this->auditoria = $auditoria;
    }

    public function obtenerTodos(bool $soloActivos = true): array
    {
        try {
            $query = Language::orderBy('name');

            if ($soloActivos) {
                $query->where('is_active', true);
            }

            $idiomas = $query->get();

            return [
                'resultado' => true,
                'mensaje' => 'Idiomas obtenidos correctamente.',
                'datos' => $idiomas->toArray()
            ];
        } catch (\Throwable $e) {
            Log::error('Error al obtener idiomas', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Error al consultar los idiomas.',
                'datos' => []
            ];
        }
    }

    public function crear(array $datos, int $userId = 1): array
    {
        try {
            $idioma = Language::create([
                'name' => trim($datos['name']),
                'code' => strtolower(trim($datos['code'])),
                'is_active' => !empty($datos['is_active']),
            ]);

            $this->auditoria->registrar(
                $userId,
                'LANGUAGE_CREATE',
                "Registro del idioma '{$idioma->name}' ({$idioma->code}).",
                'Language',
                $idioma->id
            );

            return [
                'resultado' => true,
                'mensaje' => 'Idioma registrado correctamente.',
                'datos' => [
                    'idioma' => $idioma,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al registrar idioma', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'No fue posible registrar el idioma.',
                'datos' => []
            ];
        }
    }

    public function actualizar(int $id, array $datos, int $userId = 1): array
    {
        try {
            $idioma = Language::find($id);

            if (!$idioma) {
                return [
                    'resultado' => false,
                    'mensaje' => 'El idioma no existe.',
                    'datos' => []
                ];
            }

            $idioma->name = trim($datos['name']);
            $idioma->code = strtolower(trim($datos['code']));
            $idioma->is_active = !empty($datos['is_active']);
            $idioma->save();

            $this->auditoria->registrar(
                $userId,
                'LANGUAGE_UPDATE',
                "Modificación del idioma '{$idioma->name}'.",
                'Language',
                $idioma->id
            );

            return [
                'resultado' => true,
                'mensaje' => 'Idioma actualizado correctamente.',
                'datos' => [
                    'idioma' => $idioma,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al actualizar idioma', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'No fue posible actualizar el idioma.',
                'datos' => []
            ];
        }
    }
}
