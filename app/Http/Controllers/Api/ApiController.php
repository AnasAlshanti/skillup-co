<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\User;
use Firebase\JWT\JWT;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ApiController extends Controller
{
    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password) || ! $user->is_active) {
            return response()->json(['message' => 'Invalid credentials.'], 401);
        }

        $token = JWT::encode([
            'sub' => $user->id,
            'role' => $user->role,
            'iat' => time(),
            'exp' => time() + 60 * 60 * 24 * 7,
        ], config('app.key'), 'HS256');

        return response()->json([
            'token' => $token,
            'user' => $user->only(['id', 'name', 'email', 'role']),
        ]);
    }

    public function me(Request $request)
    {
        return response()->json($request->user()->only(['id', 'name', 'email', 'role', 'phone']));
    }

    public function courses(Request $request)
    {
        $courses = Course::published()
            ->with(['category', 'instructor'])
            ->when($request->q, fn ($q, $term) => $q->where(function ($w) use ($term) {
                $w->where('title_ar', 'like', "%$term%")->orWhere('title_en', 'like', "%$term%");
            }))
            ->when($request->category_id, fn ($q, $id) => $q->where('category_id', $id))
            ->paginate(12);

        return response()->json($courses);
    }

    public function course(Course $course)
    {
        abort_unless($course->is_published, 404);

        return response()->json($course->load(['category', 'instructor', 'lessons']));
    }

    public function myCourses(Request $request)
    {
        return response()->json($request->user()->enrolledCourses()->with('category')->get());
    }

    public function verify(string $certificate_number)
    {
        $certificate = Certificate::with('course')
            ->where('certificate_number', $certificate_number)
            ->first();

        if (! $certificate) {
            return response()->json(['valid' => false, 'message' => 'Certificate not found.'], 404);
        }

        return response()->json([
            'valid' => $certificate->status === 'valid',
            'certificate' => [
                'certificate_number' => $certificate->certificate_number,
                'student_name' => $certificate->student_name,
                'course_name' => $certificate->course_name,
                'instructor_name' => $certificate->instructor_name,
                'issue_date' => $certificate->issue_date->toDateString(),
                'status' => $certificate->status,
            ],
        ]);
    }
}
