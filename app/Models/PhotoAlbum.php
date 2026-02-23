<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class PhotoAlbum extends Model
{
    protected $fillable = [
        'title', 'slug', 'album_date', 'description',
        'cover_image', 'image_paths',
        'is_active', 'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'album_date' => 'date',
        'image_paths' => 'array', // مهم جداً
    ];

    public function scopeVisible(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function getFirstImageAttribute(): ?string
    {
        $paths = $this->image_paths ?? [];
        return $this->cover_image ?: ($paths[0] ?? null);
    }
}
