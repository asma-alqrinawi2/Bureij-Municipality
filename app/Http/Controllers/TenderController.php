<?php

namespace App\Http\Controllers;

use App\Models\Tender;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TenderController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->get('q', ''));
        $category = trim((string) $request->get('category', ''));
        $status = trim((string) $request->get('status', ''));
        $year = trim((string) $request->get('year', ''));

        $query = Tender::query()->published()->ordered();

        if ($q !== '') $query->where('title', 'like', "%{$q}%");
        if ($category !== '') $query->where('category', $category);
        if ($status !== '') $query->where('status', $status);

        // فلتر سنة النشر (SQLite)
        if ($year !== '' && Tender::hasColumn('published_at')) {
            $driver = DB::connection()->getDriverName();
            if ($driver === 'sqlite') {
                $query->whereRaw("strftime('%Y', published_at) = ?", [$year]);
            } else {
                $query->whereYear('published_at', $year);
            }
        }

        $tenders = $query->paginate(12)->withQueryString();

        $categories = Tender::query()->published()
            ->whereNotNull('category')->where('category', '!=', '')
            ->distinct()->orderBy('category')->pluck('category')->values();

        $statuses = Tender::query()->published()
            ->whereNotNull('status')->where('status', '!=', '')
            ->distinct()->orderBy('status')->pluck('status')->values();

        $years = collect();
        if (Tender::hasColumn('published_at')) {
            $driver = DB::connection()->getDriverName();
            $years = Tender::query()->published()
                ->whereNotNull('published_at')
                ->selectRaw($driver === 'sqlite'
                    ? "strftime('%Y', published_at) as y"
                    : "YEAR(published_at) as y"
                )
                ->distinct()->orderByDesc('y')->pluck('y')->values();
        }

        return view('tenders.index', compact('tenders', 'categories', 'statuses', 'years'));
    }

    public function show(string $slug)
    {
        $tender = Tender::query()->published()->where('slug', $slug)->firstOrFail();
        return view('tenders.show', compact('tender'));
    }
}
