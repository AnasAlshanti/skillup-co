@extends('layouts.app')

@php
    $isRtl = app()->getLocale() === 'ar';
    $s = fn ($key, $default = '') => \App\Models\Setting::get($key, $default);
@endphp

@section('content')

{{-- Hero --}}
<section class="hero py-5">
    <div class="container position-relative py-5" style="z-index:1">
        <div class="row align-items-center g-5">
            <div class="col-lg-7 text-center text-lg-start">
                <span class="badge bg-gold text-dark mb-3 fs-6"><i class="bi bi-stars me-1"></i>{{ $s($isRtl ? 'tagline_ar' : 'tagline_en') }}</span>
                <h1 class="display-4 mb-3">{{ __('ui.hero_title') }}</h1>
                <p class="lead mb-4 opacity-75">{{ __('ui.hero_subtitle') }}</p>
                <div class="d-flex gap-3 justify-content-center justify-content-lg-start">
                    <a href="{{ route('courses.index') }}" class="btn btn-gold btn-lg px-4"><i class="bi bi-play-circle me-1"></i>{{ __('ui.browse_courses') }}</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg px-4">{{ __('ui.join_now') }}</a>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="row g-3 hero-stats text-center">
                    <div class="col-6"><div class="stat-box p-4"><div class="display-6 fw-bold">{{ $stats['students'] }}+</div><div class="small opacity-75">{{ __('ui.stats_students') }}</div></div></div>
                    <div class="col-6"><div class="stat-box p-4"><div class="display-6 fw-bold">{{ $stats['courses'] }}+</div><div class="small opacity-75">{{ __('ui.stats_courses') }}</div></div></div>
                    <div class="col-6"><div class="stat-box p-4"><div class="display-6 fw-bold">{{ $stats['instructors'] }}+</div><div class="small opacity-75">{{ __('ui.stats_instructors') }}</div></div></div>
                    <div class="col-6"><div class="stat-box p-4"><div class="display-6 fw-bold">{{ $stats['certificates'] }}+</div><div class="small opacity-75">{{ __('ui.stats_certificates') }}</div></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- About + Vision & Mission --}}
<section id="about" class="py-5">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="section-title">{{ __('ui.about_title') }}</h2>
        </div>
        <div class="row g-4 align-items-stretch">
            <div class="col-lg-6" data-animate>
                <p class="fs-5 lh-lg">{{ $s($isRtl ? 'about_ar' : 'about_en') }}</p>
                <div class="row g-3 mt-2">
                    <div class="col-6">
                        <div class="d-flex gap-2 align-items-start">
                            <i class="bi bi-lightbulb fs-4 text-gold"></i>
                            <div><strong>{{ __('ui.value_belief') }}</strong><div class="small text-body-secondary">{{ __('ui.value_belief_text') }}</div></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex gap-2 align-items-start">
                            <i class="bi bi-people fs-4 text-gold"></i>
                            <div><strong>{{ __('ui.value_team') }}</strong><div class="small text-body-secondary">{{ __('ui.value_team_text') }}</div></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex gap-2 align-items-start">
                            <i class="bi bi-flower1 fs-4 text-gold"></i>
                            <div><strong>{{ __('ui.value_env') }}</strong><div class="small text-body-secondary">{{ __('ui.value_env_text') }}</div></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="d-flex gap-2 align-items-start">
                            <i class="bi bi-rocket-takeoff fs-4 text-gold"></i>
                            <div><strong>{{ __('ui.value_impact') }}</strong><div class="small text-body-secondary">{{ __('ui.value_impact_text') }}</div></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="d-grid gap-3 h-100">
                    <div class="card border-0 shadow-sm bg-primary-subtle-brand" data-animate>
                        <div class="card-body p-4">
                            <h5 class="fw-bold text-primary"><i class="bi bi-eye me-2"></i>{{ __('ui.vision') }}</h5>
                            <p class="mb-0 lh-lg">{{ $s($isRtl ? 'vision_ar' : 'vision_en') }}</p>
                        </div>
                    </div>
                    <div class="card border-0 shadow-sm bg-primary-subtle-brand" data-animate>
                        <div class="card-body p-4">
                            <h5 class="fw-bold text-primary"><i class="bi bi-send me-2"></i>{{ __('ui.mission') }}</h5>
                            <p class="mb-0 lh-lg">{{ $s($isRtl ? 'mission_ar' : 'mission_en') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Featured courses --}}
<section class="py-5 bg-body-tertiary">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="section-title">{{ __('ui.featured_courses') }}</h2>
        </div>
        <div class="row g-4">
            @foreach ($featuredCourses as $course)
                <div class="col-md-6 col-lg-4" data-animate>
                    @include('partials.course-card', ['course' => $course])
                </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('courses.index') }}" class="btn btn-outline-primary px-4">{{ __('ui.view_all') }} <i class="bi bi-arrow-{{ $isRtl ? 'left' : 'right' }}"></i></a>
        </div>
    </div>
</section>

{{-- Categories --}}
<section class="py-5">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="section-title">{{ __('ui.categories') }}</h2>
            <p class="text-body-secondary">{{ __('ui.categories_subtitle') }}</p>
        </div>
        <div class="row g-4">
            @foreach ($categories as $category)
                <div class="col-6 col-md-4 col-lg-3" data-animate>
                    <a href="{{ route('courses.index', ['category' => $category->slug]) }}" class="text-decoration-none">
                        <div class="card category-card h-100 text-center p-3">
                            <div class="cat-icon mx-auto mb-3"><i class="bi {{ $category->icon }}"></i></div>
                            <h6 class="fw-bold mb-1 text-body">{{ $category->name }}</h6>
                            <span class="small text-body-secondary">{{ $category->courses_count }} {{ __('ui.courses') }}</span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Instructors --}}
<section id="instructors" class="py-5 bg-body-tertiary">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="section-title">{{ __('ui.instructors_title') }}</h2>
            <p class="text-body-secondary">{{ __('ui.instructors_subtitle') }}</p>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach ($instructors as $instructor)
                <div class="col-6 col-md-3 text-center" data-animate>
                    <div class="card border-0 shadow-sm h-100 p-4 instructor-card">
                        @if ($instructor->image)
                            <img src="{{ asset($instructor->image) }}" alt="{{ $instructor->name }}" class="mx-auto mb-3">
                        @else
                            <span class="instructor-initials mx-auto mb-3">{{ mb_substr($instructor->name, 0, 1) }}</span>
                        @endif
                        <h6 class="fw-bold mb-1">{{ $instructor->name }}</h6>
                        <div class="small text-primary">{{ $instructor->title }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Testimonials --}}
<section class="py-5">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="section-title">{{ __('ui.testimonials_title') }}</h2>
            <p class="text-body-secondary">{{ __('ui.testimonials_subtitle') }}</p>
        </div>
        <div class="row g-4">
            @foreach ($testimonials as $testimonial)
                <div class="col-md-4" data-animate>
                    <div class="card testimonial-card border-0 shadow-sm h-100">
                        <div class="card-body p-4">
                            <div class="rating-stars mb-2">
                                @for ($i = 0; $i < 5; $i++)<i class="bi bi-star-fill"></i>@endfor
                            </div>
                            <p class="lh-lg">"{{ $testimonial->content }}"</p>
                            <div class="d-flex align-items-center gap-2 mt-3">
                                <span class="instructor-initials" style="width:44px;height:44px;font-size:1rem;border-width:2px">{{ mb_substr($testimonial->name, 0, 1) }}</span>
                                <div>
                                    <strong class="d-block">{{ $testimonial->name }}</strong>
                                    <span class="small text-body-secondary">{{ $testimonial->role }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Certificate verification CTA --}}
<section class="stats-band py-5">
    <div class="container py-3 text-center">
        <i class="bi bi-patch-check display-4 text-gold"></i>
        <h2 class="fw-bold mt-3">{{ __('ui.verify_title') }}</h2>
        <p class="opacity-75 mb-4">{{ __('ui.verify_subtitle') }}</p>
        <form action="{{ route('verify.submit') }}" method="POST" class="row justify-content-center g-2">
            @csrf
            <div class="col-md-5 col-10">
                <input type="text" name="certificate_number" class="form-control form-control-lg" placeholder="SKU-2026-XXXXXXXX" required>
            </div>
            <div class="col-auto">
                <button class="btn btn-gold btn-lg"><i class="bi bi-search me-1"></i>{{ __('ui.verify_now') }}</button>
            </div>
        </form>
    </div>
</section>

{{-- FAQ --}}
<section class="py-5">
    <div class="container py-4" style="max-width: 860px">
        <div class="text-center mb-5">
            <h2 class="section-title">{{ __('ui.faq_title') }}</h2>
            <p class="text-body-secondary">{{ __('ui.faq_subtitle') }}</p>
        </div>
        <div class="accordion" id="faqAccordion">
            @foreach ($faqs as $faq)
                <div class="accordion-item">
                    <h2 class="accordion-header">
                        <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#faq{{ $faq->id }}">
                            {{ $faq->question }}
                        </button>
                    </h2>
                    <div id="faq{{ $faq->id }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#faqAccordion">
                        <div class="accordion-body lh-lg">{{ $faq->answer }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Contact --}}
<section id="contact" class="py-5 bg-body-tertiary">
    <div class="container py-4">
        <div class="text-center mb-5">
            <h2 class="section-title">{{ __('ui.contact_title') }}</h2>
            <p class="text-body-secondary">{{ __('ui.contact_subtitle') }}</p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form action="{{ route('contact.store') }}" method="POST">
                            @csrf
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('ui.your_name') }} *</label>
                                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" required>
                                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('ui.your_email') }} *</label>
                                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('ui.your_phone') }}</label>
                                    <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">{{ __('ui.subject') }}</label>
                                    <input type="text" name="subject" class="form-control" value="{{ old('subject') }}">
                                </div>
                                <div class="col-12">
                                    <label class="form-label">{{ __('ui.message') }} *</label>
                                    <textarea name="message" rows="4" class="form-control @error('message') is-invalid @enderror" required>{{ old('message') }}</textarea>
                                    @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12 text-center">
                                    <button class="btn btn-primary px-5"><i class="bi bi-send me-1"></i>{{ __('ui.send_message') }}</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm h-100 bg-primary-subtle-brand">
                    <div class="card-body p-4 d-grid gap-3 align-content-center">
                        <div class="d-flex gap-3 align-items-center">
                            <i class="bi bi-whatsapp fs-3 text-primary"></i>
                            <div><strong class="d-block">{{ __('ui.phone_whatsapp') }}</strong><span dir="ltr">{{ $s('contact_phone') }}</span></div>
                        </div>
                        <div class="d-flex gap-3 align-items-center">
                            <i class="bi bi-envelope fs-3 text-primary"></i>
                            <div><strong class="d-block">{{ __('ui.email') }}</strong>{{ $s('contact_email') }}</div>
                        </div>
                        <div class="d-flex gap-3 align-items-center">
                            <i class="bi bi-geo-alt fs-3 text-primary"></i>
                            <div><strong class="d-block">{{ __('ui.address') }}</strong>{{ $s($isRtl ? 'contact_address_ar' : 'contact_address_en') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
