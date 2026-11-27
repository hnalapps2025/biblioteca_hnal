<?php

namespace App\Http\Controllers;

use App\Exceptions\PubMedApiException;
use App\Models\PubMedArticle;
use App\Models\PubMedFavorite;
use App\Services\PubMedService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

class PubMedController extends Controller
{
    protected PubMedService $pubMedService;

    public function __construct(PubMedService $pubMedService)
    {
        $this->pubMedService = $pubMedService;
    }

    /**
     * Módulo Principal de Búsqueda Científica en PubMed.
     */
    public function index(Request $request): View
    {
        $specialties = config('pubmed.specialties', []);
        $pubTypes = config('pubmed.publication_types', []);
        $sortOptions = config('pubmed.sort_options', []);

        $filtros = [
            'q' => trim((string) $request->input('q', '')),
            'specialty' => (string) $request->input('specialty', ''),
            'autor' => trim((string) $request->input('autor', '')),
            'year' => (string) $request->input('year', ''),
            'rango_anios' => (string) $request->input('rango_anios', ''),
            'pub_type' => (string) $request->input('pub_type', ''),
            'sort' => (string) $request->input('sort', 'relevance'),
            'search_field' => (string) $request->input('search_field', 'all'),
            'page' => max(1, (int) $request->input('page', 1)),
            'per_page' => 10,
        ];

        // Validar filtros contra listas permitidas
        if (!empty($filtros['specialty']) && !isset($specialties[$filtros['specialty']])) {
            $filtros['specialty'] = '';
        }
        if (!empty($filtros['pub_type']) && !isset($pubTypes[$filtros['pub_type']])) {
            $filtros['pub_type'] = '';
        }
        if (!in_array($filtros['sort'], ['relevance', 'pub_date'])) {
            $filtros['sort'] = 'relevance';
        }

        $results = [
            'total' => 0,
            'page' => 1,
            'per_page' => 10,
            'total_pages' => 0,
            'articles' => [],
            'query_term' => '',
            'query_translation' => null,
        ];

        $errorMessage = null;
        $hasSearched = false;

        // Comprobar si el usuario disparó una búsqueda
        $hasCriteria = $filtros['q'] !== ''
            || $filtros['specialty'] !== ''
            || $filtros['autor'] !== ''
            || $filtros['year'] !== ''
            || $filtros['rango_anios'] !== ''
            || $filtros['pub_type'] !== '';

        if ($hasCriteria) {
            $hasSearched = true;
            try {
                $results = $this->pubMedService->search($filtros);
            } catch (PubMedApiException $e) {
                $errorMessage = $e->getMessage();
                Log::warning("PubMedController: Fallo al consultar PubMed para búsqueda", [
                    'message' => $e->getMessage(),
                    'status' => $e->getHttpStatus(),
                ]);
            } catch (Throwable $e) {
                $errorMessage = "No se pudo establecer comunicación con el servicio de PubMed de NCBI en este momento.";
                Log::error("PubMedController Error inesperado: " . $e->getMessage());
            }
        }

        // Obtener la lista de PMIDs guardados en favoritos por el usuario actual
        $userFavorites = [];
        if (Auth::check()) {
            $userFavorites = PubMedFavorite::where('user_id', Auth::id())
                ->pluck('pmid')
                ->toArray();
        }

        return view('pubmed.index', [
            'results' => $results,
            'filtros' => $filtros,
            'specialties' => $specialties,
            'pubTypes' => $pubTypes,
            'sortOptions' => $sortOptions,
            'userFavorites' => $userFavorites,
            'hasSearched' => $hasSearched,
            'errorMessage' => $errorMessage,
        ]);
    }

    /**
     * Vista de detalle para una publicación científica individual.
     */
    public function show(string $pmid): View|RedirectResponse
    {
        $pmid = trim($pmid);

        if (!$pmid || !ctype_digit($pmid)) {
            return redirect()->route('pubmed.index')->with('alerta', [
                'tipo' => 'warning',
                'mensaje' => 'El identificador PMID de publicación no es válido.',
            ]);
        }

        $article = null;
        $errorMessage = null;

        try {
            $article = $this->pubMedService->getArticleByPmid($pmid);
        } catch (PubMedApiException $e) {
            $errorMessage = $e->getMessage();
        } catch (Throwable $e) {
            $errorMessage = "Error al obtener la información científica de NCBI.";
            Log::error("PubMedController::show Error: " . $e->getMessage());
        }

        if (!$article) {
            return redirect()->route('pubmed.index')->with('alerta', [
                'tipo' => 'danger',
                'mensaje' => $errorMessage ?: "No se encontró el artículo científico con PMID: {$pmid} en los registros de PubMed.",
            ]);
        }

        // Verificar si está en favoritos del usuario
        $isFavorite = false;
        $favoriteRecord = null;
        if (Auth::check()) {
            $favoriteRecord = PubMedFavorite::where('user_id', Auth::id())
                ->where('pmid', $pmid)
                ->first();
            $isFavorite = !is_null($favoriteRecord);
        }

        return view('pubmed.show', [
            'article' => $article,
            'isFavorite' => $isFavorite,
            'favoriteRecord' => $favoriteRecord,
            'errorMessage' => $errorMessage,
        ]);
    }

    /**
     * Alternar estado de favorito (Agregar o Quitar).
     * Soporta tanto peticiones AJAX (JSON) como envíos tradicionales de formularios.
     */
    public function toggleFavorite(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'pmid' => ['required', 'string', 'max:50'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $user = Auth::user();
        if (!$user) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'No autorizado'], 401);
            }
            return redirect()->route('login');
        }

        $pmid = trim($request->input('pmid'));
        $notes = $request->input('notes');

        $favorite = PubMedFavorite::where('user_id', $user->id)
            ->where('pmid', $pmid)
            ->first();

        if ($favorite) {
            $favorite->delete();
            $status = 'removed';
            $message = 'Artículo retirado de sus favoritos.';
        } else {
            // Asegurar que el artículo exista en la base de datos local para mantener la relación
            $localArticle = PubMedArticle::where('pmid', $pmid)->first();
            if (!$localArticle) {
                // Recuperar metadatos para persistir la referencia
                try {
                    $this->pubMedService->getArticleByPmid($pmid);
                } catch (Throwable) {
                    // Si no se puede contactar en este instante, se guarda la referencia mínima
                    PubMedArticle::firstOrCreate(
                        ['pmid' => $pmid],
                        [
                            'title' => "Artículo PubMed #{$pmid}",
                            'pubmed_url' => "https://pubmed.ncbi.nlm.nih.gov/{$pmid}/",
                        ]
                    );
                }
            }

            PubMedFavorite::create([
                'user_id' => $user->id,
                'pmid' => $pmid,
                'notes' => $notes,
            ]);
            $status = 'added';
            $message = 'Artículo añadido a sus favoritos institucionales.';
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'status' => $status,
                'message' => $message,
                'pmid' => $pmid,
            ]);
        }

        return back()->with('alerta', [
            'tipo' => $status === 'added' ? 'success' : 'info',
            'mensaje' => $message,
        ]);
    }

    /**
     * Listado de Artículos Científicos Favoritos del Usuario Autenticado.
     */
    public function favoritos(Request $request): View
    {
        $user = Auth::user();

        $favoritos = PubMedFavorite::where('user_id', $user->id)
            ->with('article')
            ->orderBy('created_at', 'desc')
            ->paginate(12);

        return view('pubmed.favoritos', [
            'favoritos' => $favoritos,
        ]);
    }

    /**
     * Exporta la cita bibliográfica en formato RIS o APA.
     */
    public function exportCitation(string $pmid, string $format = 'apa'): \Symfony\Component\HttpFoundation\Response
    {
        $pmid = trim($pmid);
        $article = $this->pubMedService->getArticleByPmid($pmid);

        if (!$article) {
            abort(404, 'Artículo no encontrado');
        }

        if ($format === 'ris') {
            $ris = "TY  - JOUR\n";
            $ris .= "TI  - " . ($article['title'] ?? '') . "\n";
            foreach (($article['authors'] ?? []) as $author) {
                $ris .= "AU  - " . $author . "\n";
            }
            $ris .= "JO  - " . ($article['journal'] ?? '') . "\n";
            $ris .= "PY  - " . ($article['publication_date'] ?? '') . "\n";
            if (!empty($article['volume'])) $ris .= "VL  - " . $article['volume'] . "\n";
            if (!empty($article['issue'])) $ris .= "IS  - " . $article['issue'] . "\n";
            if (!empty($article['pages'])) $ris .= "SP  - " . $article['pages'] . "\n";
            if (!empty($article['doi'])) $ris .= "DO  - " . $article['doi'] . "\n";
            $ris .= "UR  - " . ($article['pubmed_url'] ?? '') . "\n";
            $ris .= "ER  - \n";

            return response($ris, 200, [
                'Content-Type' => 'application/x-research-info-systems',
                'Content-Disposition' => "attachment; filename=\"pubmed_{$pmid}.ris\"",
            ]);
        }

        // Formato APA texto plano
        $authorsStr = $article['authors_string'] ?: 'Anónimo';
        $year = substr($article['publication_date'] ?? date('Y'), 0, 4);
        $title = rtrim($article['title'] ?? '', '.');
        $journal = $article['journal'] ?? '';
        $doi = $article['doi'] ? " https://doi.org/{$article['doi']}" : '';

        $apa = "{$authorsStr} ({$year}). {$title}. {$journal}.{$doi}";

        return response($apa, 200, [
            'Content-Type' => 'text/plain; charset=utf-8',
            'Content-Disposition' => "inline; filename=\"cita_{$pmid}.txt\"",
        ]);
    }
}
