<?php

namespace App\Http\Controllers;

use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $items = Event::query()
            ->where('is_active', true)
            ->orderByDesc('starts_at')
            ->orderByDesc('id')
            ->paginate(9);

        return view('events', compact('items'));
    }

    public function show(string $slug)
    {
        $item = Event::query()
            ->where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        return view('event-show', compact('item'));
    }
}
