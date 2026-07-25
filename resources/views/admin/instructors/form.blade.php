@extends('layouts.dashboard')

@section('title', $instructor ? __('ui.edit') : __('ui.add'))

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<h3 class="fw-bold mb-4">{{ $instructor ? __('ui.edit') : __('ui.add') }} — {{ __('ui.instructors_management') }}</h3>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" enctype="multipart/form-data"
              action="{{ $instructor ? route('admin.instructors.update', $instructor) : route('admin.instructors.store') }}">
            @csrf
            @if ($instructor) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('ui.name_ar') }} *</label>
                    <input type="text" name="name_ar" class="form-control" value="{{ old('name_ar', $instructor?->name_ar) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('ui.name_en') }} *</label>
                    <input type="text" name="name_en" class="form-control" dir="ltr" value="{{ old('name_en', $instructor?->name_en) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('ui.title_ar') }}</label>
                    <input type="text" name="title_ar" class="form-control" value="{{ old('title_ar', $instructor?->title_ar) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('ui.title_en') }}</label>
                    <input type="text" name="title_en" class="form-control" dir="ltr" value="{{ old('title_en', $instructor?->title_en) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Bio (AR)</label>
                    <textarea name="bio_ar" rows="3" class="form-control">{{ old('bio_ar', $instructor?->bio_ar) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Bio (EN)</label>
                    <textarea name="bio_en" rows="3" class="form-control" dir="ltr">{{ old('bio_en', $instructor?->bio_en) }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('ui.email') }}</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $instructor?->email) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('ui.your_phone') }}</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $instructor?->phone) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('ui.image') }}</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Facebook</label>
                    <input type="url" name="facebook" class="form-control" dir="ltr" value="{{ old('facebook', $instructor?->facebook) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">LinkedIn</label>
                    <input type="url" name="linkedin" class="form-control" dir="ltr" value="{{ old('linkedin', $instructor?->linkedin) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('ui.instructor') }} ({{ __('ui.users_management') }})</label>
                    <select name="user_id" class="form-select">
                        <option value="">—</option>
                        @foreach ($users as $u)
                            <option value="{{ $u->id }}" @selected(old('user_id', $instructor?->user_id) == $u->id)>{{ $u->name }} ({{ $u->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-12">
                    <div class="form-check form-switch mb-3">
                        <input type="checkbox" name="is_featured" value="1" id="is_featured" class="form-check-input" @checked(old('is_featured', $instructor?->is_featured))>
                        <label for="is_featured" class="form-check-label">{{ __('ui.featured') }}</label>
                    </div>
                    <button class="btn btn-primary px-4">{{ __('ui.save') }}</button>
                    <a href="{{ route('admin.instructors.index') }}" class="btn btn-outline-secondary">{{ __('ui.cancel') }}</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
