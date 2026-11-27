<?php

namespace App\Http\Controllers;

use App\Services\AutorService;
use App\Services\BannerService;
use App\Services\CategoriaService;
use App\Services\EditorialService;
use App\Services\GuiaService;
use App\Services\IdiomaService;
use App\Services\LibroService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogoController extends Controller
{
    protected LibroService $libroService;
    protected CategoriaService $categoriaService;
    protected BannerService $bannerService;
    protected GuiaService $guiaService;
    protected AutorService $autorService;
    protected EditorialService $editorialService;
    protected IdiomaService $idiomaService;

    public function __construct(
        LibroService $libroService,
        CategoriaService $categoriaService,
        BannerService $bannerService,
        GuiaService $guiaService,
        AutorService $autorService,
        EditorialService $editorialService,
        IdiomaService $idiomaService
    ) {
        $this->libroService = $libroService;
        $this->categoriaService = $categoriaService;
        $this->bannerService = $bannerService;
        $this->guiaService = $guiaService;
        $this->autorService = $autorService;
        $this->editorialService = $editorialService;
        $this->idiomaService = $idiomaService;
    }

    /**
     * Portada principal de la Biblioteca Digital Institucional.
     */
    public function index(): View
    {
        $bannersResp = $this->bannerService->obtenerVigentes('HOME_PRINCIPAL');
        $destacadosResp = $this->libroService->obtenerDestacados(6);
        $recientesResp = $this->libroService->obtenerRecientes(8);
        $categoriasResp = $this->categoriaService->obtenerTodas(true);
        $guiasResp = $this->guiaService->obtenerPublicas(6);

        return view('catalogo.index', [
            'banners' => $bannersResp['datos'] ?? [],
            'destacados' => $destacadosResp['datos'] ?? [],
            'recientes' => $recientesResp['datos'] ?? [],
            'categorias' => $categoriasResp['datos'] ?? [],
            'guias' => $guiasResp['datos'] ?? [],
        ]);
    }

    /**
     * Motor de búsqueda y filtrado avanzado de publicaciones.
     */
    public function catalogo(Request $request): View
    {
        $filtros = $request->only(['q', 'categoria', 'autor', 'editorial', 'idioma', 'anio', 'orden']);

        $librosResp = $this->libroService->obtenerCatalogo($filtros, 12);
        $categoriasResp = $this->categoriaService->obtenerTodas(true);
        $autoresResp = $this->autorService->obtenerTodos(true);
        $editorialesResp = $this->editorialService->obtenerTodas(true);
        $idiomasResp = $this->idiomaService->obtenerTodos(true);

        return view('catalogo.catalogo', [
            'items' => $librosResp['datos']['items'] ?? [],
            'paginador' => $librosResp['datos']['paginador'] ?? null,
            'total' => $librosResp['datos']['total'] ?? 0,
            'mensaje' => $librosResp['mensaje'],
            'filtros' => $filtros,
            'categorias' => $categoriasResp['datos'] ?? [],
            'autores' => $autoresResp['datos'] ?? [],
            'editoriales' => $editorialesResp['datos'] ?? [],
            'idiomas' => $idiomasResp['datos'] ?? [],
        ]);
    }
}
