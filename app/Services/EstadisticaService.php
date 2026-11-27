<?php

namespace App\Services;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\DownloadLog;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class EstadisticaService
{
    /**
     * Retorna todas las métricas e indicadores para el dashboard administrativo.
     */
    public function obtenerMetricasDashboard(): array
    {
        try {
            $totalLibros = Book::count();
            $librosActivos = Book::where('status', 'ACTIVO')->count();
            $librosRetirados = Book::where('status', 'RETIRADO')->count();
            $librosBorrador = Book::where('status', 'BORRADOR')->count();

            $totalCategorias = Category::count();
            $totalAutores = Author::count();
            $totalLectores = User::where('role', 'LECTOR')->count();
            $lectoresActivos = User::where('role', 'LECTOR')->where('is_active', true)->count();

            $totalDescargas = DownloadLog::count();

            // Libros más consultados
            $masConsultados = Book::with('authors')
                ->where('status', 'ACTIVO')
                ->orderByDesc('views_count')
                ->limit(5)
                ->get();

            // Libros más descargados
            $masDescargados = Book::with('authors')
                ->where('status', 'ACTIVO')
                ->orderByDesc('downloads_count')
                ->limit(5)
                ->get();

            // Últimos libros registrados
            $ultimosLibros = Book::with(['authors', 'categories'])
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();

            // Últimos lectores registrados
            $ultimosLectores = User::where('role', 'LECTOR')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();

            return [
                'resultado' => true,
                'mensaje' => 'Estadísticas del dashboard calculadas correctamente.',
                'datos' => [
                    'total_libros' => $totalLibros,
                    'libros_activos' => $librosActivos,
                    'libros_retirados' => $librosRetirados,
                    'libros_borrador' => $librosBorrador,
                    'total_categorias' => $totalCategorias,
                    'total_autores' => $totalAutores,
                    'total_lectores' => $totalLectores,
                    'lectores_activos' => $lectoresActivos,
                    'total_descargas' => $totalDescargas,
                    'mas_consultados' => $masConsultados,
                    'mas_descargados' => $masDescargados,
                    'ultimos_libros' => $ultimosLibros,
                    'ultimos_lectores' => $ultimosLectores,
                ]
            ];
        } catch (\Throwable $e) {
            Log::error('Error al generar estadísticas de dashboard', [
                'error' => $e->getMessage()
            ]);

            return [
                'resultado' => false,
                'mensaje' => 'Error al calcular las métricas estadísticas.',
                'datos' => []
            ];
        }
    }
}
