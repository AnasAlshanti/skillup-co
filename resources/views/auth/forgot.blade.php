@extends('layouts.app')

@section('title', __('ui.forgot_password'))

@section('content')
<section class="py-5">
    <div class="container">
        <div class="card auth-card border-0 shadow">
            <div class="card-body p-4 p-md-5">
                <h4 class="fw-bold text-center mb-4">{{ __('ui.reset_password') }}</h4>

                @if ($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">{{ __('ui.email') }}</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
                    </div>
                    <button class="btn btn-primary w-100">{{ __('ui.send_reset_link') }}</button>
                </form>

                <p class="text-center small mt-4 mb-0">
                    <a href="{{ route('login') }}">{{ __('ui.login') }}</a>
                </p>
            </div>
        </div>
    </div>
</section>
@endsection
