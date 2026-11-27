<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AuditoriaService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminAuditoriaController extends Controller
{
    protected AuditoriaService $auditoriaService;

    public function __construct(AuditoriaService $auditoriaService)
    {
        $this->auditoriaService = $auditoriaService;
    }

    public function index(Request $request): View
    {
        $filtros = $request->only(['usuario', 'accion', 'fecha_desde', 'fecha_hasta']);
        $respuesta = $this->auditoriaService->obtenerLogs($filtros, 25);

        return view('admin.auditoria.index', [
            'logs' => $respuesta['datos']['paginador'] ?? null,
            'filtros' => $filtros,
        ]);
    }
}
