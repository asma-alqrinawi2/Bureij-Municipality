<?php
namespace App\Http\Controllers;

use App\Models\Publication;
use Illuminate\Http\Request;

class PublicationController extends Controller
{
    public function index(Request $request)
    {
        $q = Publication::query()->visible();

        if ($request->filled('s')) {
            $s = $request->input('s');
            $q->where('title', 'like', "%{$s}%");
        }

        $publications = $q->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->paginate(12)
            ->withQueryString();

        return view('published.index', compact('publications'));
    }
}

