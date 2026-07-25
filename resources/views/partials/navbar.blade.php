@php
    $isRtl = app()->getLocale() === 'ar';
    $navAcademyName = \App\Models\Setting::get($isRtl ? 'academy_name_ar' : 'academy_name_en', 'SkillUp Academy');
    $navLogo = \App\Models\Setting::get('logo', 'images/logo.svg');
@endphp
<nav class="navbar navbar-expand-lg bg-body-tertiary shadow-sm sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2 fw-bold" href="{{ route('home') }}">
            <img src="{{ asset($navLogo) }}" alt="{{ $navAcademyName }}">
            <span class="d-none d-sm-inline">{{ $navAcademyName }}</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">{{ __('ui.home') }}</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}">{{ __('ui.courses') }}</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#about">{{ __('ui.about') }}</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#instructors">{{ __('ui.instructors') }}</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('verify.*') ? 'active' : '' }}" href="{{ route('verify.index') }}">{{ __('ui.verify_certificate') }}</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}#contact">{{ __('ui.contact') }}</a></li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <button id="themeToggle" class="btn btn-outline-secondary btn-sm" type="button" title="{{ __('ui.dark_mode') }}">
                    <i class="bi bi-moon-stars"></i>
                </button>
                <a class="btn btn-outline-secondary btn-sm" href="{{ route('lang.switch', $isRtl ? 'en' : 'ar') }}">
                    <i class="bi bi-globe2"></i> {{ $isRtl ? 'EN' : 'عربي' }}
                </a>
                @auth
                    <div class="dropdown">
                        <button class="btn btn-primary btn-sm dropdown-toggle" data-bs-toggle="dropdown">
                            <i class="bi bi-person-circle"></i> {{ Str::limit(auth()->user()->name, 16) }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ auth()->user()->dashboardRoute() }}"><i class="bi bi-speedometer2 me-1"></i>{{ __('ui.dashboard') }}</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-1"></i>{{ __('ui.logout') }}</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a class="btn btn-outline-primary btn-sm" href="{{ route('login') }}">{{ __('ui.login') }}</a>
                    <a class="btn btn-primary btn-sm" href="{{ route('register') }}">{{ __('ui.register') }}</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
