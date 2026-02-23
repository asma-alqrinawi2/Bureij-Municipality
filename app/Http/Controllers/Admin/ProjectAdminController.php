<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectAdminController extends Controller
{
    public function index()
    {
        $projects = Project::latest()->paginate(10);
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'excerpt' => ['nullable','string'],
            'description' => ['nullable','string'],
            'status' => ['nullable','string','max:50'],
            'year' => ['nullable','integer'],
            'neighborhood' => ['nullable','string','max:255'],
            'region' => ['nullable','string','max:255'],
            'is_published' => ['nullable','boolean'],
            'image' => ['nullable','image','max:4096'],
        ]);

        // checkbox
        $data['is_published'] = $request->boolean('is_published');

        // slug (إذا موديلك يولّد slug تلقائياً، هذا اختياري)
        if (empty($data['slug'] ?? null)) {
            $data['slug'] = Str::slug($data['title']) ?: 'project';
        }

        // رفع الصورة إلى public/images/projects (مناسب لطريقتك الحالية)
        if ($request->hasFile('image')) {
            $filename = time().'_'.$request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images/projects'), $filename);
            $data['image'] = 'projects/'.$filename; // نخزن فقط "projects/xxx.jpg"
        }

        Project::create($data);

        return redirect()->route('admin.projects.index')->with('success', 'تم إضافة المشروع بنجاح');
    }
}
