@extends('layouts.dashboard')

@section('title', __('ui.quiz_result'))

@section('sidebar')
    @include('student.partials.sidebar')
@endsection

@section('content')
<div class="container text-center" style="max-width: 560px">
    <div class="card border-0 shadow">
        <div class="card-body p-5">
            @if ($attempt->passed)
                <i class="bi bi-trophy-fill display-1 text-gold"></i>
                <h3 class="fw-bold mt-3 text-success">{{ __('ui.passed') }} 🎉</h3>
            @else
                <i class="bi bi-emoji-frown display-1 text-body-secondary"></i>
                <h3 class="fw-bold mt-3 text-danger">{{ __('ui.failed') }}</h3>
            @endif
            <p class="fs-5 mt-2">{{ __('ui.your_score') }}: <strong>{{ $attempt->score }}%</strong> ({{ __('ui.pass_score') }}: {{ $quiz->pass_score }}%)</p>
            <div class="d-flex gap-2 justify-content-center mt-4">
                <a href="{{ route('student.learn', $quiz->course) }}" class="btn btn-primary">{{ __('ui.continue_learning') }}</a>
                @if (! $attempt->passed)
                    <a href="{{ route('student.quiz.take', $quiz) }}" class="btn btn-outline-primary">{{ __('ui.take_quiz') }}</a>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
