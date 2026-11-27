<?php

namespace App\Http\Controllers;

use App\Services\LibroService;
use Illuminate\View\View;

class LibroDetalleController extends Controller
{
    protected LibroService $libroService;

    public function __construct(LibroService $libroService)
    {
        $this->libroService = $libroService;
    }

    public function show(string $slugOrId): View
    {
        if (is_numeric($slugOrId)) {
            $respuesta = $this->libroService->obtenerPorId((int) $slugOrId);
        } else {
            $respuesta = $this->libroService->obtenerPorSlug($slugOrId);
        }

        if (!$respuesta['resultado'] || empty($respuesta['datos']['libro'])) {
            abort(404, $respuesta['mensaje'] ?? 'La publicación solicitada no se encuentra disponible.');
        }

        $libro = $respuesta['datos']['libro'];

        // Libros relacionados de la misma categoría
        $categoriaId = $libro->categories->first()?->id;
        $relacionadosResp = $categoriaId
            ? $this->libroService->obtenerCatalogo(['categoria' => $categoriaId], 4)
            : ['datos' => ['items' => []]];

        $relacionados = collect($relacionadosResp['datos']['items'] ?? [])
            ->filter(fn ($item) => $item->id !== $libro->id)
            ->take(3);

        return view('catalogo.detalle', [
            'libro' => $libro,
            'relacionados' => $relacionados,
        ]);
    }
}
