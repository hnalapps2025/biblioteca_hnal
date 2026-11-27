<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AutorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminAutorController extends Controller
{
    protected AutorService $autorService;

    public function __construct(AutorService $autorService)
    {
        $this->autorService = $autorService;
    }

    public function index(): View
    {
        $respuesta = $this->autorService->obtenerTodos(false);

        return view('admin.autores.index', [
            'autores' => $respuesta['datos'] ?? [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'biography' => ['nullable', 'string'],
            'nationality' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ], [
            'first_name.required' => 'El nombre del autor es obligatorio.',
            'last_name.required' => 'Los apellidos del autor son obligatorios.',
        ]);

        $respuesta = $this->autorService->crear(
            $datos,
            $request->file('photo'),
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
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'biography' => ['nullable', 'string'],
            'nationality' => ['nullable', 'string', 'max:100'],
            'is_active' => ['nullable', 'boolean'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ]);

        $respuesta = $this->autorService->actualizar(
            $id,
            $datos,
            $request->file('photo'),
            Auth::id()
        );

        return back()->with('alerta', [
            'tipo' => $respuesta['resultado'] ? 'success' : 'danger',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }

    public function destroy(int $id): RedirectResponse
    {
        $respuesta = $this->autorService->eliminar($id, Auth::id());

        return back()->with('alerta', [
            'tipo' => $respuesta['resultado'] ? 'success' : 'danger',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }
}
