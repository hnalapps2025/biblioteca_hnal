<?php

namespace App\Services;

use App\Models\Publisher;
use Illuminate\Support\Facades\Log;

class EditorialService
{
    protected AuditoriaService $auditoria;

    public function __construct(AuditoriaService $auditoria)
    {
        $this->auditoria = $auditoria;
    }

    public function obtenerTodas(bool $soloActivas = true): array
    {
        try {
            $query = Publisher::withCount('books')->orderBy('name');

            if ($soloActivas) {
                $query->where('is_active', true);
            }

            $editoriales = $query->get();

            return [
                'resultado' => true,
                'mensaje' => 'Editoriales obtenidas correctamente.',
                'datos' => $editoriales->toArray()
            ];
        } catch (\Throwable $e) {
            Log::error('Error al obtener editoriales', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Error al consultar las editoriales.',
                'datos' => []
            ];
        }
    }

    public function obtenerPorId(int $id): array
    {
        try {
            $editorial = Publisher::find($id);

            if (!$editorial) {
                return [
                    'resultado' => false,
                    'mensaje' => 'La editorial no existe.',
                    'datos' => []
                ];
            }

            return [
                'resultado' => true,
                'mensaje' => 'Editorial encontrada.',
                'datos' => [
                    'editorial' => $editorial,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al obtener editorial por ID', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Error al obtener los datos de la editorial.',
                'datos' => []
            ];
        }
    }

    public function crear(array $datos, int $userId = 1): array
    {
        try {
            $editorial = Publisher::create([
                'name' => trim($datos['name']),
                'description' => trim($datos['description'] ?? ''),
                'country' => trim($datos['country'] ?? ''),
                'website' => trim($datos['website'] ?? ''),
                'is_active' => !empty($datos['is_active']),
            ]);

            $this->auditoria->registrar(
                $userId,
                'PUBLISHER_CREATE',
                "Registro de la editorial '{$editorial->name}'.",
                'Publisher',
                $editorial->id
            );

            return [
                'resultado' => true,
                'mensaje' => 'Editorial registrada exitosamente.',
                'datos' => [
                    'editorial' => $editorial,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al crear editorial', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'No fue posible registrar la editorial.',
                'datos' => []
            ];
        }
    }

    public function actualizar(int $id, array $datos, int $userId = 1): array
    {
        try {
            $editorial = Publisher::find($id);

            if (!$editorial) {
                return [
                    'resultado' => false,
                    'mensaje' => 'La editorial no existe.',
                    'datos' => []
                ];
            }

            $anterior = $editorial->toArray();

            $editorial->name = trim($datos['name']);
            $editorial->description = trim($datos['description'] ?? '');
            $editorial->country = trim($datos['country'] ?? '');
            $editorial->website = trim($datos['website'] ?? '');
            $editorial->is_active = !empty($datos['is_active']);
            $editorial->save();

            $this->auditoria->registrar(
                $userId,
                'PUBLISHER_UPDATE',
                "Modificación de la editorial '{$editorial->name}'.",
                'Publisher',
                $editorial->id,
                null,
                null,
                $anterior,
                $editorial->toArray()
            );

            return [
                'resultado' => true,
                'mensaje' => 'Editorial actualizada exitosamente.',
                'datos' => [
                    'editorial' => $editorial,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al actualizar editorial', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'No fue posible actualizar la editorial.',
                'datos' => []
            ];
        }
    }

    public function eliminar(int $id, int $userId = 1): array
    {
        try {
            $editorial = Publisher::withCount('books')->find($id);

            if (!$editorial) {
                return [
                    'resultado' => false,
                    'mensaje' => 'La editorial no existe.',
                    'datos' => []
                ];
            }

            if ($editorial->books_count > 0) {
                return [
                    'resultado' => false,
                    'mensaje' => "No es posible eliminar la editorial '{$editorial->name}' porque está vinculada a {$editorial->books_count} libro(s).",
                    'datos' => []
                ];
            }

            $nombre = $editorial->name;
            $editorial->delete();

            $this->auditoria->registrar(
                $userId,
                'PUBLISHER_DELETE',
                "Eliminación de la editorial '{$nombre}'.",
                'Publisher',
                $id
            );

            return [
                'resultado' => true,
                'mensaje' => 'Editorial eliminada exitosamente.',
                'datos' => []
            ];
        } catch (\Throwable $e) {
            Log::error('Error al eliminar editorial', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Ocurrió un error al eliminar la editorial.',
                'datos' => []
            ];
        }
    }
}
