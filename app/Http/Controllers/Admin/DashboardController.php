<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $months = collect(range(11, 0))->map(fn ($i) => now()->subMonths($i)->format('Y-m'));

        $enrollmentsByMonth = Enrollment::selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(*) as total")
            ->where('created_at', '>=', now()->subMonths(12)->startOfMonth())
            ->groupBy('ym')->pluck('total', 'ym');

        $revenue = Enrollment::join('courses', 'courses.id', '=', 'enrollments.course_id')
            ->sum('courses.price');

        return view('admin.dashboard', [
            'stats' => [
                'students' => User::where('role', 'student')->count(),
                'courses' => Course::count(),
                'instructors' => Instructor::count(),
                'certificates' => Certificate::count(),
                'revenue' => $revenue,
            ],
            'chartMonths' => $months,
            'chartEnrollments' => $months->map(fn ($m) => (int) ($enrollmentsByMonth[$m] ?? 0)),
            'categoriesChart' => Category::withCount('courses')->get(),
            'latestStudents' => User::where('role', 'student')->latest()->take(6)->get(),
            'latestMessages' => ContactMessage::latest()->take(6)->get(),
        ]);
    }
}
