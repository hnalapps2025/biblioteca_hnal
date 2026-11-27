<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Guide extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'category_id',
        'cover_path',
        'file_path',
        'file_name',
        'file_size_bytes',
        'mime_type',
        'display_order',
        'status',
        'views_count',
        'downloads_count',
    ];

    protected function casts(): array
    {
        return [
            'display_order' => 'integer',
            'file_size_bytes' => 'integer',
            'views_count' => 'integer',
            'downloads_count' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}
