@extends('layouts.dashboard')

@section('title', __('ui.categories_management'))

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h3 class="fw-bold mb-0"><i class="bi bi-grid me-2 text-primary"></i>{{ __('ui.categories_management') }}</h3>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal"><i class="bi bi-plus-lg me-1"></i>{{ __('ui.add') }}</button>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">{{ __('ui.name_ar') }}</th>
                        <th>{{ __('ui.name_en') }}</th>
                        <th>{{ __('ui.courses') }}</th>
                        <th class="text-end pe-3">{{ __('ui.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $category)
                        <tr>
                            <td class="ps-3"><i class="bi {{ $category->icon }} text-primary me-2"></i>{{ $category->name_ar }}</td>
                            <td dir="ltr">{{ $category->name_en }}</td>
                            <td>{{ $category->courses_count }}</td>
                            <td class="text-end pe-3">
                                <button class="btn btn-sm btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#editCategory{{ $category->id }}"><i class="bi bi-pencil"></i></button>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline" onsubmit="return confirm('{{ __('ui.confirm_delete') }}')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editCategory{{ $category->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                                        @csrf @method('PUT')
                                        <div class="modal-header">
                                            <h5 class="modal-title">{{ __('ui.edit') }}</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">{{ __('ui.name_ar') }} *</label>
                                                <input type="text" name="name_ar" class="form-control" value="{{ $category->name_ar }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">{{ __('ui.name_en') }} *</label>
                                                <input type="text" name="name_en" class="form-control" dir="ltr" value="{{ $category->name_en }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Bootstrap Icon</label>
                                                <input type="text" name="icon" class="form-control" dir="ltr" value="{{ $category->icon }}" placeholder="bi-code-slash">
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
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="addCategoryModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">{{ __('ui.add') }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">{{ __('ui.name_ar') }} *</label>
                        <input type="text" name="name_ar" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('ui.name_en') }} *</label>
                        <input type="text" name="name_en" class="form-control" dir="ltr" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Bootstrap Icon</label>
                        <input type="text" name="icon" class="form-control" dir="ltr" placeholder="bi-code-slash">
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
