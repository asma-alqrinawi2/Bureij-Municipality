<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $fillable = [
        'page_title','hero_image',
        'intro_1','intro_2',
        'vision_title','vision_text',
        'mission_title','mission_text',
        'objectives','important_links',
        'show_services_section','is_active',


        'show_contact_section',
        'contact_title',
        'contact_address',
        'contact_phone',
        'contact_email',
        'work_hours',
        'contact_image',
        'social_links',
    ];

    protected $casts = [
        'objectives' => 'array',
        'important_links' => 'array',
        'social_links' => 'array',

        'show_services_section' => 'boolean',
        'show_contact_section' => 'boolean',
        'is_active' => 'boolean',
    ];
}
