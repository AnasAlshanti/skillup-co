@extends('layouts.dashboard')

@section('title', __('ui.my_profile'))

@section('sidebar')
    @include('student.partials.sidebar')
@endsection

@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-person me-2 text-primary"></i>{{ __('ui.my_profile') }}</h3>

<div class="card border-0 shadow-sm" style="max-width: 640px">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('student.profile.update') }}">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">{{ __('ui.your_name') }}</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('ui.email') }}</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label">{{ __('ui.your_phone') }}</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
            </div>
            <hr>
            <div class="mb-3">
                <label class="form-label">{{ __('ui.new_password_optional') }}</label>
                <input type="password" name="password" class="form-control">
            </div>
            <div class="mb-4">
                <label class="form-label">{{ __('ui.password_confirmation') }}</label>
                <input type="password" name="password_confirmation" class="form-control">
            </div>
            <button class="btn btn-primary px-4"><i class="bi bi-check2 me-1"></i>{{ __('ui.update_profile') }}</button>
        </form>
    </div>
</div>
@endsection
