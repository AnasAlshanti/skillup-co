@extends('layouts.app')

@section('title', __('ui.verify_title'))

@section('content')
<section class="py-5">
    <div class="container" style="max-width: 780px">
        <div class="text-center mb-4">
            <i class="bi bi-patch-check display-3 text-primary"></i>
            <h1 class="section-title mt-2">{{ __('ui.verify_title') }}</h1>
            <p class="text-body-secondary">{{ __('ui.verify_subtitle') }}</p>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body p-4">
                <form action="{{ route('verify.submit') }}" method="POST" class="row g-2 justify-content-center">
                    @csrf
                    <div class="col-md-7">
                        <input type="text" name="certificate_number" class="form-control form-control-lg text-center"
                               placeholder="SKU-2026-XXXXXXXX" dir="ltr" required
                               value="{{ old('certificate_number') }}">
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary btn-lg"><i class="bi bi-search me-1"></i>{{ __('ui.verify_now') }}</button>
                    </div>
                </form>
            </div>
        </div>

        @if ($searched)
            @if ($certificate && $certificate->status === 'valid')
                <div class="verify-badge-ok p-4 text-center mb-4">
                    <i class="bi bi-patch-check-fill fs-1"></i>
                    <h4 class="fw-bold mt-2 mb-0">{{ __('ui.certificate_valid') }}</h4>
                </div>
                <div class="card border-0 shadow">
                    <div class="card-body p-4">
                        <div class="row g-4 align-items-center">
                            <div class="col-md-8">
                                <table class="table table-borderless mb-0">
                                    <tr><th class="text-body-secondary">{{ __('ui.student_name') }}</th><td class="fw-bold">{{ $certificate->student_name }}</td></tr>
                                    <tr><th class="text-body-secondary">{{ __('ui.course_name') }}</th><td>{{ $certificate->course_name }}</td></tr>
                                    <tr><th class="text-body-secondary">{{ __('ui.certificate_number') }}</th><td dir="ltr">{{ $certificate->certificate_number }}</td></tr>
                                    <tr><th class="text-body-secondary">{{ __('ui.issue_date') }}</th><td>{{ $certificate->issue_date->format('Y-m-d') }}</td></tr>
                                    <tr><th class="text-body-secondary">{{ __('ui.instructor_name') }}</th><td>{{ $certificate->instructor_name ?: '—' }}</td></tr>
                                    <tr><th class="text-body-secondary">{{ __('ui.academy_name') }}</th><td>{{ \App\Models\Setting::get(app()->getLocale() === 'ar' ? 'academy_name_ar' : 'academy_name_en') }}</td></tr>
                                    <tr><th class="text-body-secondary">{{ __('ui.status') }}</th><td><span class="badge bg-success">{{ __('ui.valid') }}</span> <span class="badge bg-gold text-dark"><i class="bi bi-qr-code me-1"></i>{{ __('ui.verified_by_qr') }}</span></td></tr>
                                </table>
                            </div>
                            <div class="col-md-4 text-center">
                                @if ($certificate->qr_path)
                                    <img src="{{ asset($certificate->qr_path) }}" alt="QR" class="img-fluid" style="max-width: 170px">
                                    <div class="small text-body-secondary mt-2">{{ __('ui.scan_qr_hint') }}</div>
                                @endif
                                @if ($certificate->file_path)
                                    <a href="{{ asset($certificate->file_path) }}" target="_blank" class="btn btn-primary btn-sm mt-3">
                                        <i class="bi bi-download me-1"></i>{{ __('ui.download_certificate') }}
                                    </a>
                                @else
                                    <a href="{{ route('certificates.print', $certificate->certificate_number) }}" target="_blank" class="btn btn-outline-primary btn-sm mt-3">
                                        <i class="bi bi-printer me-1"></i>{{ __('ui.print_certificate') }}
                                    </a>
                                @endif
                            </div>
                        </div>

                        @if ($certificate->file_path && ! str_ends_with(strtolower($certificate->file_path), '.pdf'))
                            <hr>
                            <div class="text-center">
                                <img src="{{ asset($certificate->file_path) }}" alt="{{ $certificate->student_name }}" class="img-fluid rounded shadow-sm" style="max-height: 560px">
                            </div>
                        @endif
                    </div>
                </div>
            @elseif ($certificate && $certificate->status === 'revoked')
                <div class="verify-badge-fail p-4 text-center">
                    <i class="bi bi-x-octagon-fill fs-1"></i>
                    <h4 class="fw-bold mt-2 mb-0">{{ __('ui.certificate_revoked') }}</h4>
                </div>
            @else
                <div class="verify-badge-fail p-4 text-center">
                    <i class="bi bi-x-circle-fill fs-1"></i>
                    <h4 class="fw-bold mt-2 mb-0">{{ __('ui.certificate_not_found') }}</h4>
                </div>
            @endif
        @endif
    </div>
</section>
@endsection
