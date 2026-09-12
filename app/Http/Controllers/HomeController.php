<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Faq;
use App\Models\Instructor;
use App\Models\Testimonial;
use App\Models\User;

class HomeController extends Controller
{
    public function index()
    {
        return view('home', [
            'featuredCourses' => Course::published()->where('is_featured', true)
                ->with(['category', 'instructor'])
                ->withCount('enrollments')
                ->latest()->take(6)->get(),
            'categories' => Category::withCount('courses')->get(),
            'instructors' => Instructor::where('is_featured', true)->take(4)->get(),
            'testimonials' => Testimonial::where('is_active', true)->orderBy('sort_order')->take(6)->get(),
            'faqs' => Faq::where('is_active', true)->orderBy('sort_order')->get(),
            'stats' => [
                'students' => User::where('role', 'student')->count(),
                'courses' => Course::published()->count(),
                'instructors' => Instructor::count(),
                'certificates' => Certificate::where('status', 'valid')->count(),
            ],
        ]);
    }
}
