<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServicePathTemplate extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'service_path_type_template_id',
        'name',
        'version',
        'user_level',
        'accept_conditions',
        'accept_conditions_title',
        'accept_conditions_checkbox',
        'header_image',
        'status',
    ];

    protected $casts = [

    ];

    public function type(): BelongsTo
    {
        return $this->belongsTo(ServicePathTypeTemplate::class, 'service_path_type_template_id');
    }

    public function services(): HasMany
    {
        return $this->hasMany(ServiceTemplate::class, 'service_path_template_id');
    }


    public function items()
{
    return $this->hasMany(ServicePathItem::class, 'service_path_template_id')
        ->orderBy('step_no');
}
}
