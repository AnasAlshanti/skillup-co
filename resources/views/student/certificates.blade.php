@extends('layouts.dashboard')

@section('title', __('ui.my_certificates'))

@section('sidebar')
    @include('student.partials.sidebar')
@endsection

@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-award me-2 text-primary"></i>{{ __('ui.my_certificates') }}</h3>

@if ($certificates->isEmpty())
    <div class="text-center py-5">
        <i class="bi bi-award display-3 text-body-secondary"></i>
        <p class="mt-3 text-body-secondary">{{ __('ui.no_certificates') }}</p>
    </div>
@else
    <div class="row g-4">
        @foreach ($certificates as $certificate)
            <div class="col-md-6 col-xl-4">
                <div class="card border-0 shadow-sm h-100 text-center">
                    <div class="card-body p-4">
                        <i class="bi bi-patch-check-fill display-4 text-gold"></i>
                        <h6 class="fw-bold mt-3">{{ $certificate->course_name }}</h6>
                        <div class="small text-body-secondary" dir="ltr">{{ $certificate->certificate_number }}</div>
                        <div class="small text-body-secondary">{{ $certificate->issue_date->format('Y-m-d') }}</div>
                        <div class="d-flex gap-2 justify-content-center mt-3">
                            @if ($certificate->file_path)
                                <a href="{{ asset($certificate->file_path) }}" target="_blank" class="btn btn-primary btn-sm" download>
                                    <i class="bi bi-download me-1"></i>{{ __('ui.download_certificate') }}
                                </a>
                            @else
                                <a href="{{ route('certificates.print', $certificate->certificate_number) }}" target="_blank" class="btn btn-primary btn-sm">
                                    <i class="bi bi-printer me-1"></i>{{ __('ui.print_certificate') }}
                                </a>
                            @endif
                            <a href="{{ route('verify.show', $certificate->certificate_number) }}" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-patch-check me-1"></i>{{ __('ui.verify_certificate') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection
