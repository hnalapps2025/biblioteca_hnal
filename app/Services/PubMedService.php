<?php

namespace App\Services;

use App\Exceptions\PubMedApiException;
use App\Models\PubMedArticle;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use SimpleXMLElement;
use Throwable;

class PubMedService
{
    /**
     * Endpoint URLs oficiales de NCBI E-utilities
     */
    protected string $baseUrl;
    protected ?string $apiKey;
    protected string $email;
    protected string $tool;
    protected int $timeout;
    protected int $retryAttempts;
    protected int $retryDelayMs;
    protected int $cacheTtl;
    protected int $rateLimitPerSecond;

    /**
     * Control estático de tiempo entre llamadas para respetar límites de NCBI
     */
    protected static float $lastRequestTime = 0.0;
    public static bool $enableThrottling = true;

    public function __construct()
    {
        $this->baseUrl = rtrim((string) config('pubmed.base_url', 'https://eutils.ncbi.nlm.nih.gov/entrez/eutils/'), '/') . '/';
        $this->apiKey = config('pubmed.api_key');
        $this->email = (string) config('pubmed.email', 'biblioteca@hospital.gob.pe');
        $this->tool = (string) config('pubmed.tool', 'hospital_biblioteca_virtual');
        $this->timeout = (int) config('pubmed.timeout', 15);
        $this->retryAttempts = (int) config('pubmed.retry_attempts', 2);
        $this->retryDelayMs = (int) config('pubmed.retry_delay_ms', 250);
        $this->cacheTtl = (int) config('pubmed.cache_ttl', 3600);
        $this->rateLimitPerSecond = (int) config('pubmed.rate_limit_per_second', $this->apiKey ? 10 : 3);
    }

    /**
     * --------------------------------------------------------------------------
     * SERVICIO A: ESearch (esearch.fcgi)
     * --------------------------------------------------------------------------
     * Busca artículos científicos en PubMed según criterios múltiples.
     */
    public function esearch(
        string $term,
        int $retstart = 0,
        int $retmax = 10,
        string $sort = 'relevance',
        ?string $minDate = null,
        ?string $maxDate = null
    ): array {
        $cleanTerm = $this->sanitizeTerm($term);

        $params = [
            'db' => 'pubmed',
            'term' => $cleanTerm,
            'retstart' => max(0, $retstart),
            'retmax' => min(50, max(1, $retmax)),
            'retmode' => 'json',
            'sort' => $sort === 'pub_date' ? 'pub_date' : 'relevance',
        ];

        if ($minDate || $maxDate) {
            $params['datetype'] = 'pdat';
            if ($minDate) $params['mindate'] = $minDate;
            if ($maxDate) $params['maxdate'] = $maxDate;
        }

        $cacheKey = 'pubmed_esearch_' . md5(json_encode($params));

        return Cache::remember($cacheKey, $this->cacheTtl, function () use ($params) {
            $response = $this->executeRequest('esearch.fcgi', $params);

            $data = $response->json();
            $result = $data['esearchresult'] ?? [];

            return [
                'count' => (int) ($result['count'] ?? 0),
                'retmax' => (int) ($result['retmax'] ?? 0),
                'retstart' => (int) ($result['retstart'] ?? 0),
                'idlist' => $result['idlist'] ?? [],
                'querytranslation' => $result['querytranslation'] ?? null,
            ];
        });
    }

    /**
     * --------------------------------------------------------------------------
     * SERVICIO B: ESummary (esummary.fcgi)
     * --------------------------------------------------------------------------
     * Obtiene resúmenes bibliográficos y metadatos estándar de una lista de PMIDs.
     */
    public function esummary(array $pmids): array
    {
        $pmids = array_values(array_filter(array_map('trim', $pmids)));
        if (empty($pmids)) {
            return [];
        }

        $cacheKey = 'pubmed_esummary_' . md5(implode(',', $pmids));

        return Cache::remember($cacheKey, $this->cacheTtl, function () use ($pmids) {
            $params = [
                'db' => 'pubmed',
                'id' => implode(',', $pmids),
                'retmode' => 'json',
            ];

            $response = $this->executeRequest('esummary.fcgi', $params);
            $data = $response->json();
            $result = $data['result'] ?? [];
            $uids = $result['uids'] ?? [];

            $summaries = [];
            foreach ($uids as $uid) {
                if (isset($result[$uid])) {
                    $item = $result[$uid];
                    $summaries[$uid] = $this->formatSummaryItem($item);
                }
            }

            return $summaries;
        });
    }

    /**
     * --------------------------------------------------------------------------
     * SERVICIO C: EFetch (efetch.fcgi)
     * --------------------------------------------------------------------------
     * Recupera el detalle completo y resumen científico (Abstract) en XML.
     */
    public function efetch(array|string $pmids): array
    {
        $pmidList = is_array($pmids) ? $pmids : [$pmids];
        $pmidList = array_values(array_filter(array_map('trim', $pmidList)));

        if (empty($pmidList)) {
            return [];
        }

        $cacheKey = 'pubmed_efetch_' . md5(implode(',', $pmidList));

        return Cache::remember($cacheKey, $this->cacheTtl, function () use ($pmidList) {
            $params = [
                'db' => 'pubmed',
                'id' => implode(',', $pmidList),
                'retmode' => 'xml',
            ];

            $response = $this->executeRequest('efetch.fcgi', $params);
            $xmlContent = $response->body();

            return $this->parseArticleSetXml($xmlContent);
        });
    }

    /**
     * --------------------------------------------------------------------------
     * SERVICIO D: ELink (elink.fcgi)
     * --------------------------------------------------------------------------
     * Consulta relaciones y artículos vinculados (artículos relacionados, PMC).
     */
    public function elink(string $pmid, string $linkname = 'pubmed_pubmed', int $limit = 5): array
    {
        $pmid = trim($pmid);
        if (!$pmid) {
            return [];
        }

        $cacheKey = "pubmed_elink_{$pmid}_{$linkname}_{$limit}";

        return Cache::remember($cacheKey, $this->cacheTtl, function () use ($pmid, $linkname, $limit) {
            $params = [
                'dbfrom' => 'pubmed',
                'id' => $pmid,
                'linkname' => $linkname,
                'retmode' => 'json',
            ];

            $response = $this->executeRequest('elink.fcgi', $params);
            $data = $response->json();

            $relatedIds = [];
            $linksets = $data['linksets'] ?? [];

            foreach ($linksets as $linkset) {
                $linksetdbs = $linkset['linksetdbs'] ?? [];
                foreach ($linksetdbs as $linkdb) {
                    if (($linkdb['linkname'] ?? '') === $linkname) {
                        $links = $linkdb['links'] ?? [];
                        if (is_array($links)) {
                            foreach ($links as $link) {
                                if (is_string($link) || is_numeric($link)) {
                                    $idStr = (string) $link;
                                } elseif (is_array($link) && isset($link['id'])) {
                                    $idStr = (string) $link['id'];
                                } else {
                                    continue;
                                }

                                if ($idStr !== $pmid && !in_array($idStr, $relatedIds)) {
                                    $relatedIds[] = $idStr;
                                }
                            }
                        }
                    }
                }
            }

            return array_slice($relatedIds, 0, $limit);
        });
    }

    /**
     * --------------------------------------------------------------------------
     * MÉTODO INTEGRAL: Búsqueda avanzada de PubMed con Paginación y Filtros
     * --------------------------------------------------------------------------
     */
    public function search(array $filters): array
    {
        $page = max(1, (int) ($filters['page'] ?? 1));
        $perPage = min(20, max(5, (int) ($filters['per_page'] ?? 10)));
        $retstart = ($page - 1) * $perPage;

        // Construir la consulta PubMed respetando la sintaxis MeSH y lógica booleana
        $queryTerm = $this->buildQueryTerm($filters);

        // Configuración de fechas
        $minDate = null;
        $maxDate = null;
        if (!empty($filters['year'])) {
            $year = trim((string) $filters['year']);
            if (preg_match('/^\d{4}$/', $year)) {
                $minDate = "{$year}/01/01";
                $maxDate = "{$year}/12/31";
            }
        } elseif (!empty($filters['rango_anios'])) {
            $currentYear = (int) date('Y');
            if ($filters['rango_anios'] === '1') {
                $minDate = ($currentYear - 1) . "/01/01";
            } elseif ($filters['rango_anios'] === '5') {
                $minDate = ($currentYear - 5) . "/01/01";
            } elseif ($filters['rango_anios'] === '10') {
                $minDate = ($currentYear - 10) . "/01/01";
            }
        }

        $sort = ($filters['sort'] ?? '') === 'pub_date' ? 'pub_date' : 'relevance';

        // 1. Ejecutar ESearch
        $searchResult = $this->esearch(
            term: $queryTerm,
            retstart: $retstart,
            retmax: $perPage,
            sort: $sort,
            minDate: $minDate,
            maxDate: $maxDate
        );

        $totalCount = $searchResult['count'];
        $pmids = $searchResult['idlist'];

        if (empty($pmids)) {
            return [
                'total' => 0,
                'page' => $page,
                'per_page' => $perPage,
                'total_pages' => 0,
                'articles' => [],
                'query_term' => $queryTerm,
                'query_translation' => $searchResult['querytranslation'],
            ];
        }

        // 2. Recuperar detalles y abstracts mediante EFetch XML en una sola llamada eficiente
        $articles = [];
        try {
            $articlesMap = $this->efetch($pmids);

            // Mantener el orden original devuelto por el ranking de ESearch
            foreach ($pmids as $pmid) {
                if (isset($articlesMap[$pmid])) {
                    $art = $articlesMap[$pmid];
                    $articles[] = $art;
                    // Persistir / actualizar en base de datos local como referencia bibliográfica
                    $this->storeOrUpdateArticleLocal($art);
                }
            }
        } catch (Throwable $e) {
            Log::warning("PubMedService: Falló EFetch masivo, aplicando fallback a ESummary. Error: " . $e->getMessage());
            // Fallback a ESummary si EFetch falla por tamaño de payload o timeout
            $summaries = $this->esummary($pmids);
            foreach ($pmids as $pmid) {
                if (isset($summaries[$pmid])) {
                    $art = $summaries[$pmid];
                    $articles[] = $art;
                    $this->storeOrUpdateArticleLocal($art);
                }
            }
        }

        $totalPages = (int) ceil($totalCount / $perPage);

        return [
            'total' => $totalCount,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => $totalPages,
            'articles' => $articles,
            'query_term' => $queryTerm,
            'query_translation' => $searchResult['querytranslation'],
        ];
    }

    /**
     * --------------------------------------------------------------------------
     * MÉTODO INTEGRAL: Obtener Detalle de un Artículo por PMID
     * --------------------------------------------------------------------------
     */
    public function getArticleByPmid(string $pmid): ?array
    {
        $pmid = trim($pmid);
        if (!$pmid || !ctype_digit($pmid)) {
            return null;
        }

        $cacheKey = "pubmed_article_detail_{$pmid}";

        return Cache::remember($cacheKey, $this->cacheTtl, function () use ($pmid) {
            // Intentar recuperar de EFetch XML para obtener el abstract estructurado completo
            try {
                $fetched = $this->efetch([$pmid]);
                $article = $fetched[$pmid] ?? null;
            } catch (Throwable $e) {
                Log::info("PubMedService: EFetch no disponible en este momento para PMID {$pmid}: " . $e->getMessage());
                $article = null;
            }

            if (!$article) {
                // Fallback a ESummary
                try {
                    $summaries = $this->esummary([$pmid]);
                    $article = $summaries[$pmid] ?? null;
                } catch (Throwable $e) {
                    $article = null;
                }
            }

            if (!$article) {
                // Buscar si existe en la base de datos local
                $local = PubMedArticle::where('pmid', $pmid)->first();
                if ($local) {
                    return $this->formatLocalArticle($local);
                }
                return null;
            }

            // Consultar artículos relacionados con ELink
            try {
                $relatedPmids = $this->elink($pmid, 'pubmed_pubmed', 4);
                if (!empty($relatedPmids)) {
                    $article['related_articles'] = $this->getRelatedSummaries($relatedPmids);
                } else {
                    $article['related_articles'] = [];
                }
            } catch (Throwable $e) {
                $article['related_articles'] = [];
            }

            // Persistir en tabla local para acceso rápido institucional
            $this->storeOrUpdateArticleLocal($article);

            return $article;
        });
    }

    /**
     * Obtiene resúmenes compactos para artículos relacionados.
     */
    public function getRelatedSummaries(array $pmids): array
    {
        if (empty($pmids)) {
            return [];
        }

        try {
            $summaries = $this->esummary($pmids);
            return array_values($summaries);
        } catch (Throwable $e) {
            Log::info("No se pudieron obtener resúmenes de artículos relacionados: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Construye la expresión de búsqueda booleana con filtros médicos.
     */
    public function buildQueryTerm(array $filters): string
    {
        $parts = [];

        // 1. Término libre o título
        $q = trim((string) ($filters['q'] ?? ''));
        if ($q !== '') {
            $sanitized = $this->sanitizeTerm($q);
            if (!empty($filters['search_field']) && $filters['search_field'] === 'title') {
                $parts[] = "({$sanitized}[Title])";
            } else {
                $parts[] = "({$sanitized})";
            }
        }

        // 2. Filtro por autor
        $autor = trim((string) ($filters['autor'] ?? ''));
        if ($autor !== '') {
            $cleanAutor = $this->sanitizeTerm($autor);
            $parts[] = "({$cleanAutor}[Author])";
        }

        // 3. Filtro por especialidad médica hospitalaria
        $specialtyKey = $filters['specialty'] ?? '';
        $specialties = config('pubmed.specialties', []);
        if (!empty($specialtyKey) && isset($specialties[$specialtyKey])) {
            $parts[] = $specialties[$specialtyKey]['mesh'];
        }

        // 4. Filtro por tipo de publicación
        $pubTypeKey = $filters['pub_type'] ?? '';
        $pubTypes = config('pubmed.publication_types', []);
        if (!empty($pubTypeKey) && isset($pubTypes[$pubTypeKey])) {
            $parts[] = $pubTypes[$pubTypeKey]['filter'];
        }

        // 5. Filtro por año de publicación explícito en el término si no se usa mindate
        if (!empty($filters['year']) && preg_match('/^\d{4}$/', trim($filters['year']))) {
            $year = trim($filters['year']);
            $parts[] = "({$year}[Date - Publication])";
        }

        // Si no se proporcionó ningún criterio, buscar revisiones médicas recientes para no fallar
        if (empty($parts)) {
            $parts[] = '("medicine"[Title/Abstract] OR "clinical"[Title/Abstract])';
        }

        return implode(' AND ', $parts);
    }

    /**
     * Sanitiza el término de búsqueda para evitar inyección o caracteres de control.
     */
    protected function sanitizeTerm(string $term): string
    {
        // Limitar longitud para evitar abusos
        $term = substr(trim($term), 0, 300);

        // Remover caracteres de control invisibles
        $term = preg_replace('/[\x00-\x1F\x7F]/u', ' ', $term);

        // Normalizar múltiples espacios
        $term = preg_replace('/\s+/', ' ', $term);

        return trim($term);
    }

    /**
     * Ejecuta una solicitud HTTP a la API de NCBI con Rate Limiting, Timeout y Reintentos.
     *
     * @throws PubMedApiException
     */
    protected function executeRequest(string $endpoint, array $queryParams): \Illuminate\Http\Client\Response
    {
        $url = $this->baseUrl . $endpoint;

        // Añadir parámetros mandatorios de identificación NCBI
        $queryParams['tool'] = $this->tool;
        $queryParams['email'] = $this->email;
        if (!empty($this->apiKey)) {
            $queryParams['api_key'] = $this->apiKey;
        }

        // Aplicar rate-limiting inteligente
        $this->applyRateLimiting();

        try {
            $client = Http::timeout($this->timeout);

            if (!config('pubmed.verify_ssl', false)) {
                $client = $client->withoutVerifying();
            }

            $response = $client->retry($this->retryAttempts, $this->retryDelayMs, function ($exception) {
                    return $exception instanceof ConnectionException ||
                        ($exception instanceof RequestException && $exception->response?->status() >= 500);
                })
                ->withHeaders([
                    'User-Agent' => "{$this->tool}/1.0 ({$this->email})",
                    'Accept' => 'application/json, text/xml, */*',
                ])
                ->get($url, $queryParams);

            if ($response->failed()) {
                Log::error("NCBI API Error: Endpoint [{$endpoint}] retornó status {$response->status()}", [
                    'endpoint' => $endpoint,
                    'status' => $response->status(),
                ]);

                throw new PubMedApiException(
                    message: "Error en el servicio de PubMed (HTTP {$response->status()}). Por favor intente nuevamente.",
                    code: $response->status(),
                    endpoint: $endpoint,
                    httpStatus: $response->status()
                );
            }

            return $response;
        } catch (ConnectionException $e) {
            Log::error("NCBI Connection Timeout/Failure: Endpoint [{$endpoint}]", [
                'endpoint' => $endpoint,
                'message' => $e->getMessage(),
            ]);

            throw new PubMedApiException(
                message: "No fue posible conectar con el servidor oficial de PubMed (NCBI). Verifique la conexión institucional.",
                code: 504,
                endpoint: $endpoint,
                httpStatus: 504,
                previous: $e
            );
        } catch (PubMedApiException $e) {
            throw $e;
        } catch (Throwable $e) {
            Log::error("NCBI Unexpected Error: Endpoint [{$endpoint}] - " . $e->getMessage(), [
                'endpoint' => $endpoint,
            ]);

            throw new PubMedApiException(
                message: "Ocurrió una eventualidad al consultar la base de datos de PubMed: " . $e->getMessage(),
                code: 500,
                endpoint: $endpoint,
                httpStatus: 500,
                previous: $e
            );
        }
    }

    /**
     * Control de frecuencia de peticiones para respetar los lineamientos de NCBI.
     * (Máximo 3 req/s sin clave, 10 req/s con clave)
     */
    protected function applyRateLimiting(): void
    {
        if (!static::$enableThrottling) {
            return;
        }

        $minIntervalSeconds = 1.0 / max(1, $this->rateLimitPerSecond);
        $currentTime = microtime(true);
        $elapsed = $currentTime - static::$lastRequestTime;

        if ($elapsed < $minIntervalSeconds) {
            $sleepMicroseconds = (int) (($minIntervalSeconds - $elapsed) * 1000000);
            if ($sleepMicroseconds > 0) {
                usleep($sleepMicroseconds);
            }
        }

        static::$lastRequestTime = microtime(true);
    }

    /**
     * Parsea el XML devuelto por EFetch (PubmedArticleSet).
     */
    public function parseArticleSetXml(string $xmlContent): array
    {
        $articles = [];

        if (empty(trim($xmlContent))) {
            return $articles;
        }

        // Suprimir warnings en caso de entidades HTML no estándar en abstracts
        libxml_use_internal_errors(true);
        $xml = simplexml_load_string($xmlContent);
        libxml_clear_errors();

        if ($xml === false) {
            Log::warning("PubMedService: No se pudo interpretar el XML de EFetch.");
            return $articles;
        }

        foreach ($xml->PubmedArticle as $articleNode) {
            $parsed = $this->parseSingleArticleNode($articleNode);
            if ($parsed && !empty($parsed['pmid'])) {
                $articles[$parsed['pmid']] = $parsed;
            }
        }

        return $articles;
    }

    /**
     * Parsea un nodo individual de PubmedArticle dentro del XML.
     */
    protected function parseSingleArticleNode(SimpleXMLElement $node): ?array
    {
        $medline = $node->MedlineCitation;
        if (!$medline) {
            return null;
        }

        $pmid = trim((string) $medline->PMID);
        if (!$pmid) {
            return null;
        }

        $article = $medline->Article;

        // 1. Título
        $title = '';
        if ($article && $article->ArticleTitle) {
            $title = trim(strip_tags($article->ArticleTitle->asXML()));
        }

        // 2. Revista
        $journalName = '';
        $journalIso = '';
        $volume = '';
        $issue = '';
        $pages = '';
        if ($article && $article->Journal) {
            $journalName = (string) $article->Journal->Title;
            $journalIso = (string) $article->Journal->ISOAbbreviation;
            if ($article->Journal->JournalIssue) {
                $volume = (string) $article->Journal->JournalIssue->Volume;
                $issue = (string) $article->Journal->JournalIssue->Issue;
            }
        }
        if ($article && $article->Pagination && $article->Pagination->MedlinePgn) {
            $pages = (string) $article->Pagination->MedlinePgn;
        }

        // 3. Fecha de Publicación
        $pubDate = $this->extractPubDate($article?->Journal?->JournalIssue?->PubDate);

        // 4. Autores y Afiliaciones
        $authors = [];
        $affiliations = [];
        if ($article && $article->AuthorList && $article->AuthorList->Author) {
            foreach ($article->AuthorList->Author as $authorNode) {
                $lastName = (string) $authorNode->LastName;
                $foreName = (string) $authorNode->ForeName;
                $initials = (string) $authorNode->Initials;
                $name = trim("{$lastName} {$foreName}");
                if (!$name && $lastName) {
                    $name = trim("{$lastName} {$initials}");
                }
                if ($name) {
                    $authors[] = $name;
                }

                if ($authorNode->AffiliationInfo) {
                    foreach ($authorNode->AffiliationInfo as $aff) {
                        $affText = trim((string) $aff->Affiliation);
                        if ($affText && !in_array($affText, $affiliations)) {
                            $affiliations[] = $affText;
                        }
                    }
                }
            }
        }

        // 5. Abstract completo y estructurado
        $abstractSections = [];
        $abstractFull = '';
        if ($article && $article->Abstract && $article->Abstract->AbstractText) {
            $combinedTexts = [];
            foreach ($article->Abstract->AbstractText as $absNode) {
                $label = (string) $absNode['Label'];
                $text = trim(strip_tags($absNode->asXML()));
                if ($label) {
                    $abstractSections[] = [
                        'label' => $label,
                        'text' => $text,
                    ];
                    $combinedTexts[] = "{$label}: {$text}";
                } else {
                    $abstractSections[] = [
                        'label' => null,
                        'text' => $text,
                    ];
                    $combinedTexts[] = $text;
                }
            }
            $abstractFull = implode("\n\n", $combinedTexts);
        }

        // 6. DOI, PMC y enlaces en PubmedData
        $doi = null;
        $pmcId = null;
        if ($node->PubmedData && $node->PubmedData->ArticleIdList) {
            foreach ($node->PubmedData->ArticleIdList->ArticleId as $artId) {
                $idType = (string) $artId['IdType'];
                $val = trim((string) $artId);
                if ($idType === 'doi') {
                    $doi = $val;
                } elseif ($idType === 'pmc') {
                    $pmcId = $val;
                }
            }
        }

        // Si no se encontró DOI en PubmedData, buscar en ELocationID
        if (!$doi && $article && $article->ELocationID) {
            foreach ($article->ELocationID as $eloc) {
                if ((string) $eloc['EIdType'] === 'doi') {
                    $doi = trim((string) $eloc);
                }
            }
        }

        // 7. Tipos de Publicación
        $pubTypes = [];
        if ($article && $article->PublicationTypeList && $article->PublicationTypeList->PublicationType) {
            foreach ($article->PublicationTypeList->PublicationType as $pt) {
                $pubTypes[] = trim((string) $pt);
            }
        }

        // 8. Términos MeSH
        $meshTerms = [];
        if ($medline->MeshHeadingList && $medline->MeshHeadingList->MeshHeading) {
            foreach ($medline->MeshHeadingList->MeshHeading as $mesh) {
                if ($mesh->DescriptorName) {
                    $meshTerms[] = trim((string) $mesh->DescriptorName);
                }
            }
        }

        // Enlace oficial de PubMed
        $pubmedUrl = "https://pubmed.ncbi.nlm.nih.gov/{$pmid}/";

        // Acceso abierto y texto completo
        $isOpenAccess = !empty($pmcId);
        $fullTextUrl = null;
        if ($pmcId) {
            $fullTextUrl = "https://www.ncbi.nlm.nih.gov/pmc/articles/{$pmcId}/";
        } elseif ($doi) {
            $fullTextUrl = "https://doi.org/{$doi}";
        }

        return [
            'pmid' => $pmid,
            'title' => $title ?: 'Sin título registrado en PubMed',
            'authors' => $authors,
            'authors_string' => implode(', ', $authors),
            'journal' => $journalName ?: ($journalIso ?: 'Revista Médica'),
            'journal_iso' => $journalIso,
            'volume' => $volume,
            'issue' => $issue,
            'pages' => $pages,
            'publication_date' => $pubDate,
            'abstract' => $abstractFull,
            'abstract_sections' => $abstractSections,
            'doi' => $doi,
            'doi_url' => $doi ? "https://doi.org/{$doi}" : null,
            'pubmed_url' => $pubmedUrl,
            'is_open_access' => $isOpenAccess,
            'pmc_id' => $pmcId,
            'full_text_url' => $fullTextUrl,
            'affiliations' => $affiliations,
            'publication_types' => $pubTypes,
            'mesh_terms' => $meshTerms,
        ];
    }

    /**
     * Extrae y formatea la fecha del nodo PubDate de un Journal.
     */
    protected function extractPubDate(?SimpleXMLElement $pubDateNode): string
    {
        if (!$pubDateNode) {
            return date('Y');
        }

        if ($pubDateNode->MedlineDate) {
            return (string) $pubDateNode->MedlineDate;
        }

        $year = (string) $pubDateNode->Year;
        $month = (string) $pubDateNode->Month;
        $day = (string) $pubDateNode->Day;

        $parts = array_filter([$year, $month, $day]);

        return !empty($parts) ? implode(' ', $parts) : date('Y');
    }

    /**
     * Formatea un item individual devuelto por ESummary JSON.
     */
    protected function formatSummaryItem(array $item): array
    {
        $uid = (string) ($item['uid'] ?? '');
        $title = trim(strip_tags((string) ($item['title'] ?? '')));

        // Autores
        $authors = [];
        if (!empty($item['authors']) && is_array($item['authors'])) {
            foreach ($item['authors'] as $a) {
                if (is_array($a) && !empty($a['name'])) {
                    $authors[] = $a['name'];
                } elseif (is_string($a)) {
                    $authors[] = $a;
                }
            }
        }

        // Extraer DOI y PMC de articleids
        $doi = null;
        $pmcId = null;
        if (!empty($item['articleids']) && is_array($item['articleids'])) {
            foreach ($item['articleids'] as $aid) {
                if (is_array($aid)) {
                    $type = $aid['idtype'] ?? '';
                    $val = $aid['value'] ?? '';
                    if ($type === 'doi') {
                        $doi = $val;
                    } elseif ($type === 'pmc' || $type === 'pmcid') {
                        $cleanPmc = preg_replace('/^pmc-id:\s*/i', '', trim($val, '; '));
                        if (!empty($cleanPmc)) {
                            $pmcId = $cleanPmc;
                        }
                    }
                }
            }
        }

        $isOpenAccess = !empty($pmcId);
        $fullTextUrl = null;
        if ($pmcId) {
            $fullTextUrl = "https://www.ncbi.nlm.nih.gov/pmc/articles/{$pmcId}/";
        } elseif ($doi) {
            $fullTextUrl = "https://doi.org/{$doi}";
        }

        return [
            'pmid' => $uid,
            'title' => $title ?: 'Sin título registrado',
            'authors' => $authors,
            'authors_string' => implode(', ', $authors),
            'journal' => (string) ($item['source'] ?? $item['fulljournalname'] ?? 'Revista Médica'),
            'journal_iso' => (string) ($item['source'] ?? ''),
            'volume' => (string) ($item['volume'] ?? ''),
            'issue' => (string) ($item['issue'] ?? ''),
            'pages' => (string) ($item['pages'] ?? ''),
            'publication_date' => (string) ($item['pubdate'] ?? ''),
            'abstract' => '',
            'abstract_sections' => [],
            'doi' => $doi,
            'doi_url' => $doi ? "https://doi.org/{$doi}" : null,
            'pubmed_url' => "https://pubmed.ncbi.nlm.nih.gov/{$uid}/",
            'is_open_access' => $isOpenAccess,
            'pmc_id' => $pmcId,
            'full_text_url' => $fullTextUrl,
            'affiliations' => [],
            'publication_types' => (array) ($item['pubtype'] ?? []),
            'mesh_terms' => [],
        ];
    }

    /**
     * Persiste o actualiza una referencia bibliográfica en la base de datos local.
     */
    protected function storeOrUpdateArticleLocal(array $art): void
    {
        if (empty($art['pmid'])) {
            return;
        }

        try {
            PubMedArticle::updateOrCreate(
                ['pmid' => (string) $art['pmid']],
                [
                    'title' => (string) ($art['title'] ?? ''),
                    'authors' => $art['authors'] ?? [],
                    'journal' => substr((string) ($art['journal'] ?? ''), 0, 255),
                    'publication_date' => substr((string) ($art['publication_date'] ?? ''), 0, 100),
                    'abstract' => $art['abstract'] ?? null,
                    'doi' => $art['doi'] ? substr((string) $art['doi'], 0, 255) : null,
                    'pubmed_url' => (string) ($art['pubmed_url'] ?? "https://pubmed.ncbi.nlm.nih.gov/{$art['pmid']}/"),
                    'is_open_access' => (bool) ($art['is_open_access'] ?? false),
                    'pmc_id' => $art['pmc_id'] ? substr((string) $art['pmc_id'], 0, 50) : null,
                    'full_text_url' => $art['full_text_url'] ? substr((string) $art['full_text_url'], 0, 500) : null,
                    'metadata' => [
                        'journal_iso' => $art['journal_iso'] ?? null,
                        'volume' => $art['volume'] ?? null,
                        'issue' => $art['issue'] ?? null,
                        'pages' => $art['pages'] ?? null,
                        'affiliations' => $art['affiliations'] ?? [],
                        'publication_types' => $art['publication_types'] ?? [],
                        'mesh_terms' => $art['mesh_terms'] ?? [],
                        'abstract_sections' => $art['abstract_sections'] ?? [],
                    ],
                ]
            );
        } catch (Throwable $e) {
            // Si ocurre un error de base de datos no detenemos la consulta del usuario
            Log::info("No se pudo cachear artículo localmente: " . $e->getMessage());
        }
    }

    /**
     * Formatea un registro de la base de datos local para la vista.
     */
    protected function formatLocalArticle(PubMedArticle $article): array
    {
        $metadata = is_array($article->metadata) ? $article->metadata : [];

        return [
            'pmid' => $article->pmid,
            'title' => $article->title,
            'authors' => is_array($article->authors) ? $article->authors : [],
            'authors_string' => $article->authors_string,
            'journal' => $article->journal ?? 'Revista Médica',
            'journal_iso' => $metadata['journal_iso'] ?? '',
            'volume' => $metadata['volume'] ?? '',
            'issue' => $metadata['issue'] ?? '',
            'pages' => $metadata['pages'] ?? '',
            'publication_date' => $article->publication_date ?? '',
            'abstract' => $article->abstract ?? '',
            'abstract_sections' => $metadata['abstract_sections'] ?? [],
            'doi' => $article->doi,
            'doi_url' => $article->doi_url,
            'pubmed_url' => $article->pubmed_url,
            'is_open_access' => (bool) $article->is_open_access,
            'pmc_id' => $article->pmc_id,
            'full_text_url' => $article->full_text_url,
            'affiliations' => $metadata['affiliations'] ?? [],
            'publication_types' => $metadata['publication_types'] ?? [],
            'mesh_terms' => $metadata['mesh_terms'] ?? [],
            'related_articles' => [],
        ];
    }
}
