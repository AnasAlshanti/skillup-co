<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InstructorController extends Controller
{
    protected function instructorProfile(Request $request)
    {
        return $request->user()->instructorProfile()->firstOrCreate(
            [],
            [
                'name_ar' => $request->user()->name,
                'name_en' => $request->user()->name,
                'email' => $request->user()->email,
            ]
        );
    }

    protected function ownedCourse(Request $request, Course $course): Course
    {
        abort_unless($course->instructor_id === $this->instructorProfile($request)->id, 403);

        return $course;
    }

    public function dashboard(Request $request)
    {
        $profile = $this->instructorProfile($request);
        $courses = $profile->courses()->withCount('enrollments', 'lessons')->latest()->get();

        return view('instructor.dashboard', [
            'courses' => $courses,
            'studentsCount' => $courses->sum('enrollments_count'),
        ]);
    }

    public function createCourse()
    {
        return view('instructor.course-form', ['course' => null, 'categories' => Category::all()]);
    }

    public function storeCourse(Request $request)
    {
        $data = $this->validateCourse($request);
        $data['instructor_id'] = $this->instructorProfile($request)->id;
        $data['slug'] = $this->uniqueSlug($data['title_en']);
        $data['image'] = $this->uploadImage($request);

        Course::create($data);

        return redirect()->route('instructor.dashboard')->with('success', __('ui.saved_successfully'));
    }

    public function editCourse(Request $request, Course $course)
    {
        $this->ownedCourse($request, $course);

        return view('instructor.course-form', ['course' => $course, 'categories' => Category::all()]);
    }

    public function updateCourse(Request $request, Course $course)
    {
        $this->ownedCourse($request, $course);

        $data = $this->validateCourse($request);

        if ($image = $this->uploadImage($request)) {
            $data['image'] = $image;
        }

        $course->update($data);

        return redirect()->route('instructor.dashboard')->with('success', __('ui.saved_successfully'));
    }

    public function destroyCourse(Request $request, Course $course)
    {
        $this->ownedCourse($request, $course);
        $course->delete();

        return back()->with('success', __('ui.deleted_successfully'));
    }

    // Lessons -----------------------------------------------------------

    public function lessons(Request $request, Course $course)
    {
        $this->ownedCourse($request, $course);

        return view('instructor.lessons', ['course' => $course->load('lessons', 'quizzes.questions')]);
    }

    public function storeLesson(Request $request, Course $course)
    {
        $this->ownedCourse($request, $course);

        $data = $request->validate([
            'title_ar' => ['required', 'string', 'max:200'],
            'title_en' => ['required', 'string', 'max:200'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'content_ar' => ['nullable', 'string'],
            'content_en' => ['nullable', 'string'],
            'duration_minutes' => ['nullable', 'integer', 'min:0'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_free_preview' => ['nullable', 'boolean'],
        ]);

        $data['is_free_preview'] = $request->boolean('is_free_preview');
        $course->lessons()->create($data);

        return back()->with('success', __('ui.saved_successfully'));
    }

    public function updateLesson(Request $request, Lesson $lesson)
    {
        $this->ownedCourse($request, $lesson->course);

        $data = $request->validate([
            'title_ar' => ['required', 'string', 'max:200'],
            'title_en' => ['required', 'string', 'max:200'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'content_ar' => ['nullable', 'string'],
            'content_en' => ['nullable', 'string'],
            'duration_minutes' => ['nullable', 'integer', 'min:0'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_free_preview'] = $request->boolean('is_free_preview');
        $lesson->update($data);

        return back()->with('success', __('ui.saved_successfully'));
    }

    public function destroyLesson(Request $request, Lesson $lesson)
    {
        $this->ownedCourse($request, $lesson->course);
        $lesson->delete();

        return back()->with('success', __('ui.deleted_successfully'));
    }

    // Quizzes -----------------------------------------------------------

    public function storeQuiz(Request $request, Course $course)
    {
        $this->ownedCourse($request, $course);

        $data = $request->validate([
            'title_ar' => ['required', 'string', 'max:200'],
            'title_en' => ['required', 'string', 'max:200'],
            'pass_score' => ['required', 'integer', 'min:1', 'max:100'],
        ]);

        $course->quizzes()->create($data);

        return back()->with('success', __('ui.saved_successfully'));
    }

    public function storeQuestion(Request $request, Quiz $quiz)
    {
        $this->ownedCourse($request, $quiz->course);

        $data = $request->validate([
            'question_ar' => ['required', 'string'],
            'question_en' => ['required', 'string'],
            'options_ar' => ['required', 'array', 'min:2'],
            'options_ar.*' => ['required', 'string'],
            'options_en' => ['required', 'array', 'min:2'],
            'options_en.*' => ['required', 'string'],
            'correct_index' => ['required', 'integer', 'min:0'],
        ]);

        $quiz->questions()->create($data);

        return back()->with('success', __('ui.saved_successfully'));
    }

    public function destroyQuestion(Request $request, QuizQuestion $question)
    {
        $this->ownedCourse($request, $question->quiz->course);
        $question->delete();

        return back()->with('success', __('ui.deleted_successfully'));
    }

    public function destroyQuiz(Request $request, Quiz $quiz)
    {
        $this->ownedCourse($request, $quiz->course);
        $quiz->delete();

        return back()->with('success', __('ui.deleted_successfully'));
    }

    // Students ----------------------------------------------------------

    public function students(Request $request)
    {
        $profile = $this->instructorProfile($request);

        // Paginated across all of the instructor's courses — an instructor with
        // hundreds of students should not render every row in one page.
        $enrollments = Enrollment::query()
            ->whereIn('course_id', $profile->courses()->select('id'))
            ->withProgress()
            ->with('user')
            ->latest()
            ->paginate(50)
            ->withQueryString();

        return view('instructor.students', [
            'enrollments' => $enrollments,
            'grouped' => $enrollments->groupBy('course_id'),
        ]);
    }

    // Helpers -----------------------------------------------------------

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
            'level' => ['required', 'in:beginner,intermediate,advanced,all'],
            'duration_hours' => ['nullable', 'integer', 'min:0'],
        ]);

        $data['is_published'] = $request->boolean('is_published');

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
