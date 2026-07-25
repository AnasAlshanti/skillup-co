@extends('layouts.dashboard')

@section('title', __('ui.my_students'))

@section('sidebar')
    @include('instructor.partials.sidebar')
@endsection

@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-people me-2 text-primary"></i>{{ __('ui.my_students') }}</h3>

@foreach ($courses as $course)
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-transparent fw-bold">{{ $course->title }} — {{ $course->enrollments->count() }} {{ __('ui.students_count') }}</div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-3">{{ __('ui.name') }}</th>
                            <th>{{ __('ui.email') }}</th>
                            <th>{{ __('ui.date') }}</th>
                            <th>{{ __('ui.progress') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($course->enrollments as $enrollment)
                            <tr>
                                <td class="ps-3">{{ $enrollment->user?->name }}</td>
                                <td>{{ $enrollment->user?->email }}</td>
                                <td>{{ $enrollment->created_at->format('Y-m-d') }}</td>
                                <td style="min-width:140px">
                                    @php $progress = $enrollment->progressPercent(); @endphp
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1"><div class="progress-bar" style="width: {{ $progress }}%"></div></div>
                                        <span class="small">{{ $progress }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center py-3 text-body-secondary">—</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endforeach
@endsection
