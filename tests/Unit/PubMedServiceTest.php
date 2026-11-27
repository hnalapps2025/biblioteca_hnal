<?php

namespace Tests\Unit;

use App\Exceptions\PubMedApiException;
use App\Services\PubMedService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PubMedServiceTest extends TestCase
{
    protected PubMedService $service;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        PubMedService::$enableThrottling = false; // Acelerar ejecución de tests
        $this->service = new PubMedService();
    }

    public function test_esearch_retrieves_pmids_and_count(): void
    {
        Http::fake([
            '*esearch.fcgi*' => Http::response([
                'header' => ['type' => 'esearch', 'version' => '0.3'],
                'esearchresult' => [
                    'count' => '42',
                    'retmax' => '2',
                    'retstart' => '0',
                    'idlist' => ['38561234', '38561235'],
                    'querytranslation' => 'cardiology[MeSH Terms]',
                ],
            ], 200),
        ]);

        $result = $this->service->esearch('cardiology', 0, 2);

        $this->assertEquals(42, $result['count']);
        $this->assertCount(2, $result['idlist']);
        $this->assertEquals('38561234', $result['idlist'][0]);
        $this->assertEquals('38561235', $result['idlist'][1]);
    }

    public function test_esummary_parses_json_metadata_correctly(): void
    {
        Http::fake([
            '*esummary.fcgi*' => Http::response([
                'result' => [
                    'uids' => ['38561234'],
                    '38561234' => [
                        'uid' => '38561234',
                        'pubdate' => '2024 Mar 15',
                        'source' => 'New England Journal of Medicine',
                        'title' => 'Advances in Cardiovascular Therapies',
                        'authors' => [
                            ['name' => 'Smith John', 'authtype' => 'Author'],
                            ['name' => 'Doe Jane', 'authtype' => 'Author'],
                        ],
                        'volume' => '390',
                        'issue' => '11',
                        'pages' => '1001-1010',
                        'articleids' => [
                            ['idtype' => 'pubmed', 'value' => '38561234'],
                            ['idtype' => 'doi', 'value' => '10.1056/NEJMoa240001'],
                            ['idtype' => 'pmc', 'value' => 'PMC10900000'],
                        ],
                        'pubtype' => ['Journal Article', 'Clinical Trial'],
                    ],
                ],
            ], 200),
        ]);

        $summaries = $this->service->esummary(['38561234']);

        $this->assertArrayHasKey('38561234', $summaries);
        $art = $summaries['38561234'];
        $this->assertEquals('38561234', $art['pmid']);
        $this->assertEquals('Advances in Cardiovascular Therapies', $art['title']);
        $this->assertEquals('Smith John, Doe Jane', $art['authors_string']);
        $this->assertEquals('New England Journal of Medicine', $art['journal']);
        $this->assertEquals('10.1056/NEJMoa240001', $art['doi']);
        $this->assertEquals('PMC10900000', $art['pmc_id']);
        $this->assertTrue($art['is_open_access']);
    }

    public function test_efetch_parses_xml_structured_abstract_and_affiliations(): void
    {
        $mockXml = <<<XML
<?xml version="1.0" encoding="UTF-8"?>
<PubmedArticleSet>
    <PubmedArticle>
        <MedlineCitation>
            <PMID>38561234</PMID>
            <Article>
                <Journal>
                    <Title>The Lancet</Title>
                    <JournalIssue>
                        <Volume>403</Volume>
                        <Issue>10432</Issue>
                        <PubDate>
                            <Year>2024</Year>
                            <Month>Apr</Month>
                            <Day>20</Day>
                        </PubDate>
                    </JournalIssue>
                </Journal>
                <ArticleTitle>Clinical efficacy of novel antidiabetic medication.</ArticleTitle>
                <Pagination>
                    <MedlinePgn>150-160</MedlinePgn>
                </Pagination>
                <Abstract>
                    <AbstractText Label="BACKGROUND">Diabetes mellitus is a global epidemic.</AbstractText>
                    <AbstractText Label="METHODS">We conducted a randomized double-blind clinical trial.</AbstractText>
                    <AbstractText Label="RESULTS">HbA1c was reduced significantly.</AbstractText>
                    <AbstractText Label="CONCLUSIONS">The drug demonstrated superior glycemic control.</AbstractText>
                </Abstract>
                <AuthorList>
                    <Author>
                        <LastName>Gomez</LastName>
                        <ForeName>Carlos</ForeName>
                        <AffiliationInfo>
                            <Affiliation>Hospital Nacional, Departamento de Endocrinologia</Affiliation>
                        </AffiliationInfo>
                    </Author>
                </AuthorList>
                <PublicationTypeList>
                    <PublicationType>Randomized Controlled Trial</PublicationType>
                </PublicationTypeList>
            </Article>
            <MeshHeadingList>
                <MeshHeading>
                    <DescriptorName>Diabetes Mellitus, Type 2</DescriptorName>
                </MeshHeading>
            </MeshHeadingList>
        </MedlineCitation>
        <PubmedData>
            <ArticleIdList>
                <ArticleId IdType="pubmed">38561234</ArticleId>
                <ArticleId IdType="doi">10.1016/S0140-6736(24)00001-X</ArticleId>
                <ArticleId IdType="pmc">PMC11000001</ArticleId>
            </ArticleIdList>
        </PubmedData>
    </PubmedArticle>
</PubmedArticleSet>
XML;

        Http::fake([
            '*efetch.fcgi*' => Http::response($mockXml, 200),
        ]);

        $articles = $this->service->efetch(['38561234']);

        $this->assertArrayHasKey('38561234', $articles);
        $art = $articles['38561234'];
        $this->assertEquals('Clinical efficacy of novel antidiabetic medication.', $art['title']);
        $this->assertEquals('The Lancet', $art['journal']);
        $this->assertEquals('Gomez Carlos', $art['authors_string']);
        $this->assertCount(4, $art['abstract_sections']);
        $this->assertStringContainsString('BACKGROUND: Diabetes mellitus', $art['abstract']);
        $this->assertStringContainsString('CONCLUSIONS: The drug demonstrated', $art['abstract']);
        $this->assertEquals('10.1016/S0140-6736(24)00001-X', $art['doi']);
        $this->assertEquals('PMC11000001', $art['pmc_id']);
        $this->assertTrue($art['is_open_access']);
        $this->assertContains('Diabetes Mellitus, Type 2', $art['mesh_terms']);
    }

    public function test_elink_finds_related_pmids(): void
    {
        Http::fake([
            '*elink.fcgi*' => Http::response([
                'linksets' => [
                    [
                        'dbfrom' => 'pubmed',
                        'ids' => ['38561234'],
                        'linksetdbs' => [
                            [
                                'dbto' => 'pubmed',
                                'linkname' => 'pubmed_pubmed',
                                'links' => ['38569991', '38569992', '38569993'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $related = $this->service->elink('38561234', 'pubmed_pubmed', 3);

        $this->assertCount(3, $related);
        $this->assertEquals('38569991', $related[0]);
    }

    public function test_build_query_term_with_medical_filters(): void
    {
        $term = $this->service->buildQueryTerm([
            'q' => 'myocardial infarction',
            'specialty' => 'cardiologia',
            'year' => '2024',
            'pub_type' => 'clinical_trial',
        ]);

        $this->assertStringContainsString('(myocardial infarction)', $term);
        $this->assertStringContainsString('"Cardiology"[MeSH Terms]', $term);
        $this->assertStringContainsString('"clinical trial"[Publication Type]', $term);
        $this->assertStringContainsString('(2024[Date - Publication])', $term);
    }

    public function test_connection_error_throws_pubmed_api_exception(): void
    {
        Http::fake([
            '*esearch.fcgi*' => Http::response('Server Error', 500),
        ]);

        $this->expectException(PubMedApiException::class);
        $this->service->esearch('test_failure');
    }

    public function test_caching_prevents_duplicate_http_requests(): void
    {
        Http::fake([
            '*esearch.fcgi*' => Http::response([
                'esearchresult' => [
                    'count' => '10',
                    'retmax' => '1',
                    'retstart' => '0',
                    'idlist' => ['11111111'],
                ],
            ], 200),
        ]);

        // Primera llamada realiza HTTP
        $res1 = $this->service->esearch('cache_test');
        $this->assertEquals(10, $res1['count']);

        // Segunda llamada con mismos parámetros debe salir de caché
        $res2 = $this->service->esearch('cache_test');
        $this->assertEquals(10, $res2['count']);

        Http::assertSentCount(1);
    }
}
