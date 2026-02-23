<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ServiceTemplate extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'service_category_id',
        'service_path_template_id',
        'name',
        'slug',
        'image',
        'description',
        'details',
        'additional_data_form',
        'service_fees',
        'work_days',
        'is_shown_in_citizen',
        'is_shown_in_website',
        'status',
    ];

    protected $casts = [
        'service_fees' => 'decimal:2',
        'work_days' => 'integer',
        'is_shown_in_citizen' => 'boolean',
        'is_shown_in_website' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ServiceCategory::class, 'service_category_id');
    }

    // ✅ هذه هي العلاقة الناقصة التي تسبب الخطأ
    public function pathTemplate(): BelongsTo
    {
        return $this->belongsTo(ServicePathTemplate::class, 'service_path_template_id');
    }

    protected static function booted()
    {
        static::creating(function ($record) {
            if (!empty($record->slug)) {
                return;
            }

            $base = Str::slug($record->name ?? '');
            if ($base === '') {
                $base = 'service';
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
    public function pathSteps()
{
    return $this->hasMany(\App\Models\ServiceTemplatePathStep::class, 'service_template_id')
        ->orderBy('step_no');
}
public function getStatusLabelAttribute(): string
{
    return match ($this->status) {
        'enabled'  => 'مفعل',
        'disabled' => 'غير مفعل',
        default    => $this->status ?? '-',
    };
}

}
