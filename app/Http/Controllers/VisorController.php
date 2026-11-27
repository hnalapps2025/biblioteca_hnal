<?php

namespace App\Http\Controllers;

use App\Services\LibroService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VisorController extends Controller
{
    protected LibroService $libroService;

    public function __construct(LibroService $libroService)
    {
        $this->libroService = $libroService;
    }

    /**
     * Carga la interfaz del visor interactivo para el lector autenticado.
     */
    public function visor(int $id): View
    {
        $respuesta = $this->libroService->autorizarVisualizacion($id, Auth::id());

        if (!$respuesta['resultado']) {
            abort(404, $respuesta['mensaje']);
        }

        $libro = $respuesta['datos']['libro'];
        $usuario = Auth::user();

        // Datos para la marca de agua dinámica institucional
        $marcaAgua = [
            'usuario' => $usuario->full_name,
            'correo' => $usuario->email,
            'fecha' => now()->format('d/m/Y H:i'),
            'ip' => request()->ip(),
            'institucion' => config('app.name'),
        ];

        return view('visor.index', [
            'libro' => $libro,
            'marcaAgua' => $marcaAgua,
            'streamUrl' => route('libros.stream', ['id' => $libro->id]),
        ]);
    }

    /**
     * Transmite el archivo PDF de manera autenticada desde el almacenamiento privado.
     */
    public function streamPdf(int $id): StreamedResponse
    {
        $respuesta = $this->libroService->obtenerPorId($id);

        if (!$respuesta['resultado'] || empty($respuesta['datos']['libro'])) {
            abort(404, 'Publicación no disponible.');
        }

        $libro = $respuesta['datos']['libro'];
        $ruta = $libro->file_path;

        if (!$ruta || !Storage::disk('private')->exists($ruta)) {
            abort(404, 'Archivo físico no disponible.');
        }

        $stream = Storage::disk('private')->readStream($ruta);
        $size = Storage::disk('private')->size($ruta);

        return response()->stream(function () use ($stream) {
            fpassthru($stream);
            if (is_resource($stream)) {
                fclose($stream);
            }
        }, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Length' => $size,
            'Content-Disposition' => 'inline; filename="' . ($libro->file_name ?: 'documento.pdf') . '"',
            'Cache-Control' => 'private, no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
