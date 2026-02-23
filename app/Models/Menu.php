<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Menu extends Model
{
    protected $fillable = [
        'title',
        'type',
        'value',
        'parent_id',
        'sort_order',
        'is_active',
        'location',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /** كل الأبناء بدون فلترة (للتأكد/التطوير) */
    public function children()
    {
        return $this->hasMany(Menu::class, 'parent_id')
            ->orderBy('sort_order');
    }

    /** الأبناء المفعّلين فقط (استخدمها في العرض) */
    public function activeChildren()
    {
        return $this->hasMany(Menu::class, 'parent_id')
            ->where('is_active', true)
            ->orderBy('sort_order');
    }

    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    public function resolvedUrl(): string
    {
        $type  = (string) $this->type;
        $value = (string) ($this->value ?? '');

        return match ($type) {
            'route'    => $this->safeRoute($value),

            'url'      => $value !== '' ? $value : '#',

            'category' => $this->safeRoute('services.category', ['category' => $value]),

            'page'     => $value !== '' ? (str_starts_with($value, '/') ? $value : '/' . $value) : '#',

            // ✅ ملف: نحول المسار داخل disk public إلى URL صالح
            'file'     => $value !== '' ? Storage::disk('public')->url($value) : '#',

            // ✅ روابط مباشرة
            'link', 'site' => $value !== '' ? $value : '#',

            default => '#',
        };
    }

    protected function safeRoute(string $name, array $params = []): string
    {
        if ($name === '') return '#';

        try {
            return route($name, $params);
        } catch (\Throwable) {
            return '#';
        }
    }
}
