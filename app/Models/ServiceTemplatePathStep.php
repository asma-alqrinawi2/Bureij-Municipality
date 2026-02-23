<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceTemplatePathStep extends Model
{
    protected $fillable = [
        'service_template_id',
        'step_no',
        'name',
        'job_place_id',
        'job_place_name',
    ];

    public function serviceTemplate(): BelongsTo
    {
        return $this->belongsTo(ServiceTemplate::class, 'service_template_id');
    }

    public function jobPlace(): BelongsTo
    {
        return $this->belongsTo(JobPlace::class, 'job_place_id');
    }
}
