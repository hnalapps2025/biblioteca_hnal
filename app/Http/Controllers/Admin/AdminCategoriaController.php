<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\CategoriaService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminCategoriaController extends Controller
{
    protected CategoriaService $categoriaService;

    public function __construct(CategoriaService $categoriaService)
    {
        $this->categoriaService = $categoriaService;
    }

    public function index(): View
    {
        $respuesta = $this->categoriaService->obtenerTodas(false);

        return view('admin.categorias.index', [
            'categorias' => $respuesta['datos'] ?? [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:50'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
        ], [
            'name.required' => 'El nombre de la categoría es obligatorio.',
        ]);

        $respuesta = $this->categoriaService->crear(
            $datos,
            $request->file('cover_image'),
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
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'icon' => ['nullable', 'string', 'max:50'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
            'cover_image' => ['nullable', 'image', 'max:4096'],
        ]);

        $respuesta = $this->categoriaService->actualizar(
            $id,
            $datos,
            $request->file('cover_image'),
            Auth::id()
        );

        return back()->with('alerta', [
            'tipo' => $respuesta['resultado'] ? 'success' : 'danger',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        $respuesta = $this->categoriaService->eliminar($id, Auth::id());

        return back()->with('alerta', [
            'tipo' => $respuesta['resultado'] ? 'success' : 'danger',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }
}
