@extends('layouts.dashboard')

@section('title', __('ui.site_settings'))

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@php $s = fn ($key, $default = '') => \App\Models\Setting::get($key, $default); @endphp

@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-gear me-2 text-primary"></i>{{ __('ui.site_settings') }}</h3>

<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-transparent fw-bold">{{ __('ui.academy_name_setting') }} / {{ __('ui.logo') }}</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('ui.name_ar') }}</label>
                            <input type="text" name="academy_name_ar" class="form-control" value="{{ $s('academy_name_ar') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('ui.name_en') }}</label>
                            <input type="text" name="academy_name_en" class="form-control" dir="ltr" value="{{ $s('academy_name_en') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tagline (AR)</label>
                            <input type="text" name="tagline_ar" class="form-control" value="{{ $s('tagline_ar') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tagline (EN)</label>
                            <input type="text" name="tagline_en" class="form-control" dir="ltr" value="{{ $s('tagline_en') }}">
                        </div>
                        <div class="col-md-8">
                            <label class="form-label">{{ __('ui.logo') }}</label>
                            <input type="file" name="logo" class="form-control" accept="image/*">
                        </div>
                        <div class="col-md-4 text-center">
                            <img src="{{ asset($s('logo', 'images/logo.svg')) }}" style="height:64px" alt="logo">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('ui.primary_color') }}</label>
                            <input type="color" name="primary_color" class="form-control form-control-color w-100" value="{{ $s('primary_color', '#186A60') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('ui.secondary_color') }}</label>
                            <input type="color" name="secondary_color" class="form-control form-control-color w-100" value="{{ $s('secondary_color', '#DFA92C') }}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent fw-bold">{{ __('ui.contact_info') }}</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">{{ __('ui.email') }}</label>
                            <input type="email" name="contact_email" class="form-control" dir="ltr" value="{{ $s('contact_email') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('ui.phone_whatsapp') }}</label>
                            <input type="text" name="contact_phone" class="form-control" dir="ltr" value="{{ $s('contact_phone') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('ui.address') }} (AR)</label>
                            <input type="text" name="contact_address_ar" class="form-control" value="{{ $s('contact_address_ar') }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">{{ __('ui.address') }} (EN)</label>
                            <input type="text" name="contact_address_en" class="form-control" dir="ltr" value="{{ $s('contact_address_en') }}">
                        </div>
                        @foreach (['facebook', 'instagram', 'youtube', 'whatsapp', 'telegram', 'linkedin'] as $social)
                            <div class="col-md-6">
                                <label class="form-label text-capitalize"><i class="bi bi-{{ $social }} me-1"></i>{{ $social }}</label>
                                <input type="url" name="{{ $social }}" class="form-control" dir="ltr" value="{{ $s($social) }}">
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent fw-bold">{{ __('ui.content_management') }} — {{ __('ui.about_section') }} / {{ __('ui.vision_section') }} / {{ __('ui.mission_section') }}</div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ __('ui.about_section') }} (AR)</label>
                        <textarea name="about_ar" rows="4" class="form-control">{{ $s('about_ar') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ __('ui.about_section') }} (EN)</label>
                        <textarea name="about_en" rows="4" class="form-control" dir="ltr">{{ $s('about_en') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ __('ui.vision_section') }} (AR)</label>
                        <textarea name="vision_ar" rows="3" class="form-control">{{ $s('vision_ar') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ __('ui.vision_section') }} (EN)</label>
                        <textarea name="vision_en" rows="3" class="form-control" dir="ltr">{{ $s('vision_en') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ __('ui.mission_section') }} (AR)</label>
                        <textarea name="mission_ar" rows="3" class="form-control">{{ $s('mission_ar') }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold">{{ __('ui.mission_section') }} (EN)</label>
                        <textarea name="mission_en" rows="3" class="form-control" dir="ltr">{{ $s('mission_en') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-transparent fw-bold"><i class="bi bi-award me-2"></i>{{ __('ui.certificate_signatures') }}</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">{{ __('ui.cert_brand') }}</label>
                            <input type="text" name="cert_brand" class="form-control" value="{{ $s('cert_brand', 'SkillUp') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('ui.cert_company_ar') }}</label>
                            <input type="text" name="cert_company_ar" class="form-control" value="{{ $s('cert_company_ar', 'شركة SKILLUP') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('ui.cert_company_en') }}</label>
                            <input type="text" name="cert_company_en" class="form-control" dir="ltr" value="{{ $s('cert_company_en', 'SkillUp Training & Development') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('ui.cert_tagline_en') }}</label>
                            <input type="text" name="cert_tagline_en" class="form-control" dir="ltr" value="{{ $s('cert_tagline_en', 'Training & Skills Development') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('ui.ceo_name') }}</label>
                            <input type="text" name="cert_ceo_name" class="form-control" value="{{ $s('cert_ceo_name', 'م. إبراهيم بدر') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('ui.ceo_title_ar') }}</label>
                            <input type="text" name="cert_ceo_title_ar" class="form-control" value="{{ $s('cert_ceo_title_ar', 'المدير التنفيذي') }}">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">{{ __('ui.ceo_title_en') }}</label>
                            <input type="text" name="cert_ceo_title_en" class="form-control" dir="ltr" value="{{ $s('cert_ceo_title_en', 'Chief Executive Officer') }}">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12">
            <button class="btn btn-primary px-5"><i class="bi bi-check2 me-1"></i>{{ __('ui.save') }}</button>
        </div>
    </div>
</form>
@endsection
