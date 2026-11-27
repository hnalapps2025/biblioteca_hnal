<?php

namespace App\Services;

use App\Models\Book;
use App\Models\BookFile;
use App\Models\DownloadLog;
use App\Models\Keyword;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LibroService
{
    protected AuditoriaService $auditoria;

    public function __construct(AuditoriaService $auditoria)
    {
        $this->auditoria = $auditoria;
    }

    /**
     * Consulta el catálogo de libros con filtros avanzados y paginación.
     */
    public function obtenerCatalogo(array $filtros = [], int $perPage = 12): array
    {
        try {
            $query = Book::with(['authors', 'categories', 'publisher', 'language'])
                ->where('status', 'ACTIVO');

            // Búsqueda textual general
            if (!empty($filtros['q'])) {
                $termino = trim($filtros['q']);
                $query->where(function ($q) use ($termino) {
                    $q->where('title', 'like', "%{$termino}%")
                      ->orWhere('isbn', 'like', "%{$termino}%")
                      ->orWhere('synopsis', 'like', "%{$termino}%")
                      ->orWhereHas('authors', function ($qa) use ($termino) {
                          $qa->where('first_name', 'like', "%{$termino}%")
                             ->orWhere('last_name', 'like', "%{$termino}%");
                      })
                      ->orWhereHas('publisher', function ($qp) use ($termino) {
                          $qp->where('name', 'like', "%{$termino}%");
                      })
                      ->orWhereHas('keywords', function ($qk) use ($termino) {
                          $qk->where('name', 'like', "%{$termino}%");
                      });
                });
            }

            // Filtro por categoría
            if (!empty($filtros['categoria'])) {
                $cat = $filtros['categoria'];
                $query->whereHas('categories', function ($qc) use ($cat) {
                    if (is_numeric($cat)) {
                        $qc->where('categories.id', (int) $cat);
                    } else {
                        $qc->where('categories.slug', $cat);
                    }
                });
            }

            // Filtro por autor
            if (!empty($filtros['autor'])) {
                $autorId = (int) $filtros['autor'];
                $query->whereHas('authors', function ($qa) use ($autorId) {
                    $qa->where('authors.id', $autorId);
                });
            }

            // Filtro por editorial
            if (!empty($filtros['editorial'])) {
                $query->where('publisher_id', (int) $filtros['editorial']);
            }

            // Filtro por idioma
            if (!empty($filtros['idioma'])) {
                $query->where('language_id', (int) $filtros['idioma']);
            }

            // Filtro por año de publicación
            if (!empty($filtros['anio'])) {
                $query->where('publication_year', (int) $filtros['anio']);
            }

            // Ordenamiento
            $orden = $filtros['orden'] ?? 'recientes';
            match ($orden) {
                'titulo_asc' => $query->orderBy('title', 'asc'),
                'titulo_desc' => $query->orderBy('title', 'desc'),
                'populares' => $query->orderByDesc('views_count'),
                'descargas' => $query->orderByDesc('downloads_count'),
                'antiguos' => $query->orderBy('publication_year', 'asc'),
                default => $query->orderByDesc('is_featured')->orderByDesc('created_at'),
            };

            $libros = $query->paginate($perPage);

            return [
                'resultado' => true,
                'mensaje' => $libros->isEmpty() ? 'No se encontraron publicaciones con los criterios seleccionados.' : 'Publicaciones consultadas exitosamente.',
                'datos' => [
                    'items' => $libros->items(),
                    'total' => $libros->total(),
                    'pagina_actual' => $libros->currentPage(),
                    'ultima_pagina' => $libros->lastPage(),
                    'paginador' => $libros,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al consultar catálogo de libros', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Ocurrió un error al consultar el catálogo de publicaciones.',
                'datos' => []
            ];
        }
    }

    /**
     * Retorna los libros destacados para la portada del catálogo.
     */
    public function obtenerDestacados(int $limite = 6): array
    {
        try {
            $destacados = Book::with(['authors', 'categories'])
                ->where('status', 'ACTIVO')
                ->where('is_featured', true)
                ->orderByDesc('views_count')
                ->limit($limite)
                ->get();

            return [
                'resultado' => true,
                'mensaje' => 'Libros destacados obtenidos correctamente.',
                'datos' => $destacados->toArray()
            ];
        } catch (\Throwable $e) {
            Log::error('Error al obtener libros destacados', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'No fue posible obtener las publicaciones destacadas.',
                'datos' => []
            ];
        }
    }

    /**
     * Retorna las publicaciones añadidas recientemente.
     */
    public function obtenerRecientes(int $limite = 8): array
    {
        try {
            $recientes = Book::with(['authors', 'categories', 'publisher'])
                ->where('status', 'ACTIVO')
                ->orderByDesc('created_at')
                ->limit($limite)
                ->get();

            return [
                'resultado' => true,
                'mensaje' => 'Publicaciones recientes obtenidas correctamente.',
                'datos' => $recientes->toArray()
            ];
        } catch (\Throwable $e) {
            Log::error('Error al obtener libros recientes', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'No fue posible obtener las publicaciones recientes.',
                'datos' => []
            ];
        }
    }

    /**
     * Retorna el detalle de un libro por su ID.
     */
    public function obtenerPorId(int $id): array
    {
        try {
            $libro = Book::with(['authors', 'categories', 'publisher', 'language', 'keywords', 'files'])
                ->find($id);

            if (!$libro) {
                return [
                    'resultado' => false,
                    'mensaje' => 'La publicación solicitada no existe o no se encuentra disponible.',
                    'datos' => []
                ];
            }

            return [
                'resultado' => true,
                'mensaje' => 'Ficha del libro obtenida correctamente.',
                'datos' => [
                    'libro' => $libro,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al obtener libro por ID', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Error al obtener la información de la publicación.',
                'datos' => []
            ];
        }
    }

    /**
     * Retorna el detalle de un libro por su slug.
     */
    public function obtenerPorSlug(string $slug): array
    {
        try {
            $libro = Book::with(['authors', 'categories', 'publisher', 'language', 'keywords'])
                ->where('slug', $slug)
                ->first();

            if (!$libro || $libro->status !== 'ACTIVO') {
                return [
                    'resultado' => false,
                    'mensaje' => 'La publicación solicitada no se encuentra disponible.',
                    'datos' => []
                ];
            }

            return [
                'resultado' => true,
                'mensaje' => 'Ficha del libro obtenida correctamente.',
                'datos' => [
                    'libro' => $libro,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al consultar libro por slug', [
                'slug' => $slug,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Error al consultar la publicación.',
                'datos' => []
            ];
        }
    }

    /**
     * Registra un nuevo libro con sus relaciones y archivos protegidos.
     */
    public function crear(
        array $datos,
        ?UploadedFile $portada = null,
        ?UploadedFile $documento = null,
        int $userId = 1
    ): array {
        return DB::transaction(function () use ($datos, $portada, $documento, $userId) {
            try {
                $slugBase = Str::slug($datos['title']);
                $slug = $slugBase;
                $contador = 1;
                while (Book::where('slug', $slug)->exists()) {
                    $slug = "{$slugBase}-{$contador}";
                    $contador++;
                }

                $coverPath = null;
                if ($portada && $portada->isValid()) {
                    $coverName = Str::uuid() . '.' . $portada->getClientOriginalExtension();
                    $coverPath = $portada->storeAs('covers', $coverName, 'public');
                }

                $filePath = null;
                $fileName = null;
                $fileSize = null;
                $mimeType = null;

                if ($documento && $documento->isValid()) {
                    $docName = Str::uuid() . '.pdf';
                    // Almacenamiento estrictamente PRIVADO
                    $filePath = $documento->storeAs('books/documents', $docName, 'private');
                    $fileName = $documento->getClientOriginalName();
                    $fileSize = $documento->getSize();
                    $mimeType = $documento->getMimeType();
                }

                $libro = Book::create([
                    'title' => trim($datos['title']),
                    'slug' => $slug,
                    'synopsis' => trim($datos['synopsis'] ?? ''),
                    'publisher_id' => !empty($datos['publisher_id']) ? (int) $datos['publisher_id'] : null,
                    'language_id' => !empty($datos['language_id']) ? (int) $datos['language_id'] : null,
                    'publication_year' => !empty($datos['publication_year']) ? (int) $datos['publication_year'] : null,
                    'isbn' => !empty($datos['isbn']) ? trim($datos['isbn']) : null,
                    'page_count' => !empty($datos['page_count']) ? (int) $datos['page_count'] : null,
                    'document_type' => $datos['document_type'] ?? 'LIBRO',
                    'cover_path' => $coverPath,
                    'file_path' => $filePath,
                    'file_name' => $fileName,
                    'file_size_bytes' => $fileSize,
                    'mime_type' => $mimeType,
                    'status' => $datos['status'] ?? 'ACTIVO',
                    'is_featured' => !empty($datos['is_featured']),
                    'published_at' => now(),
                ]);

                // Asignar autores
                if (!empty($datos['autores'])) {
                    $libro->authors()->sync($datos['autores']);
                }

                // Asignar categorías
                if (!empty($datos['categorias'])) {
                    $libro->categories()->sync($datos['categorias']);
                }

                // Asignar palabras clave
                if (!empty($datos['keywords_text'])) {
                    $palabras = array_map('trim', explode(',', $datos['keywords_text']));
                    $keywordIds = [];
                    foreach ($palabras as $p) {
                        if ($p !== '') {
                            $kw = Keyword::firstOrCreate(
                                ['slug' => Str::slug($p)],
                                ['name' => $p]
                            );
                            $keywordIds[] = $kw->id;
                        }
                    }
                    $libro->keywords()->sync($keywordIds);
                }

                // Registrar en histórico de archivos
                if ($filePath) {
                    BookFile::create([
                        'book_id' => $libro->id,
                        'file_name' => basename($filePath),
                        'original_name' => $fileName,
                        'file_path' => $filePath,
                        'file_size_bytes' => $fileSize,
                        'mime_type' => $mimeType,
                        'version' => 1,
                        'is_current' => true,
                    ]);
                }

                $this->auditoria->registrar(
                    $userId,
                    'BOOK_CREATE',
                    "Registro del libro '{$libro->title}'.",
                    'Book',
                    $libro->id,
                    null,
                    null,
                    null,
                    $libro->toArray()
                );

                return [
                    'resultado' => true,
                    'mensaje' => 'Publicación registrada exitosamente.',
                    'datos' => [
                        'libro' => $libro,
                        'id' => $libro->id,
                    ]
                ];
            } catch (\Throwable $e) {
                Log::error('Error al registrar libro', [
                    'error' => $e->getMessage()
                ]);

                return [
                    'resultado' => false,
                    'mensaje' => 'No fue posible registrar la publicación.',
                    'datos' => []
                ];
            }
        });
    }

    /**
     * Actualiza un libro existente.
     */
    public function actualizar(
        int $id,
        array $datos,
        ?UploadedFile $portada = null,
        ?UploadedFile $documento = null,
        int $userId = 1
    ): array {
        return DB::transaction(function () use ($id, $datos, $portada, $documento, $userId) {
            try {
                $libro = Book::find($id);

                if (!$libro) {
                    return [
                        'resultado' => false,
                        'mensaje' => 'El libro a modificar no existe.',
                        'datos' => []
                    ];
                }

                $anterior = $libro->toArray();

                if (!empty($portada) && $portada->isValid()) {
                    if ($libro->cover_path && Storage::disk('public')->exists($libro->cover_path)) {
                        Storage::disk('public')->delete($libro->cover_path);
                    }
                    $coverName = Str::uuid() . '.' . $portada->getClientOriginalExtension();
                    $libro->cover_path = $portada->storeAs('covers', $coverName, 'public');
                }

                if (!empty($documento) && $documento->isValid()) {
                    $docName = Str::uuid() . '.pdf';
                    $nuevoPath = $documento->storeAs('books/documents', $docName, 'private');

                    // Marcar versiones anteriores como no vigentes
                    BookFile::where('book_id', $libro->id)->update(['is_current' => false]);
                    $maxVersion = BookFile::where('book_id', $libro->id)->max('version') ?? 0;

                    BookFile::create([
                        'book_id' => $libro->id,
                        'file_name' => basename($nuevoPath),
                        'original_name' => $documento->getClientOriginalName(),
                        'file_path' => $nuevoPath,
                        'file_size_bytes' => $documento->getSize(),
                        'mime_type' => $documento->getMimeType(),
                        'version' => $maxVersion + 1,
                        'is_current' => true,
                    ]);

                    $libro->file_path = $nuevoPath;
                    $libro->file_name = $documento->getClientOriginalName();
                    $libro->file_size_bytes = $documento->getSize();
                    $libro->mime_type = $documento->getMimeType();
                }

                $libro->title = trim($datos['title']);
                $libro->synopsis = trim($datos['synopsis'] ?? '');
                $libro->publisher_id = !empty($datos['publisher_id']) ? (int) $datos['publisher_id'] : null;
                $libro->language_id = !empty($datos['language_id']) ? (int) $datos['language_id'] : null;
                $libro->publication_year = !empty($datos['publication_year']) ? (int) $datos['publication_year'] : null;
                $libro->isbn = !empty($datos['isbn']) ? trim($datos['isbn']) : null;
                $libro->page_count = !empty($datos['page_count']) ? (int) $datos['page_count'] : null;
                $libro->document_type = $datos['document_type'] ?? $libro->document_type;
                $libro->status = $datos['status'] ?? $libro->status;
                $libro->is_featured = !empty($datos['is_featured']);
                $libro->save();

                if (isset($datos['autores'])) {
                    $libro->authors()->sync($datos['autores']);
                }

                if (isset($datos['categorias'])) {
                    $libro->categories()->sync($datos['categorias']);
                }

                if (isset($datos['keywords_text'])) {
                    $palabras = array_map('trim', explode(',', $datos['keywords_text']));
                    $keywordIds = [];
                    foreach ($palabras as $p) {
                        if ($p !== '') {
                            $kw = Keyword::firstOrCreate(
                                ['slug' => Str::slug($p)],
                                ['name' => $p]
                            );
                            $keywordIds[] = $kw->id;
                        }
                    }
                    $libro->keywords()->sync($keywordIds);
                }

                $this->auditoria->registrar(
                    $userId,
                    'BOOK_UPDATE',
                    "Modificación de la publicación '{$libro->title}'.",
                    'Book',
                    $libro->id,
                    null,
                    null,
                    $anterior,
                    $libro->toArray()
                );

                return [
                    'resultado' => true,
                    'mensaje' => 'Publicación actualizada correctamente.',
                    'datos' => [
                        'libro' => $libro,
                    ]
                ];
            } catch (\Throwable $e) {
                Log::error('Error al actualizar publicación', [
                    'id' => $id,
                    'error' => $e->getMessage()
                ]);

                return [
                    'resultado' => false,
                    'mensaje' => 'No fue posible actualizar la publicación.',
                    'datos' => []
                ];
            }
        });
    }

    /**
     * Retira temporalmente una publicación del catálogo público.
     */
    public function retirar(int $id, int $userId): array
    {
        try {
            $libro = Book::find($id);

            if (!$libro) {
                return [
                    'resultado' => false,
                    'mensaje' => 'El libro no existe.',
                    'datos' => []
                ];
            }

            $libro->status = 'RETIRADO';
            $libro->save();

            $this->auditoria->registrar(
                $userId,
                'BOOK_RETIRE',
                "Publicación '{$libro->title}' marcada como RETIRADA.",
                'Book',
                $libro->id
            );

            return [
                'resultado' => true,
                'mensaje' => 'La publicación fue retirada del catálogo exitosamente.',
                'datos' => []
            ];
        } catch (\Throwable $e) {
            Log::error('Error al retirar libro', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Ocurrió un error al retirar la publicación.',
                'datos' => []
            ];
        }
    }

    /**
     * Reactiva una publicación retirada.
     */
    public function reactivar(int $id, int $userId): array
    {
        try {
            $libro = Book::find($id);

            if (!$libro) {
                return [
                    'resultado' => false,
                    'mensaje' => 'El libro no existe.',
                    'datos' => []
                ];
            }

            $libro->status = 'ACTIVO';
            $libro->save();

            $this->auditoria->registrar(
                $userId,
                'BOOK_REACTIVATE',
                "Publicación '{$libro->title}' reactivada al catálogo.",
                'Book',
                $libro->id
            );

            return [
                'resultado' => true,
                'mensaje' => 'La publicación ha sido reactivada en el catálogo.',
                'datos' => []
            ];
        } catch (\Throwable $e) {
            Log::error('Error al reactivar libro', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Ocurrió un error al reactivar la publicación.',
                'datos' => []
            ];
        }
    }

    /**
     * Elimina lógicamente un libro (Soft Delete).
     */
    public function eliminar(int $id, int $userId): array
    {
        try {
            $libro = Book::find($id);

            if (!$libro) {
                return [
                    'resultado' => false,
                    'mensaje' => 'El libro no existe.',
                    'datos' => []
                ];
            }

            $titulo = $libro->title;
            $libro->delete();

            $this->auditoria->registrar(
                $userId,
                'BOOK_DELETE',
                "Eliminación lógica de la publicación '{$titulo}'.",
                'Book',
                $id
            );

            return [
                'resultado' => true,
                'mensaje' => 'La publicación ha sido eliminada del sistema.',
                'datos' => []
            ];
        } catch (\Throwable $e) {
            Log::error('Error al eliminar libro', [
                'id' => $id,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Ocurrió un error al eliminar la publicación.',
                'datos' => []
            ];
        }
    }

    /**
     * Autoriza la descarga de un libro y registra la auditoría.
     * Según Requisito 5.3: Disponible para cualquier usuario autenticado desde cualquier dispositivo.
     */
    public function autorizarDescarga(int $id, int $userId, ?string $ipAddress = null, ?string $userAgent = null): array
    {
        try {
            $libro = Book::find($id);

            if (!$libro || $libro->status !== 'ACTIVO') {
                return [
                    'resultado' => false,
                    'mensaje' => 'El libro no existe o no está disponible.',
                    'datos' => []
                ];
            }

            $ruta = $libro->file_path;

            if (!$ruta || !Storage::disk('private')->exists($ruta)) {
                return [
                    'resultado' => false,
                    'mensaje' => 'El documento digital no se encuentra disponible en almacenamiento.',
                    'datos' => []
                ];
            }

            $ip = $ipAddress ?? request()->ip();

            // Registrar log de descarga para auditoría y estadísticas
            DownloadLog::create([
                'user_id' => $userId,
                'downloadable_type' => 'Book',
                'downloadable_id' => $libro->id,
                'ip_address' => $ip,
                'user_agent' => $userAgent ?? substr(request()->userAgent() ?? '', 0, 500),
                'downloaded_at' => now(),
            ]);

            // Incrementar contador de descargas
            $libro->increment('downloads_count');

            $this->auditoria->registrar(
                $userId,
                'DOWNLOAD_BOOK',
                "Descarga autorizada del libro '{$libro->title}'.",
                'Book',
                $libro->id,
                $ip,
                $userAgent
            );

            return [
                'resultado' => true,
                'mensaje' => 'Documento autorizado para descarga.',
                'datos' => [
                    'ruta' => $ruta,
                    'nombre' => $libro->file_name ?: (Str::slug($libro->title) . '.pdf'),
                    'mime' => $libro->mime_type ?: 'application/pdf',
                    'disk' => 'private',
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al descargar libro', [
                'libro_id' => $id,
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'No fue posible autorizar la descarga del documento.',
                'datos' => []
            ];
        }
    }

    /**
     * Autoriza e incrementa vistas para el visualizador de documentos.
     */
    public function autorizarVisualizacion(int $id, int $userId): array
    {
        try {
            $libro = Book::find($id);

            if (!$libro || $libro->status !== 'ACTIVO') {
                return [
                    'resultado' => false,
                    'mensaje' => 'El documento no está disponible para visualización.',
                    'datos' => []
                ];
            }

            $ruta = $libro->file_path;

            if (!$ruta || !Storage::disk('private')->exists($ruta)) {
                return [
                    'resultado' => false,
                    'mensaje' => 'El archivo físico del documento no existe en almacenamiento.',
                    'datos' => []
                ];
            }

            $libro->increment('views_count');

            return [
                'resultado' => true,
                'mensaje' => 'Visualización autorizada.',
                'datos' => [
                    'libro' => $libro,
                    'ruta' => $ruta,
                    'nombre' => $libro->file_name ?: 'documento.pdf',
                    'disk' => 'private',
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al autorizar visualización de libro', [
                'id' => $id,
                'user_id' => $userId,
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'No fue posible abrir el visor del documento.',
                'datos' => []
            ];
        }
    }
}
