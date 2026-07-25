@extends('layouts.app')

@section('title', __('ui.login'))

@section('content')
<section class="py-5">
    <div class="container">
        <div class="card auth-card border-0 shadow">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <img src="{{ asset(\App\Models\Setting::get('logo', 'images/logo.svg')) }}" height="70" alt="logo">
                    <h3 class="fw-bold mt-3">{{ __('ui.welcome_back') }}</h3>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">{{ __('ui.email') }}</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('ui.password') }}</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input type="checkbox" name="remember" id="remember" class="form-check-input">
                            <label for="remember" class="form-check-label small">{{ __('ui.remember_me') }}</label>
                        </div>
                        <a href="{{ route('password.request') }}" class="small">{{ __('ui.forgot_password') }}</a>
                    </div>
                    <button class="btn btn-primary w-100 btn-lg">{{ __('ui.login') }}</button>
                </form>

                <p class="text-center small mt-4 mb-0">
                    {{ __('ui.no_account') }} <a href="{{ route('register') }}" class="fw-bold">{{ __('ui.register') }}</a>
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
