@extends('layouts.app')

@section('title', __('ui.courses'))

@section('content')
<section class="py-5">
    <div class="container">
        <div class="text-center mb-4">
            <h1 class="section-title">{{ __('ui.all_courses') }}</h1>
        </div>

        <form method="GET" class="row g-2 justify-content-center mb-4">
            <div class="col-md-4">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('ui.search_placeholder') }}">
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">{{ __('ui.all_categories') }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }} ({{ $category->courses_count }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="level" class="form-select">
                    <option value="">{{ __('ui.level') }}</option>
                    @foreach (['beginner', 'intermediate', 'advanced', 'all'] as $level)
                        <option value="{{ $level }}" @selected(request('level') === $level)>{{ __('ui.level_' . $level) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-auto">
                <button class="btn btn-primary"><i class="bi bi-funnel me-1"></i>{{ __('ui.filter') }}</button>
            </div>
        </form>

        @if ($courses->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-inbox display-3 text-body-secondary"></i>
                <p class="mt-3 text-body-secondary">{{ __('ui.no_courses') }}</p>
            </div>
        @else
            <div class="row g-4">
                @foreach ($courses as $course)
                    <div class="col-md-6 col-lg-4">
                        @include('partials.course-card', ['course' => $course])
                    </div>
                @endforeach
            </div>
            <div class="mt-4 d-flex justify-content-center">
                {{ $courses->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
</section>
@endsection
