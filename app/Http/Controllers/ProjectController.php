<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $q      = trim((string) $request->get('q', ''));
        $type   = trim((string) $request->get('type', ''));
        $status = trim((string) $request->get('status', ''));
        $year   = trim((string) $request->get('year', ''));
        $area   = trim((string) $request->get('area', ''));

        $query = Project::query()->published()->ordered();

        if ($q !== '') {
            $query->where('title', 'like', "%{$q}%");
        }

        if ($type !== '' && Project::hasColumn('project_type')) {
            $query->where('project_type', $type);
        }

        if ($status !== '' && Project::hasColumn('status')) {
            $query->where('status', $status);
        }

        if ($year !== '') {
            $hasStart = Project::hasColumn('start_date');
            $hasYear  = Project::hasColumn('year');

            if ($hasStart || $hasYear) {
                $query->where(function ($qq) use ($year, $hasStart, $hasYear) {
                    if ($hasStart) {
                        $qq->whereYear('start_date', $year);
                    }
                    if ($hasYear) {
                        $qq->orWhere('year', $year);
                    }
                });
            }
        }

        if ($area !== '') {
            $hasNeighborhood = Project::hasColumn('neighborhood');
            $hasRegion       = Project::hasColumn('region');

            if ($hasNeighborhood || $hasRegion) {
                $query->where(function ($qq) use ($area, $hasNeighborhood, $hasRegion) {
                    if ($hasNeighborhood) {
                        $qq->where('neighborhood', $area);
                    }
                    if ($hasRegion) {
                        $qq->orWhere('region', $area);
                    }
                });
            }
        }

        $projects = $query->paginate(12)->withQueryString();

        $types = collect();
        if (Project::hasColumn('project_type')) {
            $types = Project::query()
                ->published()
                ->whereNotNull('project_type')
                ->where('project_type', '!=', '')
                ->distinct()
                ->orderBy('project_type')
                ->pluck('project_type')
                ->values();
        }

        $statuses = collect();
        if (Project::hasColumn('status')) {
            $statuses = Project::query()
                ->published()
                ->whereNotNull('status')
                ->where('status', '!=', '')
                ->distinct()
                ->orderBy('status')
                ->pluck('status')
                ->values();
        }

        $areas = collect();
        if (Project::hasColumn('neighborhood')) {
            $areas = Project::query()
                ->published()
                ->whereNotNull('neighborhood')
                ->where('neighborhood', '!=', '')
                ->distinct()
                ->orderBy('neighborhood')
                ->pluck('neighborhood')
                ->values();
        }

        $years = collect();

if (Project::hasColumn('start_date')) {
    $driver = \DB::connection()->getDriverName();

    if ($driver === 'sqlite') {
        $years = Project::query()
            ->published()
            ->whereNotNull('start_date')
            ->selectRaw("strftime('%Y', start_date) as y")
            ->distinct()
            ->orderByDesc('y')
            ->pluck('y')
            ->values();
    } else {

        $years = Project::query()
            ->published()
            ->whereNotNull('start_date')
            ->selectRaw('YEAR(start_date) as y')
            ->distinct()
            ->orderByDesc('y')
            ->pluck('y')
            ->values();
    }
} elseif (Project::hasColumn('year')) {
    $years = Project::query()
        ->published()
        ->whereNotNull('year')
        ->distinct()
        ->orderByDesc('year')
        ->pluck('year')
        ->values();
}


        return view('projects.index', compact('projects', 'types', 'statuses', 'areas', 'years'));
    }

    public function show(string $slug)
    {
        $project = Project::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('projects.show', compact('project'));
    }
}
