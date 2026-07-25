<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password as PasswordRule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::when($request->q, function ($query, $term) {
            $query->where(fn ($w) => $w->where('name', 'like', "%$term%")->orWhere('email', 'like', "%$term%"));
        })
            ->when($request->role, fn ($q, $role) => $q->where('role', $role))
            ->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.form', ['user' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', 'in:admin,instructor,student'],
            'password' => ['required', PasswordRule::min(8)],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);
        User::create($data);

        return redirect()->route('admin.users.index')->with('success', __('ui.saved_successfully'));
    }

    public function edit(User $user)
    {
        return view('admin.users.form', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'role' => ['required', 'in:admin,instructor,student'],
            'password' => ['nullable', PasswordRule::min(8)],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('success', __('ui.saved_successfully'));
    }

    public function destroy(Request $request, User $user)
    {
        abort_if($user->id === $request->user()->id, 403);
        $user->delete();

        return back()->with('success', __('ui.deleted_successfully'));
    }
}
