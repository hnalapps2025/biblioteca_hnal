<?php

namespace App\Services;

use App\Models\Banner;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BannerService
{
    protected AuditoriaService $auditoria;

    public function __construct(AuditoriaService $auditoria)
    {
        $this->auditoria = $auditoria;
    }

    /**
     * Retorna los banners activos y con vigencia de fechas para mostrar en la interfaz.
     */
    public function obtenerVigentes(string $ubicacion = 'HOME_PRINCIPAL'): array
    {
        try {
            $now = now();
            $banners = Banner::where('is_active', true)
                ->where('location', $ubicacion)
                ->where(function ($q) use ($now) {
                    $q->whereNull('start_date')->orWhere('start_date', '<=', $now);
                })
                ->where(function ($q) use ($now) {
                    $q->whereNull('end_date')->orWhere('end_date', '>=', $now);
                })
                ->orderBy('display_order')
                ->get();

            return [
                'resultado' => true,
                'mensaje' => 'Banners vigentes obtenidos correctamente.',
                'datos' => $banners->toArray()
            ];
        } catch (\Throwable $e) {
            Log::error('Error al obtener banners vigentes', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Error al consultar banners vigentes.',
                'datos' => []
            ];
        }
    }

    public function obtenerTodos(): array
    {
        try {
            $banners = Banner::orderBy('location')->orderBy('display_order')->get();

            return [
                'resultado' => true,
                'mensaje' => 'Banners obtenidos correctamente.',
                'datos' => $banners->toArray()
            ];
        } catch (\Throwable $e) {
            Log::error('Error al consultar banners', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Error al consultar los banners.',
                'datos' => []
            ];
        }
    }

    public function obtenerPorId(int $id): array
    {
        try {
            $banner = Banner::find($id);

            if (!$banner) {
                return [
                    'resultado' => false,
                    'mensaje' => 'El banner no existe.',
                    'datos' => []
                ];
            }

            return [
                'resultado' => true,
                'mensaje' => 'Banner encontrado.',
                'datos' => [
                    'banner' => $banner,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al obtener banner por ID', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Error al consultar el banner.',
                'datos' => []
            ];
        }
    }

    public function crear(array $datos, ?UploadedFile $imagen = null, int $userId = 1): array
    {
        try {
            if (!$imagen || !$imagen->isValid()) {
                return [
                    'resultado' => false,
                    'mensaje' => 'Debe adjuntar una imagen válida para el banner.',
                    'datos' => []
                ];
            }

            $fileName = Str::uuid() . '.' . $imagen->getClientOriginalExtension();
            $imagePath = $imagen->storeAs('banners', $fileName, 'public');

            $banner = Banner::create([
                'title' => trim($datos['title']),
                'description' => trim($datos['description'] ?? ''),
                'image_path' => $imagePath,
                'button_text' => trim($datos['button_text'] ?? ''),
                'button_url' => trim($datos['button_url'] ?? ''),
                'display_order' => (int) ($datos['display_order'] ?? 0),
                'start_date' => !empty($datos['start_date']) ? $datos['start_date'] : null,
                'end_date' => !empty($datos['end_date']) ? $datos['end_date'] : null,
                'location' => $datos['location'] ?? 'HOME_PRINCIPAL',
                'is_active' => !empty($datos['is_active']),
            ]);

            $this->auditoria->registrar(
                $userId,
                'BANNER_CREATE',
                "Creación del banner institucional '{$banner->title}'.",
                'Banner',
                $banner->id
            );

            return [
                'resultado' => true,
                'mensaje' => 'Banner registrado exitosamente.',
                'datos' => [
                    'banner' => $banner,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al registrar banner', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'No fue posible registrar el banner.',
                'datos' => []
            ];
        }
    }

    public function actualizar(int $id, array $datos, ?UploadedFile $imagen = null, int $userId = 1): array
    {
        try {
            $banner = Banner::find($id);

            if (!$banner) {
                return [
                    'resultado' => false,
                    'mensaje' => 'El banner no existe.',
                    'datos' => []
                ];
            }

            if ($imagen && $imagen->isValid()) {
                if ($banner->image_path && Storage::disk('public')->exists($banner->image_path)) {
                    Storage::disk('public')->delete($banner->image_path);
                }
                $fileName = Str::uuid() . '.' . $imagen->getClientOriginalExtension();
                $banner->image_path = $imagen->storeAs('banners', $fileName, 'public');
            }

            $banner->title = trim($datos['title']);
            $banner->description = trim($datos['description'] ?? '');
            $banner->button_text = trim($datos['button_text'] ?? '');
            $banner->button_url = trim($datos['button_url'] ?? '');
            $banner->display_order = (int) ($datos['display_order'] ?? $banner->display_order);
            $banner->start_date = !empty($datos['start_date']) ? $datos['start_date'] : null;
            $banner->end_date = !empty($datos['end_date']) ? $datos['end_date'] : null;
            $banner->location = $datos['location'] ?? $banner->location;
            $banner->is_active = !empty($datos['is_active']);
            $banner->save();

            $this->auditoria->registrar(
                $userId,
                'BANNER_UPDATE',
                "Modificación del banner '{$banner->title}'.",
                'Banner',
                $banner->id
            );

            return [
                'resultado' => true,
                'mensaje' => 'Banner actualizado exitosamente.',
                'datos' => [
                    'banner' => $banner,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al actualizar banner', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'No fue posible actualizar el banner.',
                'datos' => []
            ];
        }
    }

    public function eliminar(int $id, int $userId = 1): array
    {
        try {
            $banner = Banner::find($id);

            if (!$banner) {
                return [
                    'resultado' => false,
                    'mensaje' => 'El banner no existe.',
                    'datos' => []
                ];
            }

            if ($banner->image_path && Storage::disk('public')->exists($banner->image_path)) {
                Storage::disk('public')->delete($banner->image_path);
            }

            $titulo = $banner->title;
            $banner->delete();

            $this->auditoria->registrar(
                $userId,
                'BANNER_DELETE',
                "Eliminación del banner '{$titulo}'.",
                'Banner',
                $id
            );

            return [
                'resultado' => true,
                'mensaje' => 'Banner eliminado exitosamente.',
                'datos' => []
            ];
        } catch (\Throwable $e) {
            Log::error('Error al eliminar banner', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Ocurrió un error al eliminar el banner.',
                'datos' => []
            ];
        }
    }
}
