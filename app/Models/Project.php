<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title', 'slug', 'category', 'industry', 'description', 'tech_stack',
        'desktop_image', 'mobile_image', 'live_url', 'is_sample', 'sort_order', 'is_published',
    ];

    protected function casts(): array
    {
        return [
            'tech_stack' => 'array',
            'is_sample' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }
}
