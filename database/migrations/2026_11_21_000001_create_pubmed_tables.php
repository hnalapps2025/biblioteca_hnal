<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for PubMed Scientific Research module.
     */
    public function up(): void
    {
        // 1. Tabla de artículos científicos de PubMed (Referencias y metadatos)
        Schema::create('pubmed_articles', function (Blueprint $table) {
            $table->id();
            $table->string('pmid', 50)->unique('pubmed_articles_pmid_unique');
            $table->text('title');
            $table->text('authors')->nullable();
            $table->string('journal', 255)->nullable()->index('pubmed_articles_journal_idx');
            $table->string('publication_date', 100)->nullable();
            $table->mediumText('abstract')->nullable();
            $table->string('doi', 255)->nullable()->index('pubmed_articles_doi_idx');
            $table->string('pubmed_url', 500);
            $table->boolean('is_open_access')->default(false)->index('pubmed_articles_oa_idx');
            $table->string('pmc_id', 50)->nullable()->index('pubmed_articles_pmc_idx');
            $table->string('full_text_url', 500)->nullable();
            $table->mediumText('metadata')->nullable();
            $table->timestamps();
        });

        // 2. Tabla de favoritos de PubMed por usuario institucional
        Schema::create('pubmed_favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('pmid', 50)->index('pubmed_fav_pmid_idx');
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'pmid'], 'pubmed_fav_user_pmid_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pubmed_favorites');
        Schema::dropIfExists('pubmed_articles');
    }
};
