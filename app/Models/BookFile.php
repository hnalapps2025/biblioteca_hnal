<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookFile extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'file_name',
        'original_name',
        'file_path',
        'file_size_bytes',
        'mime_type',
        'version',
        'is_current',
    ];

    protected function casts(): array
    {
        return [
            'file_size_bytes' => 'integer',
            'version' => 'integer',
            'is_current' => 'boolean',
        ];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
