@extends('layouts.dashboard')

@section('title', __('ui.manage_lessons'))

@section('sidebar')
    @include('instructor.partials.sidebar')
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h3 class="fw-bold mb-0">{{ __('ui.manage_lessons') }} — {{ $course->title }}</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addLessonModal"><i class="bi bi-plus-lg me-1"></i>{{ __('ui.add_lesson') }}</button>
</div>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent fw-bold"><i class="bi bi-collection-play me-2"></i>{{ __('ui.lessons') }} ({{ $course->lessons->count() }})</div>
            <div class="list-group list-group-flush">
                @forelse ($course->lessons as $lesson)
                    <div class="list-group-item d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <strong>{{ $lesson->sort_order }}. {{ $lesson->title }}</strong>
                            <div class="small text-body-secondary">
                                <i class="bi bi-clock me-1"></i>{{ $lesson->duration_minutes }} {{ __('ui.minutes') }}
                                @if ($lesson->is_free_preview)<span class="badge bg-success ms-2">{{ __('ui.free_preview') }}</span>@endif
                            </div>
                        </div>
                        <div>
                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editLesson{{ $lesson->id }}"><i class="bi bi-pencil"></i></button>
                            <form method="POST" action="{{ route('instructor.lessons.destroy', $lesson) }}" class="d-inline" onsubmit="return confirm('{{ __('ui.confirm_delete') }}')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>

                    {{-- Edit lesson modal --}}
                    <div class="modal fade" id="editLesson{{ $lesson->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form method="POST" action="{{ route('instructor.lessons.update', $lesson) }}">
                                    @csrf @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title">{{ __('ui.edit_lesson') }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        @include('instructor.partials.lesson-fields', ['lesson' => $lesson])
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-primary">{{ __('ui.save') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="list-group-item text-center text-body-secondary py-4">—</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Quizzes --}}
    <div class="col-lg-5">
        <div class="card border-0 shadow-sm mb-3">
            <div class="card-header bg-transparent fw-bold d-flex justify-content-between align-items-center">
                <span><i class="bi bi-patch-question me-2"></i>{{ __('ui.quizzes') }}</span>
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addQuizModal">{{ __('ui.add_quiz') }}</button>
            </div>
            <div class="card-body">
                @forelse ($course->quizzes as $quiz)
                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong>{{ $quiz->title }}</strong>
                            <div>
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#addQuestion{{ $quiz->id }}">{{ __('ui.add_question') }}</button>
                                <form method="POST" action="{{ route('instructor.quizzes.destroy', $quiz) }}" class="d-inline" onsubmit="return confirm('{{ __('ui.confirm_delete') }}')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </div>
                        <ol class="small mb-0">
                            @foreach ($quiz->questions as $question)
                                <li class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <span>{{ $question->question }}</span>
                                    <form method="POST" action="{{ route('instructor.questions.destroy', $question) }}" onsubmit="return confirm('{{ __('ui.confirm_delete') }}')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-link text-danger p-0"><i class="bi bi-x-circle"></i></button>
                                    </form>
                                </li>
                            @endforeach
                        </ol>
                    </div>

                    {{-- Add question modal --}}
                    <div class="modal fade" id="addQuestion{{ $quiz->id }}" tabindex="-1">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <form method="POST" action="{{ route('instructor.questions.store', $quiz) }}">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title">{{ __('ui.add_question') }} — {{ $quiz->title }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label">{{ __('ui.question') }} (AR) *</label>
                                                <input type="text" name="question_ar" class="form-control" required>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label">{{ __('ui.question') }} (EN) *</label>
                                                <input type="text" name="question_en" class="form-control" dir="ltr" required>
                                            </div>
                                            @for ($i = 0; $i < 4; $i++)
                                                <div class="col-md-6">
                                                    <label class="form-label">{{ __('ui.options') }} {{ $i + 1 }} (AR){{ $i < 2 ? ' *' : '' }}</label>
                                                    <input type="text" name="options_ar[]" class="form-control" {{ $i < 2 ? 'required' : '' }}>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">{{ __('ui.options') }} {{ $i + 1 }} (EN){{ $i < 2 ? ' *' : '' }}</label>
                                                    <input type="text" name="options_en[]" class="form-control" dir="ltr" {{ $i < 2 ? 'required' : '' }}>
                                                </div>
                                            @endfor
                                            <div class="col-md-6">
                                                <label class="form-label">{{ __('ui.correct_answer') }} *</label>
                                                <select name="correct_index" class="form-select" required>
                                                    @for ($i = 0; $i < 4; $i++)
                                                        <option value="{{ $i }}">{{ __('ui.options') }} {{ $i + 1 }}</option>
                                                    @endfor
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button class="btn btn-primary">{{ __('ui.save') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-body-secondary small mb-0">—</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

{{-- Add lesson modal --}}
<div class="modal fade" id="addLessonModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('instructor.lessons.store', $course) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('ui.add_lesson') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @include('instructor.partials.lesson-fields', ['lesson' => null])
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary">{{ __('ui.save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Add quiz modal --}}
<div class="modal fade" id="addQuizModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('instructor.quizzes.store', $course) }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('ui.add_quiz') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('ui.title_ar') }} *</label>
                        <input type="text" name="title_ar" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('ui.title_en') }} *</label>
                        <input type="text" name="title_en" class="form-control" dir="ltr" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('ui.pass_score') }} *</label>
                        <input type="number" name="pass_score" min="1" max="100" value="60" class="form-control" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary">{{ __('ui.save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
