<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InfoPage extends Model
{
    protected $fillable = [
        'title','slug','subtitle','hero_image',
        'sections','is_published','published_at',
    ];

    protected $casts = [
        'sections' => 'array',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    protected $appends = ['hero_image_url'];

    public function getHeroImageUrlAttribute(): ?string
    {
        if (blank($this->hero_image)) return null;
        if (Str::startsWith($this->hero_image, ['http://','https://'])) return $this->hero_image;
        return Storage::disk('public')->url($this->hero_image);
    }

    public function scopePublished($q)
    {
        return $q->where('is_published', true);
    }
}
