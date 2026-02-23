<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ServiceCategory extends Model
{
   protected $fillable = [
    'name',
    'slug',
    'status',
    'show_in_website',
    'icon',
    'description',
    'sort_order',
];
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function templates(): HasMany
    {
        return $this->hasMany(ServiceTemplate::class, 'service_category_id');
    }

    protected static function booted(): void
    {
        static::creating(function ($record) {
            if (!empty($record->slug)) {
                return;
            }

            $base = Str::slug($record->name ?? '');
            if ($base === '') {
                $base = 'category';
            }

            if (!Schema::hasTable($record->getTable())) {
                $record->slug = $base;
                return;
            }

            $slug = $base;
            $i = 1;

            while (static::where('slug', $slug)->exists()) {
                $slug = $base . '-' . $i;
                $i++;
            }

            $record->slug = $slug;
        });
    }
}
