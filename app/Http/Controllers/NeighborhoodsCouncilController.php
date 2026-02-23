<?php

namespace App\Http\Controllers;

use App\Models\CouncilMember;
use App\Models\CouncilActivity;

class NeighborhoodsCouncilController extends Controller
{
    public function index()
    {
        $type = 'neighborhoods';

        $members = CouncilMember::query()
            ->where('council_type', $type)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $activities = CouncilActivity::query()
            ->where('council_type', $type)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderByDesc('starts_at')
            ->get();

        return view('neighborhoods-council', [
    'title' => 'مجلس الأحياء',
    'type' => $type,
    'about' => '…',
    'structure' => '…',
    'members' => $members,
    'activities' => $activities,
]);

    }
}
