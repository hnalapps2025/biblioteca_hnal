<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CategoriaService;
use App\Services\GuiaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminGuiaController extends Controller
{
    protected GuiaService $guiaService;
    protected CategoriaService $categoriaService;

    public function __construct(GuiaService $guiaService, CategoriaService $categoriaService)
    {
        $this->guiaService = $guiaService;
        $this->categoriaService = $categoriaService;
    }

    public function index(): View
    {
        $respuesta = $this->guiaService->obtenerTodas();
        $categorias = $this->categoriaService->obtenerTodas(false)['datos'] ?? [];

        return view('admin.guias.index', [
            'guias' => $respuesta['datos'] ?? [],
            'categorias' => $categorias,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'string', 'in:ACTIVO,INACTIVO'],
            'cover' => ['nullable', 'image', 'max:4096'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:51200'],
        ], [
            'title.required' => 'El título de la guía es obligatorio.',
            'file.required' => 'Debe adjuntar el archivo PDF de la guía.',
            'file.mimes' => 'El archivo debe ser un PDF válido.',
        ]);

        $respuesta = $this->guiaService->crear(
            $datos,
            $request->file('cover'),
            $request->file('file'),
            Auth::id()
        );

        return back()->with('alerta', [
            'tipo' => $respuesta['resultado'] ? 'success' : 'danger',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $datos = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'string', 'in:ACTIVO,INACTIVO'],
            'cover' => ['nullable', 'image', 'max:4096'],
            'file' => ['nullable', 'file', 'mimes:pdf', 'max:51200'],
        ]);

        $respuesta = $this->guiaService->actualizar(
            $id,
            $datos,
            $request->file('cover'),
            $request->file('file'),
            Auth::id()
        );

        return back()->with('alerta', [
            'tipo' => $respuesta['resultado'] ? 'success' : 'danger',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        $respuesta = $this->guiaService->eliminar($id, Auth::id());

        return back()->with('alerta', [
            'tipo' => $respuesta['resultado'] ? 'success' : 'danger',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }
}
