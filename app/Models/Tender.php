<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Tender extends Model
{
    protected $fillable = [
        'title','slug',
        'tender_number','category','status',
        'summary','content',
        'submission_location','submission_deadline','opening_at','opening_location',
        'document_fee_text','bid_bond_text',
        'announcement_file','tender_document_file','attachments',
        'external_url',
        'is_published','published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'submission_deadline' => 'datetime',
        'opening_at' => 'datetime',
        'attachments' => 'array',
    ];

    protected $appends = [
        'announcement_file_url',
        'tender_document_file_url',
        'attachments_urls',
        'status_badge',
    ];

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
        static::creating(function ($tender) {
            if (!empty($tender->slug)) return;

            $base = Str::slug($tender->title ?? '');
            if ($base === '') $base = 'tender';

            if (!Schema::hasTable($tender->getTable())) {
                $tender->slug = $base;
                return;
            }

            $slug = $base;
            $i = 1;
            while (static::where('slug', $slug)->exists()) {
                $slug = $base . '-' . $i++;
            }
            $tender->slug = $slug;
        });

        static::saving(function ($tender) {
            if (static::hasColumn('published_at')) {
                $isPublished = (bool) ($tender->is_published ?? false);

                if ($isPublished && empty($tender->published_at)) {
                    $tender->published_at = now();
                }
                if (!$isPublished) {
                    $tender->published_at = null;
                }
            }
        });
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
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

    private function fileUrl(?string $path): ?string
    {
        if (blank($path)) return null;
        if (Str::startsWith($path, ['http://','https://'])) return $path;
        return Storage::disk('public')->url($path);
    }

    public function getAnnouncementFileUrlAttribute(): ?string
    {
        return $this->fileUrl($this->announcement_file);
    }

    public function getTenderDocumentFileUrlAttribute(): ?string
    {
        return $this->fileUrl($this->tender_document_file);
    }

    public function getAttachmentsUrlsAttribute(): array
    {
        $items = is_array($this->attachments) ? $this->attachments : [];
        $urls = array_map(fn ($p) => $this->fileUrl($p), $items);
        return array_values(array_filter($urls));
    }

    public function getStatusBadgeAttribute(): string
    {
        return (string) ($this->status ?: '—');
    }
}
