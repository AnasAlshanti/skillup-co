<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Instructor;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        $courses = Course::with(['category', 'instructor'])
            ->withCount('enrollments')
            ->when($request->q, function ($query, $term) {
                $query->where(fn ($w) => $w->where('title_ar', 'like', "%$term%")->orWhere('title_en', 'like', "%$term%"));
            })
            ->latest()->paginate(12)->withQueryString();

        return view('admin.courses.index', compact('courses'));
    }

    public function create()
    {
        return view('admin.courses.form', [
            'course' => null,
            'categories' => Category::all(),
            'instructors' => Instructor::all(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateCourse($request);
        $data['slug'] = $this->uniqueSlug($data['title_en']);
        $data['image'] = $this->uploadImage($request);

        Course::create($data);

        return redirect()->route('admin.courses.index')->with('success', __('ui.saved_successfully'));
    }

    public function edit(Course $course)
    {
        return view('admin.courses.form', [
            'course' => $course,
            'categories' => Category::all(),
            'instructors' => Instructor::all(),
        ]);
    }

    public function update(Request $request, Course $course)
    {
        $data = $this->validateCourse($request);

        if ($image = $this->uploadImage($request)) {
            $data['image'] = $image;
        }

        $course->update($data);

        return redirect()->route('admin.courses.index')->with('success', __('ui.saved_successfully'));
    }

    public function destroy(Course $course)
    {
        $course->delete();

        return back()->with('success', __('ui.deleted_successfully'));
    }

    protected function validateCourse(Request $request): array
    {
        $data = $request->validate([
            'title_ar' => ['required', 'string', 'max:200'],
            'title_en' => ['required', 'string', 'max:200'],
            'description_ar' => ['nullable', 'string'],
            'description_en' => ['nullable', 'string'],
            'requirements_ar' => ['nullable', 'string'],
            'requirements_en' => ['nullable', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'category_id' => ['required', 'exists:categories,id'],
            'instructor_id' => ['nullable', 'exists:instructors,id'],
            'level' => ['required', 'in:beginner,intermediate,advanced,all'],
            'duration_hours' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_published'] = $request->boolean('is_published');
        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }

    protected function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'course';
        $slug = $base;
        $i = 1;
        while (Course::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }

    protected function uploadImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        $request->validate(['image' => ['image', 'max:4096']]);

        $file = $request->file('image');
        $name = uniqid('course_') . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/courses'), $name);

        return 'uploads/courses/' . $name;
    }
}
