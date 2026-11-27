<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\LectorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminLectorController extends Controller
{
    protected LectorService $lectorService;

    public function __construct(LectorService $lectorService)
    {
        $this->lectorService = $lectorService;
    }

    public function index(Request $request): View
    {
        $filtros = $request->only(['q', 'estado', 'verificado']);
        $respuesta = $this->lectorService->obtenerLectores($filtros, 15);

        return view('admin.lectores.index', [
            'lectores' => $respuesta['datos']['paginador'] ?? null,
            'filtros' => $filtros,
        ]);
    }

    public function show(int $id): View
    {
        $respuesta = $this->lectorService->obtenerLector($id);

        if (!$respuesta['resultado'] || empty($respuesta['datos']['lector'])) {
            abort(404, 'Lector no encontrado.');
        }

        return view('admin.lectores.show', [
            'lector' => $respuesta['datos']['lector'],
        ]);
    }

    public function toggleStatus(Request $request, int $id): RedirectResponse
    {
        $activo = (bool) $request->input('activo', 1);
        $respuesta = $this->lectorService->cambiarEstado($id, $activo, Auth::id());

        return back()->with('alerta', [
            'tipo' => $respuesta['resultado'] ? 'success' : 'danger',
            'mensaje' => $respuesta['mensaje'],
        ]);
    }
}
