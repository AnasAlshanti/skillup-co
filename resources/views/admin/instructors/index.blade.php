@extends('layouts.dashboard')

@section('title', __('ui.instructors_management'))

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h3 class="fw-bold mb-0"><i class="bi bi-person-video3 me-2 text-primary"></i>{{ __('ui.instructors_management') }}</h3>
    <a href="{{ route('admin.instructors.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>{{ __('ui.add') }}</a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">{{ __('ui.name') }}</th>
                        <th>{{ __('ui.email') }}</th>
                        <th>{{ __('ui.courses') }}</th>
                        <th>{{ __('ui.featured') }}</th>
                        <th class="text-end pe-3">{{ __('ui.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($instructors as $instructor)
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="instructor-initials" style="width:40px;height:40px;font-size:1rem;border-width:2px">{{ mb_substr($instructor->name, 0, 1) }}</span>
                                    <div>
                                        <strong class="d-block">{{ $instructor->name }}</strong>
                                        <span class="small text-body-secondary">{{ $instructor->title }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $instructor->email }}</td>
                            <td>{{ $instructor->courses_count }}</td>
                            <td>
                                @if ($instructor->is_featured)<i class="bi bi-star-fill text-gold"></i>@else — @endif
                            </td>
                            <td class="text-end pe-3">
                                <a href="{{ route('admin.instructors.edit', $instructor) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.instructors.destroy', $instructor) }}" class="d-inline" onsubmit="return confirm('{{ __('ui.confirm_delete') }}')">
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
<div class="mt-3 d-flex justify-content-center">{{ $instructors->links('pagination::bootstrap-5') }}</div>
@endsection
