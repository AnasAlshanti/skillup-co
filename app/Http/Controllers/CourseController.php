<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Review;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::published()
            ->with(['category', 'instructor'])
            ->withCount('enrollments')
            ->when($request->q, function ($query, $term) {
                $query->where(function ($w) use ($term) {
                    $w->where('title_ar', 'like', "%$term%")
                        ->orWhere('title_en', 'like', "%$term%")
                        ->orWhere('description_ar', 'like', "%$term%")
                        ->orWhere('description_en', 'like', "%$term%");
                });
            })
            ->when($request->category, fn ($q, $slug) => $q->whereHas('category', fn ($c) => $c->where('slug', $slug)))
            ->when($request->level, fn ($q, $level) => $q->where('level', $level))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('courses.index', [
            'courses' => $courses,
            'categories' => Category::withCount('courses')->get(),
        ]);
    }

    public function show(string $slug)
    {
        $course = Course::published()
            ->where('slug', $slug)
            ->with(['category', 'instructor', 'lessons', 'reviews' => fn ($q) => $q->where('is_approved', true)->with('user')->latest()])
            ->withCount('enrollments')
            ->firstOrFail();

        $isEnrolled = auth()->check() && Enrollment::where('user_id', auth()->id())
            ->where('course_id', $course->id)->exists();

        $related = Course::published()
            ->where('category_id', $course->category_id)
            ->where('id', '!=', $course->id)
            ->with(['category', 'instructor'])
            ->withCount('enrollments')
            ->take(3)->get();

        return view('courses.show', compact('course', 'isEnrolled', 'related'));
    }

    public function enroll(Request $request, Course $course)
    {
        abort_unless($course->is_published, 404);

        Enrollment::firstOrCreate([
            'user_id' => $request->user()->id,
            'course_id' => $course->id,
        ]);

        return back()->with('success', __('ui.enroll_success'));
    }

    public function review(Request $request, Course $course)
    {
        $data = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        Review::updateOrCreate(
            ['user_id' => $request->user()->id, 'course_id' => $course->id],
            ['rating' => $data['rating'], 'comment' => $data['comment'] ?? null, 'is_approved' => false]
        );

        return back()->with('success', __('ui.review_pending'));
    }
}
