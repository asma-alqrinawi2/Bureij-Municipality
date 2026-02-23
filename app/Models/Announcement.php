<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Announcement extends Model
{
    protected $fillable = [
        'title','slug','category','summary','content',
        'image','attachments',
        'is_published','published_at','expires_at',
        'external_url',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'expires_at' => 'date',
        'attachments' => 'array',
    ];

    protected $appends = ['image_url', 'attachments_urls'];

    protected static array $columnsCache = [];

    public static function hasColumn(string $col): bool
    {
        $table = (new static)->getTable();
        static::$columnsCache[$table] ??= [];

        if (!array_key_exists($col, static::$columnsCache[$table])) {
            static::$columnsCache[$table][$col] = Schema::hasTable($table) && Schema::hasColumn($table, $col);
        }

        return static::$columnsCache[$table][$col];
    }

    protected static function booted()
    {
        static::creating(function ($record) {
            if (!empty($record->slug)) return;

            $base = Str::slug($record->title ?? '');
            if ($base === '') $base = 'announcement';

            if (!Schema::hasTable($record->getTable())) {
                $record->slug = $base;
                return;
            }

            $slug = $base;
            $i = 1;
            while (static::where('slug', $slug)->exists()) {
                $slug = $base.'-'.$i++;
            }
            $record->slug = $slug;
        });

        static::saving(function ($record) {
            // ضمان published_at عند النشر
            if (static::hasColumn('published_at')) {
                $isPublished = (bool) ($record->is_published ?? false);
                if ($isPublished && empty($record->published_at)) {
                    $record->published_at = now();
                }
                if (!$isPublished) {
                    $record->published_at = null;
                }
            }
        });
    }

    public function scopePublished($query)
    {
        $query->where('is_published', true);

        // لا تعرض إعلان منتهي (إذا expires_at موجود)
        if (static::hasColumn('expires_at')) {
            $query->where(function ($q) {
                $q->whereNull('expires_at')->orWhere('expires_at', '>=', now()->toDateString());
            });
        }

        return $query;
    }

    public function scopeOrdered($query)
    {
        if (static::hasColumn('published_at')) {
            $query->orderByDesc('published_at');
        } else {
            $query->orderByDesc('created_at');
        }
        return $query->orderByDesc('id');
    }

    public function getImageUrlAttribute(): string
    {
        if (blank($this->image)) return asset('images/img.jpeg');
        if (Str::startsWith($this->image, ['http://','https://'])) return $this->image;
        return Storage::disk('public')->url($this->image);
    }

    public function getAttachmentsUrlsAttribute(): array
    {
        $items = is_array($this->attachments) ? $this->attachments : [];
        $urls = array_map(function ($p) {
            if (blank($p)) return null;
            if (Str::startsWith($p, ['http://','https://'])) return $p;
            return Storage::disk('public')->url($p);
        }, $items);

        return array_values(array_filter($urls));
    }
}
