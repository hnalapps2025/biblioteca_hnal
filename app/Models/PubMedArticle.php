<?php

namespace App\Models;

use App\Models\Concerns\HasSqlServerDateFormat;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PubMedArticle extends Model
{
    use HasFactory, HasSqlServerDateFormat;

    protected $table = 'pubmed_articles';

    protected $fillable = [
        'pmid',
        'title',
        'authors',
        'journal',
        'publication_date',
        'abstract',
        'doi',
        'pubmed_url',
        'is_open_access',
        'pmc_id',
        'full_text_url',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'authors' => 'array',
            'metadata' => 'array',
            'is_open_access' => 'boolean',
        ];
    }

    public function favorites(): HasMany
    {
        return $this->hasMany(PubMedFavorite::class, 'pmid', 'pmid');
    }

    /**
     * Devuelve una cadena legible de autores principales.
     */
    public function getAuthorsStringAttribute(): string
    {
        if (is_array($this->authors)) {
            return implode(', ', $this->authors);
        }

        return (string) $this->authors;
    }

    /**
     * Obtiene el enlace de resolución del DOI.
     */
    public function getDoiUrlAttribute(): ?string
    {
        return $this->doi ? "https://doi.org/{$this->doi}" : null;
    }

    /**
     * Obtiene el enlace a PubMed Central si cuenta con PMC ID.
     */
    public function getPmcUrlAttribute(): ?string
    {
        return $this->pmc_id ? "https://www.ncbi.nlm.nih.gov/pmc/articles/{$this->pmc_id}/" : null;
    }
}
