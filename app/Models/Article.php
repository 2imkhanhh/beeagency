<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    protected $fillable = [
        'category_id',
        'slug',
        'title',
        'excerpt',
        'content',
        'image',
        'read_time',
        'published_label',
        'published_at',
        'is_featured',
        'is_published',
        'sort_order',
        'seo_title',
        'seo_description',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ArticleCategory::class, 'category_id');
    }

    public function scopePublishedOrdered(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->orderByDesc('published_at')
            ->orderBy('sort_order')
            ->orderByDesc('id');
    }

    public function getDisplayDateAttribute(): string
    {
        if ($this->published_label) {
            return $this->published_label;
        }

        if ($this->published_at) {
            return $this->published_at->format('d') . ' Tháng ' . $this->published_at->format('m, Y');
        }

        return $this->created_at?->format('d/m/Y') ?? '';
    }
}

