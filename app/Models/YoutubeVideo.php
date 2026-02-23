<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class YoutubeVideo extends Model
{
    protected $fillable = [
        'youtube_id', 'title', 'url', 'thumbnail_url', 'published_at'
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];
}
