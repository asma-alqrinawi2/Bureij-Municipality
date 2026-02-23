<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class CouncilActivity extends Model
{
    protected $fillable = [
    'council_type', 'title', 'description', 'starts_at', 'location',
    'image_path', 'image_paths', 'is_active', 'sort_order',
];

protected $casts = [
    'starts_at' => 'datetime',
    'is_active' => 'boolean',
    'image_paths' => 'array',
];


    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeForCouncil(Builder $query, string $type): Builder
    {
        return $query->where('council_type', $type);
    }
}
