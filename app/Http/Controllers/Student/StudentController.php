<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonCompletion;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password as PasswordRule;

class StudentController extends Controller
{
    public function dashboard(Request $request)
    {
        $enrollments = $request->user()->enrollments()
            ->withProgress()
            ->with('course.category')
            ->latest()
            ->get();

        return view('student.dashboard', [
            'enrollments' => $enrollments,
            'certificatesCount' => $request->user()->certificates()->count(),
        ]);
    }

    public function learn(Request $request, Course $course, ?Lesson $lesson = null)
    {
        $enrollment = Enrollment::where('user_id', $request->user()->id)
            ->where('course_id', $course->id)->firstOrFail();

        $lessons = $course->lessons;
        $lesson = $lesson && $lesson->course_id === $course->id ? $lesson : $lessons->first();

        $completedIds = LessonCompletion::where('user_id', $request->user()->id)
            ->whereIn('lesson_id', $lessons->pluck('id'))->pluck('lesson_id');

        return view('student.learn', [
            'course' => $course->load('quizzes.questions'),
            'lessons' => $lessons,
            'current' => $lesson,
            'completedIds' => $completedIds,
            'enrollment' => $enrollment,
        ]);
    }

    public function completeLesson(Request $request, Lesson $lesson)
    {
        $enrollment = Enrollment::where('user_id', $request->user()->id)
            ->where('course_id', $lesson->course_id)->firstOrFail();

        LessonCompletion::firstOrCreate([
            'user_id' => $request->user()->id,
            'lesson_id' => $lesson->id,
        ]);

        if ($enrollment->progressPercent() === 100 && ! $enrollment->completed_at) {
            $enrollment->update(['completed_at' => now()]);
        }

        return back()->with('success', __('ui.lesson_completed'));
    }

    public function takeQuiz(Request $request, Quiz $quiz)
    {
        Enrollment::where('user_id', $request->user()->id)
            ->where('course_id', $quiz->course_id)->firstOrFail();

        return view('student.quiz', ['quiz' => $quiz->load('questions')]);
    }

    public function submitQuiz(Request $request, Quiz $quiz)
    {
        Enrollment::where('user_id', $request->user()->id)
            ->where('course_id', $quiz->course_id)->firstOrFail();

        $questions = $quiz->questions;
        $answers = $request->input('answers', []);
        $correct = 0;

        foreach ($questions as $question) {
            if (isset($answers[$question->id]) && (int) $answers[$question->id] === (int) $question->correct_index) {
                $correct++;
            }
        }

        $score = $questions->count() ? (int) round($correct / $questions->count() * 100) : 0;

        $attempt = QuizAttempt::create([
            'user_id' => $request->user()->id,
            'quiz_id' => $quiz->id,
            'score' => $score,
            'passed' => $score >= $quiz->pass_score,
        ]);

        return view('student.quiz-result', compact('quiz', 'attempt'));
    }

    public function certificates(Request $request)
    {
        return view('student.certificates', [
            'certificates' => $request->user()->certificates()->latest()->get(),
        ]);
    }

    public function profile(Request $request)
    {
        return view('student.profile', ['user' => $request->user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['nullable', 'confirmed', PasswordRule::min(8)],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->phone = $data['phone'] ?? null;

        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        $user->save();

        return back()->with('success', __('ui.profile_updated'));
    }
}
