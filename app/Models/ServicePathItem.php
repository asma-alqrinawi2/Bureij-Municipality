<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServicePathItem extends Model
{
    protected $table = 'service_path_items';

    protected $fillable = [
        'service_path_template_id',
        'step_no',
        'job_place_id',
        'job_place_name',
        'action',
    ];

    protected $casts = [
        'step_no' => 'integer',
    ];

    public const ACTION_ACCEPT = 'قبول';
    public const ACTION_FORWARD = 'تحويل';

    public static function actionOptions(): array
    {
        return [
            self::ACTION_ACCEPT => self::ACTION_ACCEPT,
            self::ACTION_FORWARD => self::ACTION_FORWARD,
        ];
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('step_no');
    }

    public function getWorkPlaceNameAttribute(): string
    {
        return (string) ($this->jobPlace?->name ?? $this->job_place_name ?? '');
    }

    public function pathTemplate(): BelongsTo
    {
        return $this->belongsTo(ServicePathTemplate::class, 'service_path_template_id');
    }

    public function jobPlace(): BelongsTo
    {
        return $this->belongsTo(JobPlace::class, 'job_place_id');
    }
}
