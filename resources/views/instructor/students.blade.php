@extends('layouts.dashboard')

@section('title', __('ui.my_students'))

@section('sidebar')
    @include('instructor.partials.sidebar')
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h3 class="fw-bold mb-0"><i class="bi bi-people me-2 text-primary"></i>{{ __('ui.my_students') }}</h3>
    <span class="badge bg-primary-subtle-brand text-primary fs-6">{{ $enrollments->total() }} {{ __('ui.students_count') }}</span>
</div>

@forelse ($grouped as $courseId => $rows)
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-transparent fw-bold">
            {{ $rows->first()->course?->title }} — {{ $rows->count() }} {{ __('ui.students_count') }}
        </div>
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
                        @foreach ($rows as $enrollment)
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
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@empty
    <div class="text-center py-5 text-body-secondary">
        <i class="bi bi-people display-3"></i>
        <p class="mt-3">—</p>
    </div>
@endforelse

<div class="mt-3 d-flex justify-content-center">{{ $enrollments->links('pagination::bootstrap-5') }}</div>
@endsection
