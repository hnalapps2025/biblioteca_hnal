<?php

namespace App\Services;

use App\Models\Category;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CategoriaService
{
    protected AuditoriaService $auditoria;

    public function __construct(AuditoriaService $auditoria)
    {
        $this->auditoria = $auditoria;
    }

    /**
     * Retorna todas las categorías con conteo de libros.
     */
    public function obtenerTodas(bool $soloActivas = true): array
    {
        try {
            $query = Category::withCount(['books' => function ($q) {
                $q->where('status', 'ACTIVO');
            }])->orderBy('display_order')->orderBy('name');

            if ($soloActivas) {
                $query->where('is_active', true);
            }

            $categorias = $query->get();

            return [
                'resultado' => true,
                'mensaje' => 'Categorías obtenidas correctamente.',
                'datos' => $categorias->toArray()
            ];
        } catch (\Throwable $e) {
            Log::error('Error al obtener categorías', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Error al consultar las categorías.',
                'datos' => []
            ];
        }
    }

    /**
     * Consulta una categoría por ID.
     */
    public function obtenerPorId(int $id): array
    {
        try {
            $categoria = Category::find($id);

            if (!$categoria) {
                return [
                    'resultado' => false,
                    'mensaje' => 'La categoría no existe.',
                    'datos' => []
                ];
            }

            return [
                'resultado' => true,
                'mensaje' => 'Categoría encontrada.',
                'datos' => [
                    'categoria' => $categoria,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al obtener categoría por ID', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Error al consultar la categoría.',
                'datos' => []
            ];
        }
    }

    /**
     * Crea una nueva categoría.
     */
    public function crear(array $datos, ?UploadedFile $imagen = null, int $userId = 1): array
    {
        try {
            $slugBase = Str::slug($datos['name']);
            $slug = $slugBase;
            $c = 1;
            while (Category::where('slug', $slug)->exists()) {
                $slug = "{$slugBase}-{$c}";
                $c++;
            }

            $coverPath = null;
            if ($imagen && $imagen->isValid()) {
                $fileName = Str::uuid() . '.' . $imagen->getClientOriginalExtension();
                $coverPath = $imagen->storeAs('categories', $fileName, 'public');
            }

            $categoria = Category::create([
                'name' => trim($datos['name']),
                'slug' => $slug,
                'description' => trim($datos['description'] ?? ''),
                'icon' => $datos['icon'] ?? 'bookmark',
                'cover_image' => $coverPath,
                'display_order' => (int) ($datos['display_order'] ?? 0),
                'is_active' => !empty($datos['is_active']),
            ]);

            $this->auditoria->registrar(
                $userId,
                'CATEGORY_CREATE',
                "Creación de la categoría '{$categoria->name}'.",
                'Category',
                $categoria->id
            );

            return [
                'resultado' => true,
                'mensaje' => 'Categoría registrada exitosamente.',
                'datos' => [
                    'categoria' => $categoria,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al crear categoría', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'No fue posible registrar la categoría.',
                'datos' => []
            ];
        }
    }

    /**
     * Actualiza una categoría existente.
     */
    public function actualizar(int $id, array $datos, ?UploadedFile $imagen = null, int $userId = 1): array
    {
        try {
            $categoria = Category::find($id);

            if (!$categoria) {
                return [
                    'resultado' => false,
                    'mensaje' => 'La categoría no existe.',
                    'datos' => []
                ];
            }

            $anterior = $categoria->toArray();

            if ($imagen && $imagen->isValid()) {
                if ($categoria->cover_image && Storage::disk('public')->exists($categoria->cover_image)) {
                    Storage::disk('public')->delete($categoria->cover_image);
                }
                $fileName = Str::uuid() . '.' . $imagen->getClientOriginalExtension();
                $categoria->cover_image = $imagen->storeAs('categories', $fileName, 'public');
            }

            $categoria->name = trim($datos['name']);
            $categoria->description = trim($datos['description'] ?? '');
            $categoria->icon = $datos['icon'] ?? $categoria->icon;
            $categoria->display_order = (int) ($datos['display_order'] ?? $categoria->display_order);
            $categoria->is_active = !empty($datos['is_active']);
            $categoria->save();

            $this->auditoria->registrar(
                $userId,
                'CATEGORY_UPDATE',
                "Modificación de la categoría '{$categoria->name}'.",
                'Category',
                $categoria->id,
                null,
                null,
                $anterior,
                $categoria->toArray()
            );

            return [
                'resultado' => true,
                'mensaje' => 'Categoría actualizada exitosamente.',
                'datos' => [
                    'categoria' => $categoria,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al actualizar categoría', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'No fue posible actualizar la categoría.',
                'datos' => []
            ];
        }
    }

    /**
     * Elimina una categoría si no tiene publicaciones asociadas activas.
     */
    public function eliminar(int $id, int $userId = 1): array
    {
        try {
            $categoria = Category::withCount('books')->find($id);

            if (!$categoria) {
                return [
                    'resultado' => false,
                    'mensaje' => 'La categoría no existe.',
                    'datos' => []
                ];
            }

            if ($categoria->books_count > 0) {
                return [
                    'resultado' => false,
                    'mensaje' => "No es posible retirar la categoría '{$categoria->name}' porque tiene {$categoria->books_count} libro(s) asociado(s). Reasigne o retire los libros previamente.",
                    'datos' => [
                        'libros_asociados' => $categoria->books_count,
                    ]
                ];
            }

            $nombre = $categoria->name;
            $categoria->delete();

            $this->auditoria->registrar(
                $userId,
                'CATEGORY_DELETE',
                "Eliminación de la categoría '{$nombre}'.",
                'Category',
                $id
            );

            return [
                'resultado' => true,
                'mensaje' => 'Categoría eliminada correctamente.',
                'datos' => []
            ];
        } catch (\Throwable $e) {
            Log::error('Error al eliminar categoría', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Ocurrió un error al intentar eliminar la categoría.',
                'datos' => []
            ];
        }
    }
}
