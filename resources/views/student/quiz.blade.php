@extends('layouts.dashboard')

@section('title', $quiz->title)

@section('sidebar')
    @include('student.partials.sidebar')
@endsection

@section('content')
<div class="container" style="max-width: 760px">
    <h4 class="fw-bold mb-4"><i class="bi bi-patch-question me-2 text-primary"></i>{{ $quiz->title }}</h4>

    <form method="POST" action="{{ route('student.quiz.submit', $quiz) }}">
        @csrf
        @foreach ($quiz->questions as $question)
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body p-4">
                    <h6 class="fw-bold mb-3">{{ $loop->iteration }}. {{ $question->question }}</h6>
                    @foreach ($question->options as $index => $option)
                        <div class="form-check mb-2">
                            <input class="form-check-input" type="radio" name="answers[{{ $question->id }}]" id="q{{ $question->id }}o{{ $index }}" value="{{ $index }}" required>
                            <label class="form-check-label" for="q{{ $question->id }}o{{ $index }}">{{ $option }}</label>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
        <button class="btn btn-primary btn-lg w-100"><i class="bi bi-send me-1"></i>{{ __('ui.submit_quiz') }}</button>
    </form>
</div>
@endsection
