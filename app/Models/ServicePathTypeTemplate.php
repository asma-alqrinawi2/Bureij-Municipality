<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ServicePathTypeTemplate extends Model
{
    use SoftDeletes;

    protected $fillable = ['name','status'];

    public function paths()
    {
        return $this->hasMany(ServicePathTemplate::class, 'service_path_type_template_id');
    }
}
