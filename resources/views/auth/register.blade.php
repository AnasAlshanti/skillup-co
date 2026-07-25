@extends('layouts.app')

@section('title', __('ui.register'))

@section('content')
<section class="py-5">
    <div class="container">
        <div class="card auth-card border-0 shadow">
            <div class="card-body p-4 p-md-5">
                <div class="text-center mb-4">
                    <img src="{{ asset(\App\Models\Setting::get('logo', 'images/logo.svg')) }}" height="70" alt="logo">
                    <h3 class="fw-bold mt-3">{{ __('ui.create_account') }}</h3>
                </div>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0 small">
                            @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">{{ __('ui.your_name') }}</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('ui.email') }}</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('ui.your_phone') }}</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">{{ __('ui.password') }}</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label">{{ __('ui.password_confirmation') }}</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                    <button class="btn btn-primary w-100 btn-lg">{{ __('ui.register') }}</button>
                </form>

                <p class="text-center small mt-4 mb-0">
                    {{ __('ui.have_account') }} <a href="{{ route('login') }}" class="fw-bold">{{ __('ui.login') }}</a>
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
