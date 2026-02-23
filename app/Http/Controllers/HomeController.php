<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\HeroSlide;
use App\Models\ImportantLink;

class HomeController extends Controller
{
    public function home()
    {
        $projects = Project::query()
            ->latest()
            ->take(2)
            ->get();

        $heroSlides = HeroSlide::active()->get();

        $importantLinks = ImportantLink::query()
            ->active()
            ->ordered()
            ->get();

        return view('home', compact('projects', 'heroSlides', 'importantLinks'));
    }
}
