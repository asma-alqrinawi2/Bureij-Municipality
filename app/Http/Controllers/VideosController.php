<?php

namespace App\Http\Controllers;

use App\Models\Video;

class VideosController extends Controller
{
    public function index()
    {
        $items = Video::query()
            ->visible()
            ->orderBy('sort_order')
            ->orderByDesc('published_at')
            ->paginate(12);

        return view('videos.index', compact('items'));
    }

    public function show(Video $video)
    {

        return view('videos.show', compact('video'));
    }
}
