<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\EstadisticaService;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    protected EstadisticaService $estadisticaService;

    public function __construct(EstadisticaService $estadisticaService)
    {
        $this->estadisticaService = $estadisticaService;
    }

    public function index(): View
    {
        $respuesta = $this->estadisticaService->obtenerMetricasDashboard();

        return view('admin.dashboard', [
            'metricas' => $respuesta['datos'] ?? [],
        ]);
    }
}
