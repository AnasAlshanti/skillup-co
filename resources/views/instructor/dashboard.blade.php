@extends('layouts.dashboard')

@section('title', __('ui.dashboard'))

@section('sidebar')
    @include('instructor.partials.sidebar')
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h3 class="fw-bold mb-0"><i class="bi bi-speedometer2 me-2 text-primary"></i>{{ __('ui.dashboard') }}</h3>
    <a href="{{ route('instructor.courses.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>{{ __('ui.create_course') }}</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card stat-card p-3" style="background: linear-gradient(135deg,#10493f,#186A60)">
            <div class="d-flex justify-content-between align-items-center">
                <div><div class="fs-3 fw-bold">{{ $courses->count() }}</div><div class="small opacity-75">{{ __('ui.my_courses') }}</div></div>
                <i class="bi bi-collection-play"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-3" style="background: linear-gradient(135deg,#b8880f,#DFA92C)">
            <div class="d-flex justify-content-between align-items-center">
                <div><div class="fs-3 fw-bold">{{ $studentsCount }}</div><div class="small opacity-75">{{ __('ui.my_students') }}</div></div>
                <i class="bi bi-people"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card stat-card p-3" style="background: linear-gradient(135deg,#1d3557,#457b9d)">
            <div class="d-flex justify-content-between align-items-center">
                <div><div class="fs-3 fw-bold">{{ $courses->sum('lessons_count') }}</div><div class="small opacity-75">{{ __('ui.lessons') }}</div></div>
                <i class="bi bi-play-circle"></i>
            </div>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">{{ __('ui.courses') }}</th>
                        <th>{{ __('ui.lessons') }}</th>
                        <th>{{ __('ui.my_students') }}</th>
                        <th>{{ __('ui.status') }}</th>
                        <th class="text-end pe-3">{{ __('ui.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $course->image_url }}" style="width:52px;height:36px;object-fit:cover" class="rounded">
                                    <strong>{{ $course->title }}</strong>
                                </div>
                            </td>
                            <td>{{ $course->lessons_count }}</td>
                            <td>{{ $course->enrollments_count }}</td>
                            <td>
                                <span class="badge {{ $course->is_published ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $course->is_published ? __('ui.published') : __('ui.unpublished') }}
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <a href="{{ route('instructor.lessons', $course) }}" class="btn btn-sm btn-outline-primary" title="{{ __('ui.manage_lessons') }}"><i class="bi bi-collection-play"></i></a>
                                <a href="{{ route('instructor.courses.edit', $course) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('instructor.courses.destroy', $course) }}" class="d-inline" onsubmit="return confirm('{{ __('ui.confirm_delete') }}')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center py-4 text-body-secondary">—</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
