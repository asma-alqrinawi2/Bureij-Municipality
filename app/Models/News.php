<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class News extends Model
{
    protected $table = 'news';

    protected $fillable = [
        'title','slug','excerpt','content','cover_image',
    'image_paths',
    'is_active','published_at','sort_order',
    ];


    protected $casts = [
    'published_at' => 'datetime',
    'image_paths'  => 'array',
];

    public function scopePublished(Builder $query): Builder
    {
        $now = Carbon::now();

        return $query->where('is_active', true)
            ->where(function ($q) use ($now) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', $now);
            });
    }
    public function getReadingTimeAttribute(): int
    {

        $text = strip_tags($this->body ?? $this->content ?? $this->description ?? '');

        preg_match_all('/\p{L}+/u', $text, $matches);
        $words = count($matches[0]);

        return max(1, (int) ceil($words / 180));
    }

}

