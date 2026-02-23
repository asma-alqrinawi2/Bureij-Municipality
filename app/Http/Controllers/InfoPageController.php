<?php

namespace App\Http\Controllers;

use App\Models\InfoPage;

class InfoPageController extends Controller
{
    public function show(string $slug)
    {
        $page = InfoPage::query()->published()->where('slug', $slug)->firstOrFail();
        return view('pages.show', compact('page'));
    }

    public function camp()
    {
        $page = InfoPage::query()->published()->where('slug', 'camp')->firstOrFail();
        return view('pages.show', compact('page'));
    }
}
