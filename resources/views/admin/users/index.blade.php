@extends('layouts.dashboard')

@section('title', __('ui.users_management'))

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h3 class="fw-bold mb-0"><i class="bi bi-people me-2 text-primary"></i>{{ __('ui.users_management') }}</h3>
    <a href="{{ route('admin.users.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>{{ __('ui.add') }}</a>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('ui.search') }}...">
    </div>
    <div class="col-md-3">
        <select name="role" class="form-select">
            <option value="">{{ __('ui.role') }}</option>
            @foreach (['admin', 'instructor', 'student'] as $role)
                <option value="{{ $role }}" @selected(request('role') === $role)>{{ __('ui.' . $role) }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto"><button class="btn btn-outline-primary"><i class="bi bi-search"></i></button></div>
</form>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">{{ __('ui.name') }}</th>
                        <th>{{ __('ui.email') }}</th>
                        <th>{{ __('ui.role') }}</th>
                        <th>{{ __('ui.status') }}</th>
                        <th>{{ __('ui.date') }}</th>
                        <th class="text-end pe-3">{{ __('ui.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($users as $user)
                        <tr>
                            <td class="ps-3 fw-bold">{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>
                                <span class="badge {{ $user->role === 'admin' ? 'bg-danger' : ($user->role === 'instructor' ? 'bg-gold text-dark' : 'bg-primary') }}">
                                    {{ __('ui.' . $user->role) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge {{ $user->is_active ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $user->is_active ? __('ui.active') : __('ui.inactive') }}
                                </span>
                            </td>
                            <td class="small text-body-secondary">{{ $user->created_at->format('Y-m-d') }}</td>
                            <td class="text-end pe-3">
                                <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                @if ($user->id !== auth()->id())
                                    <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="d-inline" onsubmit="return confirm('{{ __('ui.confirm_delete') }}')">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $users->links('pagination::bootstrap-5') }}</div>
@endsection
