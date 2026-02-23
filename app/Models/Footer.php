<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Footer extends Model
{
  protected $fillable = [
    'about_title','about_text',
    'links_1_title','links_2_title',

    'links_1','links_2','social_links',

    'contact_title','address','phone','email',
    'facebook','youtube','instagram',
    'copyright',
];

protected $casts = [
    'links_1' => 'array',
    'links_2' => 'array',
    'social_links' => 'array',
];
    public static function singleton(): self
    {
        return static::query()->firstOrCreate(['id' => 1]);
    }
    public static function resolveFooterLink(array $item): string
{
    $type = $item['type'] ?? 'url';

    return match ($type) {
        'route' => route($item['route_name'] ?? 'home'),
        'url'   => $item['url'] ?? '#',
        'path'  => url($item['path'] ?? '/'),
        'file'  => !empty($item['file_path']) ? asset('storage/' . ltrim($item['file_path'], '/')) : '#',
        default => '#',
    };
}

public static function normalizeLinks(?array $items): array
{
    $items = $items ?? [];

    // فلترة وت排序
    $items = array_filter($items, fn ($x) => ($x['is_active'] ?? true) === true);

    usort($items, function ($a, $b) {
        return (int)($a['sort_order'] ?? 0) <=> (int)($b['sort_order'] ?? 0);
    });

    return array_values($items);
}
}
