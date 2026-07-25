<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.categories', ['categories' => Category::withCount('courses')->get()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name_ar' => ['required', 'string', 'max:100'],
            'name_en' => ['required', 'string', 'max:100'],
            'icon' => ['nullable', 'string', 'max:60'],
        ]);

        $data['slug'] = Str::slug($data['name_en']) . '-' . uniqid();
        $data['icon'] = $data['icon'] ?: 'bi-mortarboard';

        Category::create($data);

        return back()->with('success', __('ui.saved_successfully'));
    }

    public function update(Request $request, Category $category)
    {
        $data = $request->validate([
            'name_ar' => ['required', 'string', 'max:100'],
            'name_en' => ['required', 'string', 'max:100'],
            'icon' => ['nullable', 'string', 'max:60'],
        ]);

        $category->update($data);

        return back()->with('success', __('ui.saved_successfully'));
    }

    public function destroy(Category $category)
    {
        $category->delete();

        return back()->with('success', __('ui.deleted_successfully'));
    }
}
