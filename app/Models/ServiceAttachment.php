<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceAttachment extends Model
{
    protected $table = 'services_attachments';

    protected $fillable = [
        'service_template_id','attachment_type_id','request_id',
        'name','type','file','required','status',
    ];

    protected $casts = [
        'required' => 'boolean',
        'request_id' => 'integer',
    ];

    public function service()
    {
        return $this->belongsTo(ServiceTemplate::class, 'service_template_id');
    }

    public function attachmentType()
    {
        return $this->belongsTo(AttachmentType::class, 'attachment_type_id');
    }
}
