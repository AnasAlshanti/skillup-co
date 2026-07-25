@extends('layouts.dashboard')

@section('title', __('ui.my_courses'))

@section('sidebar')
    @include('student.partials.sidebar')
@endsection

@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-collection-play me-2 text-primary"></i>{{ __('ui.my_courses') }}</h3>

@if ($enrollments->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-inbox display-3 text-body-secondary"></i>
        <p class="mt-3 text-body-secondary">{{ __('ui.no_enrollments') }}</p>
        <a href="{{ route('courses.index') }}" class="btn btn-primary">{{ __('ui.browse_courses') }}</a>
    </div>
@else
    <div class="row g-4">
        @foreach ($enrollments as $enrollment)
            @php $progress = $enrollment->progressPercent(); @endphp
            <div class="col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm h-100">
                    <img src="{{ $enrollment->course->image_url }}" class="card-img-top" style="height:150px;object-fit:cover" alt="">
                    <div class="card-body d-flex flex-column">
                        <span class="badge rounded-pill bg-primary-subtle-brand text-primary align-self-start mb-2">{{ $enrollment->course->category?->name }}</span>
                        <h6 class="fw-bold">{{ $enrollment->course->title }}</h6>
                        <div class="d-flex justify-content-between small text-body-secondary mb-1 mt-auto">
                            <span>{{ __('ui.progress') }}</span>
                            <span>{{ $progress }}%</span>
                        </div>
                        <div class="progress mb-3">
                            <div class="progress-bar" style="width: {{ $progress }}%"></div>
                        </div>
                        @if ($enrollment->completed_at)
                            <span class="badge bg-success mb-2 align-self-start"><i class="bi bi-check-circle me-1"></i>{{ __('ui.completed') }}</span>
                        @endif
                        <a href="{{ route('student.learn', $enrollment->course) }}" class="btn btn-primary w-100">
                            <i class="bi bi-play-fill me-1"></i>{{ __('ui.continue_learning') }}
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
