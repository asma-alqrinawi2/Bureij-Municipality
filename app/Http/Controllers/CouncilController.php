<?php

namespace App\Http\Controllers;

use App\Models\CouncilMember;

class CouncilController extends Controller
{
    public function index()
    {
        $type = 'municipal';

        $members = CouncilMember::query()
            ->where('council_type', $type)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return view('council', compact('members'));
    }
}
