<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('admin.projects.index', [
            'courses' => Course::with('instructor')
                ->withCount('projects')
                ->latest()
                ->paginate(20),
        ]);
    }
}
