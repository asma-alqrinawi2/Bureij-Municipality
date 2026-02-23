<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use App\Models\ServiceTemplate;

class ServiceTemplateController extends Controller
{
  public function index()
{
    $categories = ServiceCategory::query()
        ->where('status', 'enabled')
        ->where('show_in_website', true)
        ->withCount([
            'templates as templates_count' => function ($q) {
                $q->where('status', 'enabled')
                  ->where('is_shown_in_website', true);
            },
        ])
        ->orderBy('name')
        ->get();

    return view('services.index', compact('categories'));
}


    public function category(ServiceCategory $category)
    {
        $services = ServiceTemplate::query()
            ->where('service_category_id', $category->id)
            ->where('is_shown_in_website', true)
            ->where('status', 'enabled')
            ->orderBy('name')
            ->get();

        return view('services.show', compact('category', 'services'));
    }

    public function show(ServiceCategory $category, string $serviceSlug)
    {
        $service = ServiceTemplate::query()
            ->with(['pathTemplate.items.jobPlace', 'category'])
            ->where('service_category_id', $category->id)
            ->where('slug', $serviceSlug)
            ->where('is_shown_in_website', true)
            ->where('status', 'enabled')
            ->firstOrFail();

        return view('services.template', compact('category', 'service'));
    }
}
