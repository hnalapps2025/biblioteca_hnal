<?php

namespace App\Models;

use App\Models\Concerns\HasSqlServerDateFormat;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PubMedFavorite extends Model
{
    use HasFactory, HasSqlServerDateFormat;

    protected $table = 'pubmed_favorites';

    protected $fillable = [
        'user_id',
        'pmid',
        'notes',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function article(): BelongsTo
    {
        return $this->belongsTo(PubMedArticle::class, 'pmid', 'pmid');
    }
}
