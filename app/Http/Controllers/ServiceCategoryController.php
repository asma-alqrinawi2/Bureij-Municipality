<?php

namespace App\Http\Controllers;

use App\Models\ServiceCategory;
use Illuminate\Http\Request;

class ServiceCategoryController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();

        $query = ServiceCategory::query();

        if ($q !== '') {
            $query->where('name', 'like', "%{$q}%");
        }

        $categories = $query
            ->withCount('templates')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('services.index', compact('categories', 'q'));
    }

    public function show(ServiceCategory $category, Request $request)
    {
        $q = $request->string('q')->toString();

        $servicesQuery = $category->templates()->orderBy('name');

        if ($category->templates()->getModel()->getConnection()
            ->getSchemaBuilder()->hasColumn('service_templates', 'is_shown_in_website')) {
            $servicesQuery->where('is_shown_in_website', true);
        }

        if ($q !== '') {
            $servicesQuery->where('name', 'like', "%{$q}%");
        }

        $services = $servicesQuery->paginate(12)->withQueryString();

        return view('services.show', compact('category', 'services', 'q'));
    }
}
