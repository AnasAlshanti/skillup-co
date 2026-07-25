@extends('layouts.app')

@section('title', $course->title)

@section('content')
<section class="hero py-5">
    <div class="container position-relative" style="z-index:1">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <span class="badge bg-gold text-dark mb-2">{{ $course->category?->name }}</span>
                <h1 class="fw-bold">{{ $course->title }}</h1>
                <p class="opacity-75">{{ Str::limit($course->description, 180) }}</p>
                <div class="d-flex flex-wrap gap-4 small">
                    <span><i class="bi bi-person-video3 me-1"></i>{{ $course->instructor?->name }}</span>
                    <span><i class="bi bi-clock me-1"></i>{{ $course->duration_hours }} {{ __('ui.hours') }}</span>
                    <span><i class="bi bi-collection-play me-1"></i>{{ $course->lessons->count() }} {{ __('ui.lesson') }}</span>
                    <span><i class="bi bi-bar-chart me-1"></i>{{ __('ui.level_' . $course->level) }}</span>
                    <span><i class="bi bi-people me-1"></i>{{ $course->enrollments_count }} {{ __('ui.students_count') }}</span>
                    @if ($course->avg_rating > 0)
                        <span class="rating-stars"><i class="bi bi-star-fill me-1"></i>{{ $course->avg_rating }}</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">{{ __('ui.course_description') }}</h4>
                        <p class="lh-lg">{{ $course->description }}</p>
                    </div>
                </div>

                @if ($course->requirements)
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h4 class="fw-bold mb-3">{{ __('ui.requirements') }}</h4>
                            <ul class="lh-lg mb-0">
                                @foreach (preg_split('/\r\n|\r|\n/', $course->requirements) as $req)
                                    @if (trim($req))<li>{{ $req }}</li>@endif
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">{{ __('ui.curriculum') }}</h4>
                        <div class="list-group list-group-flush">
                            @foreach ($course->lessons as $lesson)
                                <div class="list-group-item d-flex justify-content-between align-items-center px-0">
                                    <span>
                                        <i class="bi bi-play-circle text-primary me-2"></i>
                                        {{ $loop->iteration }}. {{ $lesson->title }}
                                        @if ($lesson->is_free_preview)
                                            <span class="badge bg-success ms-2">{{ __('ui.free_preview') }}</span>
                                        @endif
                                    </span>
                                    <span class="small text-body-secondary"><i class="bi bi-clock me-1"></i>{{ $lesson->duration_minutes }} {{ __('ui.minutes') }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Reviews --}}
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h4 class="fw-bold mb-3">{{ __('ui.reviews') }}</h4>
                        @forelse ($course->reviews as $review)
                            <div class="border-bottom pb-3 mb-3">
                                <div class="d-flex justify-content-between">
                                    <strong>{{ $review->user?->name }}</strong>
                                    <span class="rating-stars">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>
                                        @endfor
                                    </span>
                                </div>
                                <p class="mb-0 mt-1 small lh-lg">{{ $review->comment }}</p>
                            </div>
                        @empty
                            <p class="text-body-secondary small">—</p>
                        @endforelse

                        @auth
                            @if ($isEnrolled)
                                <form action="{{ route('courses.review', $course) }}" method="POST" class="mt-3">
                                    @csrf
                                    <h6 class="fw-bold">{{ __('ui.add_review') }}</h6>
                                    <div class="row g-2">
                                        <div class="col-md-3">
                                            <select name="rating" class="form-select">
                                                @for ($i = 5; $i >= 1; $i--)
                                                    <option value="{{ $i }}">{{ $i }} ★</option>
                                                @endfor
                                            </select>
                                        </div>
                                        <div class="col-md-7">
                                            <input type="text" name="comment" class="form-control" placeholder="{{ __('ui.your_comment') }}">
                                        </div>
                                        <div class="col-auto">
                                            <button class="btn btn-primary">{{ __('ui.submit_review') }}</button>
                                        </div>
                                    </div>
                                </form>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="col-lg-4">
                <div class="card border-0 shadow sticky-top" style="top: 90px">
                    <img src="{{ $course->image_url }}" class="card-img-top" alt="{{ $course->title }}">
                    <div class="card-body p-4">
                        <div class="text-center mb-3">
                            @if ((float) $course->price === 0.0)
                                <span class="fs-3 fw-bold text-success">{{ __('ui.free') }}</span>
                            @else
                                <span class="fs-3 fw-bold text-gold">${{ number_format($course->price, 0) }}</span>
                            @endif
                        </div>
                        @auth
                            @if ($isEnrolled)
                                <a href="{{ route('student.learn', $course) }}" class="btn btn-gold w-100 btn-lg"><i class="bi bi-play-fill me-1"></i>{{ __('ui.continue_learning') }}</a>
                                <p class="text-center small text-success mt-2 mb-0"><i class="bi bi-check-circle me-1"></i>{{ __('ui.enrolled') }}</p>
                            @else
                                <form action="{{ route('courses.enroll', $course) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-primary w-100 btn-lg"><i class="bi bi-mortarboard me-1"></i>{{ __('ui.enroll_now') }}</button>
                                </form>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary w-100 btn-lg">{{ __('ui.login_to_enroll') }}</a>
                        @endauth

                        @if ($course->instructor)
                            <hr>
                            <div class="d-flex align-items-center gap-3">
                                <span class="instructor-initials" style="width:52px;height:52px;font-size:1.2rem;border-width:2px">{{ mb_substr($course->instructor->name, 0, 1) }}</span>
                                <div>
                                    <strong class="d-block">{{ $course->instructor->name }}</strong>
                                    <span class="small text-body-secondary">{{ $course->instructor->title }}</span>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        @if ($related->isNotEmpty())
            <div class="mt-5">
                <h4 class="fw-bold mb-4">{{ __('ui.related_courses') }}</h4>
                <div class="row g-4">
                    @foreach ($related as $rel)
                        <div class="col-md-4">
                            @include('partials.course-card', ['course' => $rel])
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
