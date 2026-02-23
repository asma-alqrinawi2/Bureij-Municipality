<?php

namespace App\Http\Controllers;

use App\Models\News;

class NewsController extends Controller
{
    public function index()
    {
        $items = News::query()
            ->published()
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->paginate(9);

        return view('news', compact('items'));
    }

    public function show(string $slug)
    {
        $item = News::query()
            ->published()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('news-show', compact('item'));
    }
}
