<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'number_label',
        'slug',
        'title',
        'short_description',
        'description',
        'image',
        'show_on_home',
        'show_in_consult_modal',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'show_on_home' => 'boolean',
            'show_in_consult_modal' => 'boolean',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActiveOrdered(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}

