<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CouncilMember extends Model
{
    protected $fillable = [
  'council_type',
  'name','position','photo_path','sort_order','is_active',
  'phone','email','national_id','address','birth_date',
  'education','experience','memberships',
];

    protected $casts = [
    'birth_date' => 'date:Y-m-d',
    'is_active' => 'boolean',
];


    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }
    public function scopeForCouncil($q, string $type)
{
    return $q->where('council_type', $type);
}
}
