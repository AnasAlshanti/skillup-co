@extends('layouts.dashboard')

@section('title', $user ? __('ui.edit') : __('ui.add'))

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<h3 class="fw-bold mb-4">{{ $user ? __('ui.edit') : __('ui.add') }} — {{ __('ui.users_management') }}</h3>

<div class="card border-0 shadow-sm" style="max-width: 640px">
    <div class="card-body p-4">
        <form method="POST" action="{{ $user ? route('admin.users.update', $user) : route('admin.users.store') }}">
            @csrf
            @if ($user) @method('PUT') @endif

            <div class="mb-3">
                <label class="form-label">{{ __('ui.name') }} *</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user?->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('ui.email') }} *</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user?->email) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('ui.your_phone') }}</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user?->phone) }}">
            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('ui.role') }} *</label>
                <select name="role" class="form-select" required>
                    @foreach (['student', 'instructor', 'admin'] as $role)
                        <option value="{{ $role }}" @selected(old('role', $user?->role) === $role)>{{ __('ui.' . $role) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">{{ $user ? __('ui.new_password_optional') : __('ui.password') . ' *' }}</label>
                <input type="password" name="password" class="form-control" {{ $user ? '' : 'required' }}>
            </div>
            <div class="form-check form-switch mb-4">
                <input type="checkbox" name="is_active" value="1" id="is_active" class="form-check-input" @checked(old('is_active', $user?->is_active ?? true))>
                <label for="is_active" class="form-check-label">{{ __('ui.active') }}</label>
            </div>
            <button class="btn btn-primary px-4">{{ __('ui.save') }}</button>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">{{ __('ui.cancel') }}</a>
        </form>
    </div>
</div>
@endsection
