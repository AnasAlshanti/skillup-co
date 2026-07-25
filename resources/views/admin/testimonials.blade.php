@extends('layouts.dashboard')

@section('title', __('ui.testimonials'))

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h3 class="fw-bold mb-0"><i class="bi bi-chat-quote me-2 text-primary"></i>{{ __('ui.testimonials') }}</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTestimonialModal"><i class="bi bi-plus-lg me-1"></i>{{ __('ui.add') }}</button>
</div>

<div class="row g-3">
    @foreach ($testimonials as $testimonial)
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100 testimonial-card">
                <div class="card-body">
                    <p class="small lh-lg">"{{ $testimonial->content_ar }}"</p>
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <strong class="d-block">{{ $testimonial->name_ar }}</strong>
                            <span class="small text-body-secondary">{{ $testimonial->role_ar }}</span>
                        </div>
                        <div class="text-nowrap">
                            <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editTestimonial{{ $testimonial->id }}"><i class="bi bi-pencil"></i></button>
                            <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" class="d-inline" onsubmit="return confirm('{{ __('ui.confirm_delete') }}')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="editTestimonial{{ $testimonial->id }}" tabindex="-1">
            <div class="modal-dialog modal-lg">
                <div class="modal-content">
                    <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}">
                        @csrf @method('PUT')
                        <div class="modal-header">
                            <h5 class="modal-title">{{ __('ui.edit') }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            @include('admin.partials.testimonial-fields', ['t' => $testimonial])
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-primary">{{ __('ui.save') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="modal fade" id="addTestimonialModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.testimonials.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('ui.add') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @include('admin.partials.testimonial-fields', ['t' => null])
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary">{{ __('ui.save') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
