@extends('layouts.dashboard')

@section('title', $course->title)

@section('sidebar')
    @include('student.partials.sidebar')
@endsection

@php
    if (! function_exists('youtubeEmbed')):
    function youtubeEmbed($url) {
        if (! $url) return null;
        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([\w-]+)/', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }
        return $url;
    }
    endif;
@endphp

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h4 class="fw-bold mb-0">{{ $course->title }}</h4>
    <div class="d-flex align-items-center gap-3" style="min-width: 220px">
        @php $progress = $enrollment->progressPercent(); @endphp
        <div class="progress flex-grow-1">
            <div class="progress-bar" style="width: {{ $progress }}%"></div>
        </div>
        <span class="small fw-bold">{{ $progress }}%</span>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        @if ($current)
            <div class="card border-0 shadow-sm mb-3">
                @if ($current->video_url)
                    <div class="ratio ratio-16x9">
                        <iframe src="{{ youtubeEmbed($current->video_url) }}" title="{{ $current->title }}" allowfullscreen class="rounded-top"></iframe>
                    </div>
                @endif
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <h5 class="fw-bold mb-0">{{ $current->title }}</h5>
                        @if (! $completedIds->contains($current->id))
                            <form method="POST" action="{{ route('student.lessons.complete', $current) }}">
                                @csrf
                                <button class="btn btn-gold"><i class="bi bi-check2-circle me-1"></i>{{ __('ui.mark_complete') }}</button>
                            </form>
                        @else
                            <span class="badge bg-success fs-6"><i class="bi bi-check-circle me-1"></i>{{ __('ui.completed') }}</span>
                        @endif
                    </div>
                    @if ($current->content)
                        <p class="mt-3 lh-lg mb-0">{{ $current->content }}</p>
                    @endif
                </div>
            </div>
        @endif

        @if ($course->quizzes->isNotEmpty())
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3"><i class="bi bi-patch-question me-2 text-primary"></i>{{ __('ui.quizzes') }}</h6>
                    @foreach ($course->quizzes as $quiz)
                        <div class="d-flex justify-content-between align-items-center border rounded p-3 mb-2">
                            <div>
                                <strong>{{ $quiz->title }}</strong>
                                <span class="small text-body-secondary d-block">{{ $quiz->questions->count() }} {{ __('ui.question') }} — {{ __('ui.pass_score') }}: {{ $quiz->pass_score }}%</span>
                            </div>
                            <a href="{{ route('student.quiz.take', $quiz) }}" class="btn btn-outline-primary btn-sm">{{ __('ui.take_quiz') }}</a>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent fw-bold"><i class="bi bi-list-ol me-2"></i>{{ __('ui.lessons') }} ({{ $lessons->count() }})</div>
            <div class="list-group list-group-flush">
                @foreach ($lessons as $lesson)
                    <a href="{{ route('student.learn', [$course, $lesson]) }}"
                       class="list-group-item list-group-item-action lesson-item {{ $current && $current->id === $lesson->id ? 'active' : '' }} {{ $completedIds->contains($lesson->id) ? 'done' : '' }}">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="lesson-title">
                                @if ($completedIds->contains($lesson->id))
                                    <i class="bi bi-check-circle-fill text-success me-1"></i>
                                @else
                                    <i class="bi bi-play-circle me-1"></i>
                                @endif
                                {{ $loop->iteration }}. {{ $lesson->title }}
                            </span>
                            <span class="small text-body-secondary">{{ $lesson->duration_minutes }}{{ __('ui.minutes') }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
