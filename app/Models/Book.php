<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'synopsis',
        'publisher_id',
        'language_id',
        'publication_year',
        'isbn',
        'page_count',
        'document_type',
        'cover_path',
        'file_path',
        'file_name',
        'file_size_bytes',
        'mime_type',
        'status',
        'is_featured',
        'views_count',
        'downloads_count',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'publication_year' => 'integer',
            'page_count' => 'integer',
            'file_size_bytes' => 'integer',
            'is_featured' => 'boolean',
            'views_count' => 'integer',
            'downloads_count' => 'integer',
            'published_at' => 'datetime',
        ];
    }

    public function publisher(): BelongsTo
    {
        return $this->belongsTo(Publisher::class);
    }

    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }

    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(Author::class, 'book_author')->withTimestamps();
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'book_category')->withTimestamps();
    }

    public function keywords(): BelongsToMany
    {
        return $this->belongsToMany(Keyword::class, 'book_keyword')->withTimestamps();
    }

    public function files(): HasMany
    {
        return $this->hasMany(BookFile::class);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'ACTIVO';
    }

    public function getAuthorsTextAttribute(): string
    {
        return $this->authors->pluck('full_name')->join(', ');
    }

    public function getCategoriesTextAttribute(): string
    {
        return $this->categories->pluck('name')->join(', ');
    }
}
