@extends('layouts.dashboard')

@section('title', __('ui.faqs'))

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h3 class="fw-bold mb-0"><i class="bi bi-question-circle me-2 text-primary"></i>{{ __('ui.faqs') }}</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFaqModal"><i class="bi bi-plus-lg me-1"></i>{{ __('ui.add') }}</button>
</div>

@foreach ($faqs as $faq)
    <div class="card border-0 shadow-sm mb-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start gap-3">
                <div>
                    <strong class="d-block">{{ $faq->question_ar }}</strong>
                    <span class="small text-body-secondary d-block" dir="ltr">{{ $faq->question_en }}</span>
                </div>
                <div class="text-nowrap">
                    <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editFaq{{ $faq->id }}"><i class="bi bi-pencil"></i></button>
                    <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" class="d-inline" onsubmit="return confirm('{{ __('ui.confirm_delete') }}')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editFaq{{ $faq->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <form method="POST" action="{{ route('admin.faqs.update', $faq) }}">
                    @csrf @method('PUT')
                    <div class="modal-header">
                        <h5 class="modal-title">{{ __('ui.edit') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">{{ __('ui.question') }} (AR) *</label>
                                <textarea name="question_ar" rows="2" class="form-control" required>{{ $faq->question_ar }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">{{ __('ui.question') }} (EN) *</label>
                                <textarea name="question_en" rows="2" class="form-control" dir="ltr" required>{{ $faq->question_en }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Answer (AR) *</label>
                                <textarea name="answer_ar" rows="3" class="form-control" required>{{ $faq->answer_ar }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Answer (EN) *</label>
                                <textarea name="answer_en" rows="3" class="form-control" dir="ltr" required>{{ $faq->answer_en }}</textarea>
                            </div>
                            <div class="col-md-3">
                                <label class="form-label">{{ __('ui.sort_order') }}</label>
                                <input type="number" name="sort_order" class="form-control" value="{{ $faq->sort_order }}">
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
@endforeach

<div class="modal fade" id="addFaqModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.faqs.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('ui.add') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('ui.question') }} (AR) *</label>
                            <textarea name="question_ar" rows="2" class="form-control" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('ui.question') }} (EN) *</label>
                            <textarea name="question_en" rows="2" class="form-control" dir="ltr" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Answer (AR) *</label>
                            <textarea name="answer_ar" rows="3" class="form-control" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Answer (EN) *</label>
                            <textarea name="answer_en" rows="3" class="form-control" dir="ltr" required></textarea>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">{{ __('ui.sort_order') }}</label>
                            <input type="number" name="sort_order" class="form-control" value="0">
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
@endsection
