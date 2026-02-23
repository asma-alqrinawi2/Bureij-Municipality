<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CouncilPage extends Model
{
    protected $fillable = ['council_type','title','about','structure','hero_image','is_active'];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
