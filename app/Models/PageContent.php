<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageContent extends Model
{
    protected $fillable = [
        'page_key',
        'page_name',
        'seo_title',
        'seo_description',
        'hero_lines',
        'hero_description',
        'hero_image',
        'hero_image_alt',
        'sections',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'hero_lines' => 'array',
            'sections' => 'array',
        ];
    }

    public function editor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}

