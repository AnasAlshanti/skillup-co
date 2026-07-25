@extends('layouts.dashboard')

@section('title', $course ? __('ui.edit') : __('ui.add'))

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<h3 class="fw-bold mb-4">{{ $course ? __('ui.edit') : __('ui.add') }} — {{ __('ui.courses_management') }}</h3>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" enctype="multipart/form-data"
              action="{{ $course ? route('admin.courses.update', $course) : route('admin.courses.store') }}">
            @csrf
            @if ($course) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('ui.title_ar') }} *</label>
                    <input type="text" name="title_ar" class="form-control" value="{{ old('title_ar', $course?->title_ar) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('ui.title_en') }} *</label>
                    <input type="text" name="title_en" class="form-control" dir="ltr" value="{{ old('title_en', $course?->title_en) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('ui.description_ar') }}</label>
                    <textarea name="description_ar" rows="4" class="form-control">{{ old('description_ar', $course?->description_ar) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('ui.description_en') }}</label>
                    <textarea name="description_en" rows="4" class="form-control" dir="ltr">{{ old('description_en', $course?->description_en) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('ui.requirements') }} (AR)</label>
                    <textarea name="requirements_ar" rows="3" class="form-control">{{ old('requirements_ar', $course?->requirements_ar) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('ui.requirements') }} (EN)</label>
                    <textarea name="requirements_en" rows="3" class="form-control" dir="ltr">{{ old('requirements_en', $course?->requirements_en) }}</textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('ui.category') }} *</label>
                    <select name="category_id" class="form-select" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $course?->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('ui.instructor') }}</label>
                    <select name="instructor_id" class="form-select">
                        <option value="">—</option>
                        @foreach ($instructors as $instructor)
                            <option value="{{ $instructor->id }}" @selected(old('instructor_id', $course?->instructor_id) == $instructor->id)>{{ $instructor->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('ui.level') }} *</label>
                    <select name="level" class="form-select" required>
                        @foreach (['beginner', 'intermediate', 'advanced', 'all'] as $level)
                            <option value="{{ $level }}" @selected(old('level', $course?->level) === $level)>{{ __('ui.level_' . $level) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('ui.price') }} ($) *</label>
                    <input type="number" name="price" min="0" step="0.01" class="form-control" value="{{ old('price', $course?->price ?? 0) }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('ui.duration') }} ({{ __('ui.hours') }})</label>
                    <input type="number" name="duration_hours" min="0" class="form-control" value="{{ old('duration_hours', $course?->duration_hours ?? 0) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('ui.image') }}</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-md-6 d-flex align-items-end gap-4">
                    <div class="form-check form-switch">
                        <input type="checkbox" name="is_published" value="1" id="is_published" class="form-check-input" @checked(old('is_published', $course?->is_published ?? true))>
                        <label for="is_published" class="form-check-label">{{ __('ui.published') }}</label>
                    </div>
                    <div class="form-check form-switch">
                        <input type="checkbox" name="is_featured" value="1" id="is_featured" class="form-check-input" @checked(old('is_featured', $course?->is_featured))>
                        <label for="is_featured" class="form-check-label">{{ __('ui.featured') }}</label>
                    </div>
                </div>
                <div class="col-12">
                    <button class="btn btn-primary px-4">{{ __('ui.save') }}</button>
                    <a href="{{ route('admin.courses.index') }}" class="btn btn-outline-secondary">{{ __('ui.cancel') }}</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
