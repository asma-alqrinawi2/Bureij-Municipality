<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnnouncementController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $category = trim((string) $request->get('category', ''));
        $year = trim((string) $request->get('year', ''));

        $query = Announcement::query()->published()->ordered();

        if ($q !== '') {
            $query->where('title', 'like', "%{$q}%");
        }

        if ($category !== '') {
            $query->where('category', $category);
        }

        if ($year !== '' && Announcement::hasColumn('published_at')) {
            $driver = DB::connection()->getDriverName();
            if ($driver === 'sqlite') {
                $query->whereRaw("strftime('%Y', published_at) = ?", [$year]);
            } else {
                $query->whereYear('published_at', $year);
            }
        }

        $announcements = $query->paginate(12)->withQueryString();

        $categories = Announcement::query()
            ->published()
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->orderBy('category')
            ->pluck('category')
            ->values();

        $years = collect();
        if (Announcement::hasColumn('published_at')) {
            $driver = DB::connection()->getDriverName();
            $years = Announcement::query()
                ->published()
                ->whereNotNull('published_at')
                ->selectRaw($driver === 'sqlite'
                    ? "strftime('%Y', published_at) as y"
                    : "YEAR(published_at) as y"
                )
                ->distinct()
                ->orderByDesc('y')
                ->pluck('y')
                ->values();
        }

        return view('announcements.index', compact('announcements', 'categories', 'years'));
    }

    public function show(string $slug)
    {
        $announcement = Announcement::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('announcements.show', compact('announcement'));
    }
}
