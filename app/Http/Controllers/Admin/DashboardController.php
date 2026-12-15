<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'totalStudents' => User::whereHas('role', fn ($q) => $q->where('name', 'siswa'))->count(),
            'totalInstructors' => User::whereHas('role', fn ($q) => $q->where('name', 'instruktur'))->count(),
            'totalCourses' => Course::count(),
            'totalEnrollments' => Enrollment::count(),
        ]);
    }
}
