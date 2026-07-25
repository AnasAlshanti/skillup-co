@extends('layouts.dashboard')

@section('title', $post ? __('ui.edit') : __('ui.add'))

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<h3 class="fw-bold mb-4">{{ $post ? __('ui.edit') : __('ui.add') }} — {{ __('ui.posts') }}</h3>

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" enctype="multipart/form-data"
              action="{{ $post ? route('admin.posts.update', $post) : route('admin.posts.store') }}">
            @csrf
            @if ($post) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('ui.title_ar') }} *</label>
                    <input type="text" name="title_ar" class="form-control" value="{{ old('title_ar', $post?->title_ar) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('ui.title_en') }} *</label>
                    <input type="text" name="title_en" class="form-control" dir="ltr" value="{{ old('title_en', $post?->title_en) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('ui.description_ar') }}</label>
                    <textarea name="body_ar" rows="8" class="form-control">{{ old('body_ar', $post?->body_ar) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('ui.description_en') }}</label>
                    <textarea name="body_en" rows="8" class="form-control" dir="ltr">{{ old('body_en', $post?->body_en) }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('ui.image') }}</label>
                    <input type="file" name="image" class="form-control" accept="image/*">
                </div>
                <div class="col-md-6 d-flex align-items-end">
                    <div class="form-check form-switch">
                        <input type="checkbox" name="is_published" value="1" id="is_published" class="form-check-input" @checked(old('is_published', $post?->is_published ?? true))>
                        <label for="is_published" class="form-check-label">{{ __('ui.published') }}</label>
                    </div>
                </div>
                <div class="col-12">
                    <button class="btn btn-primary px-4">{{ __('ui.save') }}</button>
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary">{{ __('ui.cancel') }}</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
