<?php

namespace App\Http\Controllers;

use App\Services\GuiaService;
use App\Services\LibroService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DescargaController extends Controller
{
    protected LibroService $libroService;
    protected GuiaService $guiaService;

    public function __construct(LibroService $libroService, GuiaService $guiaService)
    {
        $this->libroService = $libroService;
        $this->guiaService = $guiaService;
    }

    /**
     * Descarga de libros y publicaciones digitales.
     * Requisito 5.3: Permitido para todos los usuarios autenticados sin restricción de red ni dispositivo.
     */
    public function descargarLibro(int $id, Request $request): StreamedResponse
    {
        $respuesta = $this->libroService->autorizarDescarga(
            $id,
            Auth::id(),
            $request->ip(),
            $request->userAgent()
        );

        if (!$respuesta['resultado']) {
            abort(404, $respuesta['mensaje']);
        }

        $datos = $respuesta['datos'];

        return Storage::disk($datos['disk'] ?? 'private')->download(
            $datos['ruta'],
            $datos['nombre'],
            [
                'Content-Type' => $datos['mime'] ?? 'application/pdf',
                'Cache-Control' => 'private, must-revalidate, post-check=0, pre-check=0',
                'Pragma' => 'public',
            ]
        );
    }

    /**
     * Descarga de guías institucionales.
     */
    public function descargarGuia(int $id, Request $request): StreamedResponse
    {
        $respuesta = $this->guiaService->autorizarDescarga(
            $id,
            Auth::id(),
            $request->ip(),
            $request->userAgent()
        );

        if (!$respuesta['resultado']) {
            abort(404, $respuesta['mensaje']);
        }

        $datos = $respuesta['datos'];

        return Storage::disk($datos['disk'] ?? 'private')->download(
            $datos['ruta'],
            $datos['nombre'],
            [
                'Content-Type' => $datos['mime'] ?? 'application/pdf',
                'Cache-Control' => 'private, must-revalidate',
            ]
        );
    }
}
