<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Instructor;
use App\Models\User;
use Illuminate\Http\Request;

class InstructorController extends Controller
{
    public function index()
    {
        return view('admin.instructors.index', [
            'instructors' => Instructor::withCount('courses')->latest()->paginate(12),
        ]);
    }

    public function create()
    {
        return view('admin.instructors.form', [
            'instructor' => null,
            'users' => User::where('role', 'instructor')->get(),
        ]);
    }

    public function store(Request $request)
    {
        Instructor::create($this->validated($request));

        return redirect()->route('admin.instructors.index')->with('success', __('ui.saved_successfully'));
    }

    public function edit(Instructor $instructor)
    {
        return view('admin.instructors.form', [
            'instructor' => $instructor,
            'users' => User::where('role', 'instructor')->get(),
        ]);
    }

    public function update(Request $request, Instructor $instructor)
    {
        $instructor->update($this->validated($request));

        return redirect()->route('admin.instructors.index')->with('success', __('ui.saved_successfully'));
    }

    public function destroy(Instructor $instructor)
    {
        $instructor->delete();

        return back()->with('success', __('ui.deleted_successfully'));
    }

    protected function validated(Request $request): array
    {
        $data = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'name_ar' => ['required', 'string', 'max:100'],
            'name_en' => ['required', 'string', 'max:100'],
            'title_ar' => ['nullable', 'string', 'max:150'],
            'title_en' => ['nullable', 'string', 'max:150'],
            'bio_ar' => ['nullable', 'string'],
            'bio_en' => ['nullable', 'string'],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'facebook' => ['nullable', 'url', 'max:250'],
            'linkedin' => ['nullable', 'url', 'max:250'],
        ]);

        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image')) {
            $request->validate(['image' => ['image', 'max:2048']]);
            $file = $request->file('image');
            $name = uniqid('instructor_') . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/instructors'), $name);
            $data['image'] = 'uploads/instructors/' . $name;
        }

        return $data;
    }
}
