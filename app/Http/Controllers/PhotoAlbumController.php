<?php

namespace App\Http\Controllers;

use App\Models\PhotoAlbum;

class PhotoAlbumController extends Controller
{
    public function index()
    {
        $albums = PhotoAlbum::query()
            ->visible()
            ->orderBy('sort_order')
            ->orderByDesc('album_date')
            ->paginate(9);

        return view('photo-albums', compact('albums'));
    }

    public function show(string $slug)
    {
        $album = PhotoAlbum::query()
            ->visible()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('photo-album-show', compact('album'));
    }
}
