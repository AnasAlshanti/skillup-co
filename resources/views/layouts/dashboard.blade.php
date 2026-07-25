<!DOCTYPE html>
@php
    $isRtl = app()->getLocale() === 'ar';
    $academyName = \App\Models\Setting::get($isRtl ? 'academy_name_ar' : 'academy_name_en', 'SkillUp Academy');
    $logo = \App\Models\Setting::get('logo', 'images/logo.svg');
    $user = auth()->user();
@endphp
<html lang="{{ app()->getLocale() }}" dir="{{ $isRtl ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', __('ui.dashboard')) — {{ $academyName }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset($logo) }}">
    @if ($isRtl)
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    @endif
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800;900&display=swap" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand bg-body-tertiary shadow-sm px-3">
    <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('home') }}">
        <img src="{{ asset($logo) }}" alt="logo" style="height:38px">
        <span class="d-none d-md-inline">{{ $academyName }}</span>
    </a>
    <div class="ms-auto d-flex align-items-center gap-2">
        <button id="themeToggle" class="btn btn-outline-secondary btn-sm" type="button"><i class="bi bi-moon-stars"></i></button>
        <a class="btn btn-outline-secondary btn-sm" href="{{ route('lang.switch', $isRtl ? 'en' : 'ar') }}"><i class="bi bi-globe2"></i> {{ $isRtl ? 'EN' : 'عربي' }}</a>
        <a class="btn btn-outline-primary btn-sm" href="{{ route('home') }}"><i class="bi bi-house"></i> {{ __('ui.home') }}</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-outline-danger btn-sm"><i class="bi bi-box-arrow-right"></i></button>
        </form>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        <aside class="col-lg-2 col-md-3 dashboard-sidebar p-3">
            <div class="text-center text-white mb-4 mt-2">
                <span class="instructor-initials mx-auto mb-2" style="width:64px;height:64px;font-size:1.5rem">{{ mb_substr($user->name, 0, 1) }}</span>
                <div class="fw-bold">{{ $user->name }}</div>
                <span class="badge bg-gold text-dark mt-1">{{ __('ui.' . $user->role) }}</span>
            </div>
            <ul class="nav flex-column">
                @yield('sidebar')
            </ul>
        </aside>
        <main class="col-lg-10 col-md-9 p-4">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show alert-auto" role="alert">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
