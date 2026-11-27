<?php

namespace App\Console\Commands;

use App\Services\PubMedService;
use Illuminate\Console\Command;
use Throwable;

class PubMedTestCommand extends Command
{
    /**
     * The name and signature of the console command.
     */
    protected $signature = 'pubmed:test {query=diabetes mellitus : Término médico a buscar}';

    /**
     * The console command description.
     */
    protected $description = 'Verifica la conectividad y respuesta en vivo de la API oficial de NCBI PubMed';

    /**
     * Execute the console command.
     */
    public function handle(PubMedService $service): int
    {
        $query = $this->argument('query');

        $this->info("=== VERIFICACIÓN EN VIVO DE INTEGRACIÓN NCBI E-UTILITIES ===");
        $this->line("Buscando en PubMed: <fg=cyan>{$query}</>");

        try {
            $start = microtime(true);
            $results = $service->search([
                'q' => $query,
                'per_page' => 2,
            ]);
            $duration = round((microtime(true) - $start) * 1000, 2);

            $this->info("✔ Consulta completada exitosamente en {$duration} ms");
            $this->line("Total de publicaciones encontradas en PubMed: <fg=green>{$results['total']}</>");

            if (!empty($results['query_translation'])) {
                $this->line("Traducción MeSH: <fg=yellow>{$results['query_translation']}</>");
            }

            $this->newLine();
            $this->info("Artículos recuperados y parseados:");

            foreach ($results['articles'] as $index => $article) {
                $num = $index + 1;
                $this->line("<fg=yellow>[{$num}]</> <fg=white;options=bold>{$article['title']}</>");
                $this->line("    PMID: <fg=cyan>{$article['pmid']}</> | Revista: <fg=cyan>{$article['journal']}</> ({$article['publication_date']})");
                $this->line("    Autores: {$article['authors_string']}");
                if ($article['doi']) {
                    $this->line("    DOI: {$article['doi']}");
                }
                if ($article['is_open_access']) {
                    $this->line("    Texto Libre (PMC): <fg=green>{$article['pmc_id']}</> ({$article['full_text_url']})");
                }
                if (!empty($article['abstract'])) {
                    $preview = substr($article['abstract'], 0, 150) . '...';
                    $this->line("    Resumen: <fg=gray>{$preview}</>");
                }
                $this->newLine();
            }

            // Test detalle individual con EFetch y ELink
            if (!empty($results['articles'])) {
                $firstPmid = $results['articles'][0]['pmid'];
                $this->info("Probando recuperación de detalle y artículos relacionados para PMID: {$firstPmid}...");
                $detail = $service->getArticleByPmid($firstPmid);

                if ($detail) {
                    $this->info("✔ Detalle recuperado correctamente. Secciones de abstract: " . count($detail['abstract_sections']));
                    $this->info("✔ Artículos relacionados detectados vía ELink: " . count($detail['related_articles']));
                }
            }

            return Command::SUCCESS;
        } catch (Throwable $e) {
            $this->error("✘ Error en la prueba de integración con NCBI: " . $e->getMessage());
            return Command::FAILURE;
        }
    }
}
