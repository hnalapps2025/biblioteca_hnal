<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\EditorialService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminEditorialController extends Controller
{
    protected EditorialService $editorialService;

    public function __construct(EditorialService $editorialService)
    {
        $this->editorialService = $editorialService;
    }

    public function index(): View
    {
        $respuesta = $this->editorialService->obtenerTodas(false);

        return view('admin.editoriales.index', [
            'editoriales' => $respuesta['datos'] ?? [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:150', 'unique:publishers,name'],
            'description' => ['nullable', 'string'],
            'country' => ['nullable', 'string', 'max:100'],
            'website' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'El nombre de la editorial es obligatorio.',
            'name.unique' => 'Ya existe una editorial registrada con ese nombre.',
        ]);

        $respuesta = $this->editorialService->crear($datos, Auth::id());

        return back()->with('alerta', [
            'tipo' => $respuesta['resultado'] ? 'success' : 'danger',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $datos = $request->validate([
            'name' => ['required', 'string', 'max:150', 'unique:publishers,name,' . $id],
            'description' => ['nullable', 'string'],
            'country' => ['nullable', 'string', 'max:100'],
            'website' => ['nullable', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $respuesta = $this->editorialService->actualizar($id, $datos, Auth::id());

        return back()->with('alerta', [
            'tipo' => $respuesta['resultado'] ? 'success' : 'danger',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        $respuesta = $this->editorialService->eliminar($id, Auth::id());

        return back()->with('alerta', [
            'tipo' => $respuesta['resultado'] ? 'success' : 'danger',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }
}
