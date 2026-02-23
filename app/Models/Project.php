<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $fillable = [
        'title','slug','project_type','status','description','goals',
        'image','gallery',
        'is_published','published_at',
        'neighborhood','region',
        'funding_source','budget','start_date','end_date','budget_currency',
        'year','budget_text',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'start_date' => 'date',
        'end_date' => 'date',
        'gallery' => 'array',
    ];

    protected $appends = ['image_url', 'gallery_urls', 'goals_list', 'card_date', 'budget_display'];

    protected static array $columnsCache = [];

    public static function hasColumn(string $col): bool
    {
        $table = (new static)->getTable();

        if (!isset(static::$columnsCache[$table])) {
            static::$columnsCache[$table] = [];
        }

        if (!array_key_exists($col, static::$columnsCache[$table])) {
            static::$columnsCache[$table][$col] = Schema::hasTable($table) && Schema::hasColumn($table, $col);
        }

        return static::$columnsCache[$table][$col];
    }

    protected static function booted()
    {
        static::creating(function ($project) {
            if (!empty($project->slug)) return;

            $base = Str::slug($project->title ?? '');
            if (empty($base)) $base = 'project';

            if (!Schema::hasTable($project->getTable())) {
                $project->slug = $base;
                return;
            }

            $slug = $base;
            $i = 1;

            while (static::where('slug', $slug)->exists()) {
                $slug = $base . '-' . $i;
                $i++;
            }

            $project->slug = $slug;
        });

        static::saving(function ($project) {
            if (static::hasColumn('published_at')) {
                $isPublished = (bool) ($project->is_published ?? false);

                if ($isPublished && empty($project->published_at)) {
                    $project->published_at = now();
                }

                if (!$isPublished) {
                    $project->published_at = null;
                }
            }


            if (property_exists($project, 'budget_text') || static::hasColumn('budget_text')) {
                $project->budget_text = blank($project->budget_text) ? null : trim((string) $project->budget_text);
            }
        });
    }

    public function getImageUrlAttribute(): string
    {
        $firstGallery = is_array($this->gallery) && count($this->gallery) ? $this->gallery[0] : null;
        $path = $this->image ?: $firstGallery;

        if (blank($path)) {
            return asset('images/img.jpeg');
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return Storage::disk('public')->url($path);
    }

    public function getGalleryUrlsAttribute(): array
    {
        $items = is_array($this->gallery) ? $this->gallery : [];

        $urls = array_map(function ($p) {
            if (blank($p)) return null;
            if (Str::startsWith($p, ['http://', 'https://'])) return $p;
            return Storage::disk('public')->url($p);
        }, $items);


        return array_values(array_filter($urls));
    }

    public function getGoalsListAttribute(): array
    {
        $text = trim((string) ($this->goals ?? ''));
        if ($text === '') return [];

        $lines = preg_split("/\r\n|\n|\r/", $text);
        $lines = array_map(fn ($l) => trim($l), $lines);

        return array_values(array_filter($lines, fn ($l) => $l !== ''));
    }

    public function getCardDateAttribute(): ?string
    {
        if (static::hasColumn('start_date') && $this->start_date) return $this->start_date->format('m-Y');
        if (static::hasColumn('published_at') && $this->published_at) return $this->published_at->format('m-Y');
        if (!empty($this->year)) return (string) $this->year;
        return null;
    }

    public function scopePublished($query)
    {
        if (static::hasColumn('is_published')) {
            return $query->where('is_published', true);
        }

        if (static::hasColumn('status')) {
            return $query->whereIn('status', ['published', 'active', 'منشور']);
        }

        return $query;
    }

    public function scopeOrdered($query)
    {
        if (static::hasColumn('published_at')) {
            $query->orderByDesc('published_at');
        } elseif (static::hasColumn('created_at')) {
            $query->orderByDesc('created_at');
        }

        return $query->orderByDesc('id');
    }

    public function getBudgetDisplayAttribute(): ?string
    {

        if (!blank($this->budget_text)) {
            return trim((string) $this->budget_text);
        }


        if ($this->budget === null || $this->budget === '') {
            return null;
        }

        $amount = number_format((float) $this->budget, 2);

        $symbols = [
            'ILS' => '₪',
            'USD' => '$',
            'JOD' => 'د.أ',
            'EUR' => '€',
        ];

        $sym = $this->budget_currency && isset($symbols[$this->budget_currency])
            ? $symbols[$this->budget_currency]
            : '';

        return trim(($sym ? $sym . ' ' : '') . $amount);
    }
}
