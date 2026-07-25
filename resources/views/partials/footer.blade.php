@php
    $isRtl = app()->getLocale() === 'ar';
    $footAcademyName = \App\Models\Setting::get($isRtl ? 'academy_name_ar' : 'academy_name_en', 'SkillUp Academy');
    $s = fn ($key, $default = '') => \App\Models\Setting::get($key, $default);
@endphp
<footer class="site-footer pt-5 pb-3 mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h5 class="fw-bold text-white mb-3">{{ $footAcademyName }}</h5>
                <p class="small">{{ __('ui.footer_about') }}</p>
                <span class="badge bg-gold text-dark"><i class="bi bi-stars me-1"></i>{{ __('ui.initiative') }}</span>
            </div>
            <div class="col-lg-2 col-6">
                <h6 class="fw-bold text-white mb-3">{{ __('ui.quick_links') }}</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><a href="{{ route('home') }}">{{ __('ui.home') }}</a></li>
                    <li><a href="{{ route('courses.index') }}">{{ __('ui.courses') }}</a></li>
                    <li><a href="{{ route('verify.index') }}">{{ __('ui.verify_certificate') }}</a></li>
                    <li><a href="{{ route('register') }}">{{ __('ui.register') }}</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-6">
                <h6 class="fw-bold text-white mb-3">{{ __('ui.contact') }}</h6>
                <ul class="list-unstyled small d-grid gap-2">
                    <li><i class="bi bi-whatsapp me-1"></i> <span dir="ltr">{{ $s('contact_phone', '+970594148171') }}</span></li>
                    <li><i class="bi bi-envelope me-1"></i> {{ $s('contact_email', 'info@skillup.ps') }}</li>
                    <li><i class="bi bi-geo-alt me-1"></i> {{ $s($isRtl ? 'contact_address_ar' : 'contact_address_en') }}</li>
                </ul>
            </div>
            <div class="col-lg-3">
                <h6 class="fw-bold text-white mb-3">{{ __('ui.social_links') }}</h6>
                <div class="d-flex gap-2">
                    @if ($s('facebook'))<a class="social-icon" href="{{ $s('facebook') }}" target="_blank" rel="noopener"><i class="bi bi-facebook"></i></a>@endif
                    @if ($s('instagram'))<a class="social-icon" href="{{ $s('instagram') }}" target="_blank" rel="noopener"><i class="bi bi-instagram"></i></a>@endif
                    @if ($s('whatsapp'))<a class="social-icon" href="{{ $s('whatsapp') }}" target="_blank" rel="noopener"><i class="bi bi-whatsapp"></i></a>@endif
                    @if ($s('youtube'))<a class="social-icon" href="{{ $s('youtube') }}" target="_blank" rel="noopener"><i class="bi bi-youtube"></i></a>@endif
                    @if ($s('linkedin'))<a class="social-icon" href="{{ $s('linkedin') }}" target="_blank" rel="noopener"><i class="bi bi-linkedin"></i></a>@endif
                    @if ($s('telegram'))<a class="social-icon" href="{{ $s('telegram') }}" target="_blank" rel="noopener"><i class="bi bi-telegram"></i></a>@endif
                </div>
            </div>
        </div>
        <hr class="border-secondary my-4">
        <p class="text-center small mb-0">© {{ date('Y') }} {{ $footAcademyName }} — {{ __('ui.rights_reserved') }}</p>
    </div>
</footer>
