<?php

namespace App\Services;

use App\Models\Author;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AutorService
{
    protected AuditoriaService $auditoria;

    public function __construct(AuditoriaService $auditoria)
    {
        $this->auditoria = $auditoria;
    }

    public function obtenerTodos(bool $soloActivos = true): array
    {
        try {
            $query = Author::withCount('books')->orderBy('last_name')->orderBy('first_name');

            if ($soloActivos) {
                $query->where('is_active', true);
            }

            $autores = $query->get();

            return [
                'resultado' => true,
                'mensaje' => 'Autores obtenidos correctamente.',
                'datos' => $autores->toArray()
            ];
        } catch (\Throwable $e) {
            Log::error('Error al obtener autores', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Error al consultar los autores.',
                'datos' => []
            ];
        }
    }

    public function obtenerPorId(int $id): array
    {
        try {
            $autor = Author::with(['books' => function ($q) {
                $q->where('status', 'ACTIVO');
            }])->find($id);

            if (!$autor) {
                return [
                    'resultado' => false,
                    'mensaje' => 'El autor solicitado no existe.',
                    'datos' => []
                ];
            }

            return [
                'resultado' => true,
                'mensaje' => 'Autor encontrado.',
                'datos' => [
                    'autor' => $autor,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al obtener autor por ID', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Error al obtener datos del autor.',
                'datos' => []
            ];
        }
    }

    public function crear(array $datos, ?UploadedFile $foto = null, int $userId = 1): array
    {
        try {
            $photoPath = null;
            if ($foto && $foto->isValid()) {
                $fileName = Str::uuid() . '.' . $foto->getClientOriginalExtension();
                $photoPath = $foto->storeAs('authors', $fileName, 'public');
            }

            $autor = Author::create([
                'first_name' => trim($datos['first_name']),
                'last_name' => trim($datos['last_name']),
                'biography' => trim($datos['biography'] ?? ''),
                'photo_path' => $photoPath,
                'nationality' => trim($datos['nationality'] ?? ''),
                'is_active' => !empty($datos['is_active']),
            ]);

            $this->auditoria->registrar(
                $userId,
                'AUTHOR_CREATE',
                "Registro del autor '{$autor->full_name}'.",
                'Author',
                $autor->id
            );

            return [
                'resultado' => true,
                'mensaje' => 'Autor registrado correctamente.',
                'datos' => [
                    'autor' => $autor,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al crear autor', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'No fue posible registrar al autor.',
                'datos' => []
            ];
        }
    }

    public function actualizar(int $id, array $datos, ?UploadedFile $foto = null, int $userId = 1): array
    {
        try {
            $autor = Author::find($id);

            if (!$autor) {
                return [
                    'resultado' => false,
                    'mensaje' => 'El autor no existe.',
                    'datos' => []
                ];
            }

            $anterior = $autor->toArray();

            if ($foto && $foto->isValid()) {
                if ($autor->photo_path && Storage::disk('public')->exists($autor->photo_path)) {
                    Storage::disk('public')->delete($autor->photo_path);
                }
                $fileName = Str::uuid() . '.' . $foto->getClientOriginalExtension();
                $autor->photo_path = $foto->storeAs('authors', $fileName, 'public');
            }

            $autor->first_name = trim($datos['first_name']);
            $autor->last_name = trim($datos['last_name']);
            $autor->biography = trim($datos['biography'] ?? '');
            $autor->nationality = trim($datos['nationality'] ?? '');
            $autor->is_active = !empty($datos['is_active']);
            $autor->save();

            $this->auditoria->registrar(
                $userId,
                'AUTHOR_UPDATE',
                "Modificación del autor '{$autor->full_name}'.",
                'Author',
                $autor->id,
                null,
                null,
                $anterior,
                $autor->toArray()
            );

            return [
                'resultado' => true,
                'mensaje' => 'Autor actualizado correctamente.',
                'datos' => [
                    'autor' => $autor,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al actualizar autor', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'No fue posible actualizar los datos del autor.',
                'datos' => []
            ];
        }
    }

    public function eliminar(int $id, int $userId = 1): array
    {
        try {
            $autor = Author::withCount('books')->find($id);

            if (!$autor) {
                return [
                    'resultado' => false,
                    'mensaje' => 'El autor no existe.',
                    'datos' => []
                ];
            }

            if ($autor->books_count > 0) {
                return [
                    'resultado' => false,
                    'mensaje' => "No es posible eliminar al autor '{$autor->full_name}' porque está vinculado a {$autor->books_count} libro(s).",
                    'datos' => []
                ];
            }

            $nombre = $autor->full_name;
            $autor->delete();

            $this->auditoria->registrar(
                $userId,
                'AUTHOR_DELETE',
                "Eliminación del autor '{$nombre}'.",
                'Author',
                $id
            );

            return [
                'resultado' => true,
                'mensaje' => 'Autor eliminado exitosamente.',
                'datos' => []
            ];
        } catch (\Throwable $e) {
            Log::error('Error al eliminar autor', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Ocurrió un error al eliminar al autor.',
                'datos' => []
            ];
        }
    }
}
