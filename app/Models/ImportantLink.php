<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

class ImportantLink extends Model
{
    protected $fillable = [
        'title','desc','type','url','file_path','sort_order','is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function scopeOrdered(Builder $q): Builder
    {
        return $q->orderBy('sort_order')->orderByDesc('id');
    }

    public function getHrefAttribute(): string
    {
        if ($this->type === 'file' && $this->file_path) {
            return Storage::url($this->file_path);
        }

        return $this->url ?: '#';
    }
}
