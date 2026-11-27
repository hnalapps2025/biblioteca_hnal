<?php

namespace App\Services;

use App\Models\DownloadLog;
use App\Models\Guide;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GuiaService
{
    protected AuditoriaService $auditoria;

    public function __construct(AuditoriaService $auditoria)
    {
        $this->auditoria = $auditoria;
    }

    public function obtenerPublicas(int $limite = 12): array
    {
        try {
            $guias = Guide::with('category')
                ->where('status', 'ACTIVO')
                ->orderBy('display_order')
                ->orderByDesc('created_at')
                ->limit($limite)
                ->get();

            return [
                'resultado' => true,
                'mensaje' => 'Guías institucionales obtenidas correctamente.',
                'datos' => $guias->toArray()
            ];
        } catch (\Throwable $e) {
            Log::error('Error al obtener guías públicas', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Error al consultar las guías institucionales.',
                'datos' => []
            ];
        }
    }

    public function obtenerTodas(): array
    {
        try {
            $guias = Guide::with('category')->orderBy('display_order')->orderByDesc('created_at')->get();

            return [
                'resultado' => true,
                'mensaje' => 'Guías obtenidas correctamente.',
                'datos' => $guias->toArray()
            ];
        } catch (\Throwable $e) {
            Log::error('Error al consultar todas las guías', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Error al consultar guías.',
                'datos' => []
            ];
        }
    }

    public function obtenerPorId(int $id): array
    {
        try {
            $guia = Guide::with('category')->find($id);

            if (!$guia) {
                return [
                    'resultado' => false,
                    'mensaje' => 'La guía solicitada no existe.',
                    'datos' => []
                ];
            }

            return [
                'resultado' => true,
                'mensaje' => 'Guía encontrada.',
                'datos' => [
                    'guia' => $guia,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al obtener guía por ID', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Error al consultar la guía.',
                'datos' => []
            ];
        }
    }

    public function crear(
        array $datos,
        ?UploadedFile $portada = null,
        ?UploadedFile $archivo = null,
        int $userId = 1
    ): array {
        try {
            if (!$archivo || !$archivo->isValid()) {
                return [
                    'resultado' => false,
                    'mensaje' => 'Debe adjuntar un archivo digital válido en formato PDF.',
                    'datos' => []
                ];
            }

            $slugBase = Str::slug($datos['title']);
            $slug = $slugBase;
            $c = 1;
            while (Guide::where('slug', $slug)->exists()) {
                $slug = "{$slugBase}-{$c}";
                $c++;
            }

            $coverPath = null;
            if ($portada && $portada->isValid()) {
                $coverName = Str::uuid() . '.' . $portada->getClientOriginalExtension();
                $coverPath = $portada->storeAs('guides/covers', $coverName, 'public');
            }

            $docName = Str::uuid() . '.pdf';
            $filePath = $archivo->storeAs('guides/documents', $docName, 'private');

            $guia = Guide::create([
                'title' => trim($datos['title']),
                'slug' => $slug,
                'description' => trim($datos['description'] ?? ''),
                'category_id' => !empty($datos['category_id']) ? (int) $datos['category_id'] : null,
                'cover_path' => $coverPath,
                'file_path' => $filePath,
                'file_name' => $archivo->getClientOriginalName(),
                'file_size_bytes' => $archivo->getSize(),
                'mime_type' => $archivo->getMimeType(),
                'display_order' => (int) ($datos['display_order'] ?? 0),
                'status' => $datos['status'] ?? 'ACTIVO',
            ]);

            $this->auditoria->registrar(
                $userId,
                'GUIDE_CREATE',
                "Registro de la guía institucional '{$guia->title}'.",
                'Guide',
                $guia->id
            );

            return [
                'resultado' => true,
                'mensaje' => 'Guía registrada exitosamente.',
                'datos' => [
                    'guia' => $guia,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al crear guía', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'No fue posible registrar la guía institucional.',
                'datos' => []
            ];
        }
    }

    public function actualizar(
        int $id,
        array $datos,
        ?UploadedFile $portada = null,
        ?UploadedFile $archivo = null,
        int $userId = 1
    ): array {
        try {
            $guia = Guide::find($id);

            if (!$guia) {
                return [
                    'resultado' => false,
                    'mensaje' => 'La guía no existe.',
                    'datos' => []
                ];
            }

            if ($portada && $portada->isValid()) {
                if ($guia->cover_path && Storage::disk('public')->exists($guia->cover_path)) {
                    Storage::disk('public')->delete($guia->cover_path);
                }
                $coverName = Str::uuid() . '.' . $portada->getClientOriginalExtension();
                $guia->cover_path = $portada->storeAs('guides/covers', $coverName, 'public');
            }

            if ($archivo && $archivo->isValid()) {
                $docName = Str::uuid() . '.pdf';
                $guia->file_path = $archivo->storeAs('guides/documents', $docName, 'private');
                $guia->file_name = $archivo->getClientOriginalName();
                $guia->file_size_bytes = $archivo->getSize();
                $guia->mime_type = $archivo->getMimeType();
            }

            $guia->title = trim($datos['title']);
            $guia->description = trim($datos['description'] ?? '');
            $guia->category_id = !empty($datos['category_id']) ? (int) $datos['category_id'] : null;
            $guia->display_order = (int) ($datos['display_order'] ?? $guia->display_order);
            $guia->status = $datos['status'] ?? $guia->status;
            $guia->save();

            $this->auditoria->registrar(
                $userId,
                'GUIDE_UPDATE',
                "Modificación de la guía institucional '{$guia->title}'.",
                'Guide',
                $guia->id
            );

            return [
                'resultado' => true,
                'mensaje' => 'Guía actualizada exitosamente.',
                'datos' => [
                    'guia' => $guia,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al actualizar guía', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'No fue posible actualizar la guía.',
                'datos' => []
            ];
        }
    }

    public function autorizarDescarga(int $id, int $userId, ?string $ipAddress = null, ?string $userAgent = null): array
    {
        try {
            $guia = Guide::find($id);

            if (!$guia || $guia->status !== 'ACTIVO') {
                return [
                    'resultado' => false,
                    'mensaje' => 'La guía no existe o no se encuentra disponible.',
                    'datos' => []
                ];
            }

            if (!Storage::disk('private')->exists($guia->file_path)) {
                return [
                    'resultado' => false,
                    'mensaje' => 'El documento digital no se encuentra disponible.',
                    'datos' => []
                ];
            }

            $ip = $ipAddress ?? request()->ip();

            DownloadLog::create([
                'user_id' => $userId,
                'downloadable_type' => 'Guide',
                'downloadable_id' => $guia->id,
                'ip_address' => $ip,
                'user_agent' => $userAgent ?? substr(request()->userAgent() ?? '', 0, 500),
                'downloaded_at' => now(),
            ]);

            $guia->increment('downloads_count');

            $this->auditoria->registrar(
                $userId,
                'DOWNLOAD_GUIDE',
                "Descarga de la guía '{$guia->title}'.",
                'Guide',
                $guia->id,
                $ip,
                $userAgent
            );

            return [
                'resultado' => true,
                'mensaje' => 'Descarga de guía autorizada.',
                'datos' => [
                    'ruta' => $guia->file_path,
                    'nombre' => $guia->file_name ?: (Str::slug($guia->title) . '.pdf'),
                    'mime' => $guia->mime_type ?: 'application/pdf',
                    'disk' => 'private',
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al descargar guía', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'No fue posible autorizar la descarga.',
                'datos' => []
            ];
        }
    }

    public function eliminar(int $id, int $userId = 1): array
    {
        try {
            $guia = Guide::find($id);

            if (!$guia) {
                return [
                    'resultado' => false,
                    'mensaje' => 'La guía no existe.',
                    'datos' => []
                ];
            }

            $titulo = $guia->title;
            $guia->delete();

            $this->auditoria->registrar(
                $userId,
                'GUIDE_DELETE',
                "Eliminación de la guía institucional '{$titulo}'.",
                'Guide',
                $id
            );

            return [
                'resultado' => true,
                'mensaje' => 'Guía eliminada correctamente.',
                'datos' => []
            ];
        } catch (\Throwable $e) {
            Log::error('Error al eliminar guía', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Ocurrió un error al eliminar la guía.',
                'datos' => []
            ];
        }
    }
}
