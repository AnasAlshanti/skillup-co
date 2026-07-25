@extends('layouts.app')

@section('title', __('ui.reset_password'))

@section('content')
<section class="py-5">
    <div class="container">
        <div class="card auth-card border-0 shadow">
            <div class="card-body p-4 p-md-5">
                <h4 class="fw-bold text-center mb-4">{{ __('ui.reset_password') }}</h4>

                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    <input type="hidden" name="token" value="{{ $token }}">
                    <div class="mb-3">
                        <label class="form-label">{{ __('ui.email') }}</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email', $email) }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('ui.password') }}</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">{{ __('ui.password_confirmation') }}</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100">{{ __('ui.reset_password') }}</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
