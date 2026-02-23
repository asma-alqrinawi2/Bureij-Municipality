<?php

namespace App\Http\Controllers;

use App\Models\CouncilMember;
use App\Models\CouncilActivity;

class YouthCouncilController extends Controller
{
    public function index()
    {
        $type = 'youth';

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

        return view('youth-council', [
            'title' => 'المجلس الشبابي',
            'about' => '…',
            'structure' => '…',
            'members' => $members,
            'activities' => $activities,
        ]);
        return view('youth-council', [
    'title' => 'المجلس الشبابي',
    'type' => $type,
    'about' => '…',
    'structure' => '…',
    'members' => $members,
    'activities' => $activities,
]);
    }
}
