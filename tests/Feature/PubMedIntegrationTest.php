<?php

namespace Tests\Feature;

use App\Models\PubMedArticle;
use App\Models\PubMedFavorite;
use App\Models\User;
use App\Services\PubMedService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PubMedIntegrationTest extends TestCase
{
    protected User $lector;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        PubMedService::$enableThrottling = false;

        $this->lector = User::firstOrCreate(
            ['email' => 'lector.test.pubmed@institucion.gob.pe'],
            [
                'name' => 'Dr. Alejandro',
                'last_name' => 'Pérez',
                'password' => bcrypt('Password123!'),
                'role' => 'LECTOR',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }

    public function test_usuario_no_autenticado_es_redirigido_al_login(): void
    {
        $response = $this->get(route('pubmed.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_lector_autenticado_puede_acceder_al_modulo_pubmed(): void
    {
        $response = $this->actingAs($this->lector)->get(route('pubmed.index'));

        $response->assertStatus(200);
        $response->assertSee('Investigación Científica - PubMed');
        $response->assertSee('API Oficial NCBI E-utilities');
        $response->assertSee('Especialidades Médicas Sugeridas');
    }

    public function test_busqueda_con_filtros_muestra_resultados_y_tarjetas(): void
    {
        Http::fake([
            '*esearch.fcgi*' => Http::response([
                'esearchresult' => [
                    'count' => '1',
                    'retmax' => '1',
                    'retstart' => '0',
                    'idlist' => ['38561234'],
                    'querytranslation' => 'hypertension[Title/Abstract]',
                ],
            ], 200),
            '*efetch.fcgi*' => Http::response(<<<XML
<?xml version="1.0" encoding="UTF-8"?>
<PubmedArticleSet>
    <PubmedArticle>
        <MedlineCitation>
            <PMID>38561234</PMID>
            <Article>
                <Journal>
                    <Title>Journal of Hypertension</Title>
                    <JournalIssue>
                        <Volume>42</Volume>
                        <Issue>3</Issue>
                        <PubDate><Year>2024</Year></PubDate>
                    </JournalIssue>
                </Journal>
                <ArticleTitle>Hypertension management in high-risk patients</ArticleTitle>
                <Abstract>
                    <AbstractText>Comprehensive trial evaluating blood pressure targets.</AbstractText>
                </Abstract>
                <AuthorList>
                    <Author>
                        <LastName>Ramirez</LastName>
                        <ForeName>Jorge</ForeName>
                    </Author>
                </AuthorList>
            </Article>
        </MedlineCitation>
        <PubmedData>
            <ArticleIdList>
                <ArticleId IdType="pubmed">38561234</ArticleId>
                <ArticleId IdType="doi">10.1097/HJH.0000000000003600</ArticleId>
                <ArticleId IdType="pmc">PMC10901234</ArticleId>
            </ArticleIdList>
        </PubmedData>
    </PubmedArticle>
</PubmedArticleSet>
XML, 200),
        ]);

        $response = $this->actingAs($this->lector)->get(route('pubmed.index', [
            'q' => 'hypertension',
            'specialty' => 'cardiologia',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Hypertension management in high-risk patients');
        $response->assertSee('Journal of Hypertension');
        $response->assertSee('Ramirez Jorge');
        $response->assertSee('38561234');
        $response->assertSee('Texto Libre (PMC)');
        $response->assertSee('Ver en PubMed');
        $response->assertSee('Consultar Resumen');
    }

    public function test_busqueda_sin_resultados_muestra_mensaje_amigable(): void
    {
        Http::fake([
            '*esearch.fcgi*' => Http::response([
                'esearchresult' => [
                    'count' => '0',
                    'retmax' => '0',
                    'retstart' => '0',
                    'idlist' => [],
                ],
            ], 200),
        ]);

        $response = $this->actingAs($this->lector)->get(route('pubmed.index', [
            'q' => 'terminoinexistenteprueba999999',
        ]));

        $response->assertStatus(200);
        $response->assertSee('No se encontraron artículos científicos en PubMed');
    }

    public function test_detalle_de_articulo_muestra_informacion_completa(): void
    {
        Http::fake([
            '*efetch.fcgi*' => Http::response(<<<XML
<?xml version="1.0" encoding="UTF-8"?>
<PubmedArticleSet>
    <PubmedArticle>
        <MedlineCitation>
            <PMID>38561234</PMID>
            <Article>
                <Journal>
                    <Title>Critical Care Medicine</Title>
                    <JournalIssue>
                        <Volume>52</Volume>
                        <Issue>4</Issue>
                        <PubDate><Year>2024</Year><Month>Apr</Month></PubDate>
                    </JournalIssue>
                </Journal>
                <ArticleTitle>Sepsis Protocol in Intensive Care Units</ArticleTitle>
                <Abstract>
                    <AbstractText Label="BACKGROUND">Sepsis is a leading cause of mortality.</AbstractText>
                    <AbstractText Label="RESULTS">Early bundle implementation reduced 28-day mortality.</AbstractText>
                </Abstract>
                <AuthorList>
                    <Author>
                        <LastName>Mendoza</LastName>
                        <ForeName>Ana</ForeName>
                        <AffiliationInfo>
                            <Affiliation>Hospital Nacional, Unidad de Cuidados Intensivos</Affiliation>
                        </AffiliationInfo>
                    </Author>
                </AuthorList>
            </Article>
        </MedlineCitation>
        <PubmedData>
            <ArticleIdList>
                <ArticleId IdType="pubmed">38561234</ArticleId>
                <ArticleId IdType="doi">10.1097/CCM.0000000000006100</ArticleId>
                <ArticleId IdType="pmc">PMC10909999</ArticleId>
            </ArticleIdList>
        </PubmedData>
    </PubmedArticle>
</PubmedArticleSet>
XML, 200),
            '*elink.fcgi*' => Http::response([
                'linksets' => [
                    [
                        'dbfrom' => 'pubmed',
                        'ids' => ['38561234'],
                        'linksetdbs' => [
                            [
                                'dbto' => 'pubmed',
                                'linkname' => 'pubmed_pubmed',
                                'links' => ['38569999'],
                            ],
                        ],
                    ],
                ],
            ], 200),
            '*esummary.fcgi*' => Http::response([
                'result' => [
                    'uids' => ['38569999'],
                    '38569999' => [
                        'uid' => '38569999',
                        'title' => 'Related Sepsis Guidelines',
                        'source' => 'Crit Care',
                        'pubdate' => '2024',
                    ],
                ],
            ], 200),
        ]);

        $response = $this->actingAs($this->lector)->get(route('pubmed.show', '38561234'));

        $response->assertStatus(200);
        $response->assertSee('Sepsis Protocol in Intensive Care Units');
        $response->assertSee('Critical Care Medicine');
        $response->assertSee('Mendoza Ana');
        $response->assertSee('Hospital Nacional, Unidad de Cuidados Intensivos');
        $response->assertSee('BACKGROUND');
        $response->assertSee('Sepsis is a leading cause of mortality.');
        $response->assertSee('PMC10909999');
        $response->assertSee('Texto Completo Gratuito (Open Access)');
        $response->assertSee('Related Sepsis Guidelines');
    }

    public function test_articulo_sin_open_access_muestra_aviso_de_licencia_institucional(): void
    {
        Http::fake([
            '*efetch.fcgi*' => Http::response(<<<XML
<?xml version="1.0" encoding="UTF-8"?>
<PubmedArticleSet>
    <PubmedArticle>
        <MedlineCitation>
            <PMID>38565555</PMID>
            <Article>
                <Journal>
                    <Title>Nature Medicine</Title>
                    <JournalIssue>
                        <Volume>30</Volume>
                        <PubDate><Year>2024</Year></PubDate>
                    </JournalIssue>
                </Journal>
                <ArticleTitle>Closed Access Oncology Study</ArticleTitle>
                <Abstract>
                    <AbstractText>Proprietary pharmaceutical trials.</AbstractText>
                </Abstract>
            </Article>
        </MedlineCitation>
        <PubmedData>
            <ArticleIdList>
                <ArticleId IdType="pubmed">38565555</ArticleId>
                <ArticleId IdType="doi">10.1038/s41591-024-00001-x</ArticleId>
            </ArticleIdList>
        </PubmedData>
    </PubmedArticle>
</PubmedArticleSet>
XML, 200),
            '*elink.fcgi*' => Http::response(['linksets' => []], 200),
        ]);

        $response = $this->actingAs($this->lector)->get(route('pubmed.show', '38565555'));

        $response->assertStatus(200);
        $response->assertSee('Acceso Editorial / Institucional');
        $response->assertSee('El acceso al texto completo depende de la suscripción editorial de la revista');
        $response->assertDontSee('Texto Completo Gratuito (Open Access)');
    }

    public function test_lector_puede_marcar_y_desmarcar_favorito_via_ajax(): void
    {
        // 1. Agregar a favoritos
        $responseAdd = $this->actingAs($this->lector)->postJson(route('pubmed.favorite.toggle'), [
            'pmid' => '38561234',
        ]);

        $responseAdd->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status' => 'added',
                'pmid' => '38561234',
            ]);

        $this->assertDatabaseHas('pubmed_favorites', [
            'user_id' => $this->lector->id,
            'pmid' => '38561234',
        ]);

        // 2. Quitar de favoritos
        $responseRemove = $this->actingAs($this->lector)->postJson(route('pubmed.favorite.toggle'), [
            'pmid' => '38561234',
        ]);

        $responseRemove->assertStatus(200)
            ->assertJson([
                'success' => true,
                'status' => 'removed',
                'pmid' => '38561234',
            ]);

        $this->assertDatabaseMissing('pubmed_favorites', [
            'user_id' => $this->lector->id,
            'pmid' => '38561234',
        ]);
    }

    public function test_lector_puede_ver_su_listado_de_favoritos(): void
    {
        PubMedArticle::updateOrCreate(['pmid' => '38569999'], [
            'title' => 'Neurological Manifestations of Long COVID',
            'journal' => 'Brain',
            'publication_date' => '2024',
            'pubmed_url' => 'https://pubmed.ncbi.nlm.nih.gov/38569999/',
        ]);

        PubMedFavorite::updateOrCreate([
            'user_id' => $this->lector->id,
            'pmid' => '38569999',
        ]);

        $response = $this->actingAs($this->lector)->get(route('pubmed.favoritos'));

        $response->assertStatus(200);
        $response->assertSee('Mis Artículos Científicos Favoritos');
        $response->assertSee('Neurological Manifestations of Long COVID');
        $response->assertSee('38569999');
    }

    public function test_exportacion_de_cita_apa_y_ris(): void
    {
        Http::fake([
            '*efetch.fcgi*' => Http::response(<<<XML
<?xml version="1.0" encoding="UTF-8"?>
<PubmedArticleSet>
    <PubmedArticle>
        <MedlineCitation>
            <PMID>38568888</PMID>
            <Article>
                <Journal>
                    <Title>Pediatrics</Title>
                    <JournalIssue>
                        <PubDate><Year>2024</Year></PubDate>
                    </JournalIssue>
                </Journal>
                <ArticleTitle>Pediatric Asthma Guidelines</ArticleTitle>
                <AuthorList>
                    <Author><LastName>Silva</LastName><ForeName>Mario</ForeName></Author>
                    <Author><LastName>Lopez</LastName><ForeName>Clara</ForeName></Author>
                </AuthorList>
            </Article>
        </MedlineCitation>
        <PubmedData>
            <ArticleIdList>
                <ArticleId IdType="pubmed">38568888</ArticleId>
                <ArticleId IdType="doi">10.1542/peds.2024-0001</ArticleId>
            </ArticleIdList>
        </PubmedData>
    </PubmedArticle>
</PubmedArticleSet>
XML, 200),
            '*elink.fcgi*' => Http::response(['linksets' => []], 200),
        ]);

        PubMedArticle::updateOrCreate(['pmid' => '38568888'], [
            'title' => 'Pediatric Asthma Guidelines',
            'authors' => ['Silva Mario', 'Lopez Clara'],
            'journal' => 'Pediatrics',
            'publication_date' => '2024',
            'doi' => '10.1542/peds.2024-0001',
            'pubmed_url' => 'https://pubmed.ncbi.nlm.nih.gov/38568888/',
        ]);

        // Formato APA
        $responseApa = $this->actingAs($this->lector)->get(route('pubmed.cita', ['pmid' => '38568888', 'format' => 'apa']));
        $responseApa->assertStatus(200);
        $responseApa->assertSee('Silva Mario, Lopez Clara (2024). Pediatric Asthma Guidelines. Pediatrics. https://doi.org/10.1542/peds.2024-0001');

        // Formato RIS
        $responseRis = $this->actingAs($this->lector)->get(route('pubmed.cita', ['pmid' => '38568888', 'format' => 'ris']));
        $responseRis->assertStatus(200);
        $responseRis->assertSee('TY  - JOUR');
        $responseRis->assertSee('TI  - Pediatric Asthma Guidelines');
        $responseRis->assertSee('AU  - Silva Mario');
        $responseRis->assertSee('DO  - 10.1542/peds.2024-0001');
    }

    public function test_manejo_de_error_cuando_ncbi_falla(): void
    {
        Http::fake([
            '*esearch.fcgi*' => Http::response('NCBI Service Unavailable', 503),
        ]);

        $response = $this->actingAs($this->lector)->get(route('pubmed.index', ['q' => 'emergencia_test']));

        $response->assertStatus(200);
        $response->assertSee('Aviso de Comunicación con NCBI PubMed');
    }
}
