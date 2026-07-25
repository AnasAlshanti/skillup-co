@extends('layouts.dashboard')

@section('title', __('ui.courses_management'))

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h3 class="fw-bold mb-0"><i class="bi bi-collection-play me-2 text-primary"></i>{{ __('ui.courses_management') }}</h3>
    <a href="{{ route('admin.courses.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>{{ __('ui.add') }}</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('ui.search') }}...">
    </div>
    <div class="col-auto"><button class="btn btn-outline-primary"><i class="bi bi-search"></i></button></div>
</form>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">{{ __('ui.courses') }}</th>
                        <th>{{ __('ui.category') }}</th>
                        <th>{{ __('ui.instructor') }}</th>
                        <th>{{ __('ui.price') }}</th>
                        <th>{{ __('ui.students_count') }}</th>
                        <th>{{ __('ui.status') }}</th>
                        <th class="text-end pe-3">{{ __('ui.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($courses as $course)
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $course->image_url }}" style="width:52px;height:36px;object-fit:cover" class="rounded">
                                    <div>
                                        <strong class="d-block">{{ $course->title }}</strong>
                                        @if ($course->is_featured)<span class="badge bg-gold text-dark">{{ __('ui.featured') }}</span>@endif
                                    </div>
                                </div>
                            </td>
                            <td>{{ $course->category?->name }}</td>
                            <td>{{ $course->instructor?->name }}</td>
                            <td>{{ (float) $course->price === 0.0 ? __('ui.free') : '$' . number_format($course->price, 0) }}</td>
                            <td>{{ $course->enrollments_count }}</td>
                            <td>
                                <span class="badge {{ $course->is_published ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $course->is_published ? __('ui.published') : __('ui.unpublished') }}
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <a href="{{ route('courses.show', $course->slug) }}" target="_blank" class="btn btn-sm btn-outline-primary"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('admin.courses.edit', $course) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.courses.destroy', $course) }}" class="d-inline" onsubmit="return confirm('{{ __('ui.confirm_delete') }}')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $courses->links('pagination::bootstrap-5') }}</div>
@endsection
