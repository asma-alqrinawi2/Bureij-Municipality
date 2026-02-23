<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceAttachmentType extends Model
{
    protected $fillable = [
        'service_template_id','attachment_type_id',
        'name','request_pervious','is_required','status',
    ];

    protected $casts = [
        'request_pervious' => 'boolean',
        'is_required' => 'boolean',
    ];

    public function service()
    {
        return $this->belongsTo(ServiceTemplate::class, 'service_template_id');
    }

    public function type()
    {
        return $this->belongsTo(AttachmentType::class, 'attachment_type_id');
    }
}
