<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttachmentType extends Model
{
    protected $fillable = ['name','title','status'];

    public function serviceAttachmentTypes()
    {
        return $this->hasMany(ServiceAttachmentType::class, 'attachment_type_id');
    }

    public function attachments()
    {
        return $this->hasMany(ServiceAttachment::class, 'attachment_type_id');
    }
}
