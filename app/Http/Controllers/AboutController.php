<?php

namespace App\Http\Controllers;

use App\Models\About;

class AboutController extends Controller
{
    public function __invoke()
    {
        $about = About::query()->firstOrCreate(['id' => 1], [
            'page_title' => 'عن البلدية',
            'vision_title' => 'الرؤية',
            'mission_title' => 'الرسالة',
            'show_services_section' => true,
            'is_active' => true,
        ]);

        return view('about', compact('about'));
    }
}
