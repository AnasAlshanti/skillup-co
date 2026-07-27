@extends('layouts.dashboard')

@section('title', $certificate ? __('ui.edit') : __('ui.generate_certificate'))

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<h3 class="fw-bold mb-4">{{ $certificate ? __('ui.edit') : __('ui.generate_certificate') }}</h3>

<div class="card border-0 shadow-sm" style="max-width: 760px">
    <div class="card-body p-4">
        @if ($certificate)
            <div class="alert alert-info d-flex justify-content-between align-items-center">
                <span>{{ __('ui.certificate_number') }}: <code dir="ltr">{{ $certificate->certificate_number }}</code></span>
                @if ($certificate->qr_path)
                    <img src="{{ asset($certificate->qr_path) }}" style="width:64px;height:64px" alt="QR">
                @endif
            </div>
        @endif

        <form method="POST" enctype="multipart/form-data" action="{{ $certificate ? route('admin.certificates.update', $certificate) : route('admin.certificates.store') }}">
            @csrf
            @if ($certificate) @method('PUT') @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">{{ __('ui.student') }} ({{ __('ui.users_management') }})</label>
                    <select name="user_id" class="form-select" id="studentSelect">
                        <option value="">—</option>
                        @foreach ($students as $s)
                            <option value="{{ $s->id }}" data-name="{{ $s->name }}" @selected(old('user_id', $certificate?->user_id) == $s->id)>{{ $s->name }} ({{ $s->email }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('ui.student_name') }} (AR) *</label>
                    <input type="text" name="student_name" id="studentName" class="form-control" value="{{ old('student_name', $certificate?->student_name) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('ui.student_name') }} (EN)</label>
                    <input type="text" name="student_name_en" class="form-control" dir="ltr" value="{{ old('student_name_en', $certificate?->student_name_en) }}" placeholder="Anas Mohammed Al Shanti">
                </div>
                <div class="col-md-6">
                    <label class="form-label">{{ __('ui.courses') }}</label>
                    <select name="course_id" class="form-select" id="courseSelect">
                        <option value="">—</option>
                        @foreach ($courses as $c)
                            <option value="{{ $c->id }}" data-name="{{ $c->title_ar }}" data-name-en="{{ $c->title_en }}" data-instructor="{{ $c->instructor?->name_ar }}" @selected(old('course_id', $certificate?->course_id) == $c->id)>{{ $c->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('ui.course_name') }} (AR) *</label>
                    <input type="text" name="course_name" id="courseName" class="form-control" value="{{ old('course_name', $certificate?->course_name) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('ui.course_name') }} (EN)</label>
                    <input type="text" name="course_name_en" id="courseNameEn" class="form-control" dir="ltr" value="{{ old('course_name_en', $certificate?->course_name_en) }}" placeholder="Java Programming Course">
                </div>
                <div class="col-md-4">
                    <label class="form-label">{{ __('ui.instructor_name') }}</label>
                    <input type="text" name="instructor_name" id="instructorName" class="form-control" value="{{ old('instructor_name', $certificate?->instructor_name) }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">{{ __('ui.training_hours') }}</label>
                    <input type="number" name="training_hours" min="0" class="form-control" value="{{ old('training_hours', $certificate?->training_hours) }}" placeholder="30">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('ui.start_date') }}</label>
                    <input type="date" name="start_date" class="form-control" value="{{ old('start_date', $certificate?->start_date?->format('Y-m-d')) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('ui.end_date') }}</label>
                    <input type="date" name="end_date" class="form-control" value="{{ old('end_date', $certificate?->end_date?->format('Y-m-d')) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('ui.issue_date') }} *</label>
                    <input type="date" name="issue_date" class="form-control" value="{{ old('issue_date', $certificate?->issue_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">{{ __('ui.status') }} *</label>
                    <select name="status" class="form-select" required>
                        <option value="valid" @selected(old('status', $certificate?->status) === 'valid')>{{ __('ui.valid') }}</option>
                        <option value="revoked" @selected(old('status', $certificate?->status) === 'revoked')>{{ __('ui.revoked') }}</option>
                    </select>
                </div>
                <div class="col-12">
                    <label class="form-label fw-bold"><i class="bi bi-layout-text-window me-1"></i>{{ __('ui.certificate_template') }}</label>
                    <div class="row g-3">
                        @php $currentShowQr = old('show_qr', $certificate?->show_qr ?? true); @endphp
                        <div class="col-md-6">
                            <input type="radio" class="btn-check" name="show_qr" id="qrOn" value="1" @checked($currentShowQr)>
                            <label class="btn btn-outline-primary w-100 text-start p-3" for="qrOn">
                                <i class="bi bi-qr-code fs-4 float-end"></i>
                                <strong class="d-block">{{ __('ui.template_with_qr') }}</strong>
                                <span class="small text-body-secondary">{{ __('ui.template_with_qr_hint') }}</span>
                            </label>
                        </div>
                        <div class="col-md-6">
                            <input type="radio" class="btn-check" name="show_qr" id="qrOff" value="0" @checked(! $currentShowQr)>
                            <label class="btn btn-outline-primary w-100 text-start p-3" for="qrOff">
                                <i class="bi bi-hash fs-4 float-end"></i>
                                <strong class="d-block">{{ __('ui.template_id_only') }}</strong>
                                <span class="small text-body-secondary">{{ __('ui.template_id_only_hint') }}</span>
                            </label>
                        </div>
                    </div>
                    @if ($certificate)
                        <div class="mt-2 d-flex gap-2">
                            <a href="{{ route('certificates.print', [$certificate->certificate_number, 'qr' => 1]) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye me-1"></i>{{ __('ui.preview') }}: QR
                            </a>
                            <a href="{{ route('certificates.print', [$certificate->certificate_number, 'qr' => 0]) }}" target="_blank" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-eye me-1"></i>{{ __('ui.preview') }}: ID
                            </a>
                        </div>
                    @endif
                </div>

                <div class="col-12">
                    <label class="form-label fw-bold"><i class="bi bi-file-earmark-arrow-up me-1"></i>{{ __('ui.certificate_file') }}</label>
                    <input type="file" name="file" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf">
                    <div class="form-text">{{ __('ui.certificate_file_hint') }}</div>
                    @if ($certificate?->file_path)
                        <div class="mt-2">
                            <a href="{{ asset($certificate->file_path) }}" target="_blank" class="btn btn-sm btn-outline-success">
                                <i class="bi bi-eye me-1"></i>{{ __('ui.view') }} — {{ basename($certificate->file_path) }}
                            </a>
                        </div>
                    @endif
                </div>
                <div class="col-12">
                    <button class="btn btn-primary px-4"><i class="bi bi-qr-code me-1"></i>{{ __('ui.save') }}</button>
                    <a href="{{ route('admin.certificates.index') }}" class="btn btn-outline-secondary">{{ __('ui.cancel') }}</a>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.getElementById('studentSelect')?.addEventListener('change', function () {
        const name = this.selectedOptions[0]?.dataset.name;
        if (name) document.getElementById('studentName').value = name;
    });
    document.getElementById('courseSelect')?.addEventListener('change', function () {
        const opt = this.selectedOptions[0];
        if (opt?.dataset.name) document.getElementById('courseName').value = opt.dataset.name;
        if (opt?.dataset.nameEn) document.getElementById('courseNameEn').value = opt.dataset.nameEn;
        if (opt?.dataset.instructor) document.getElementById('instructorName').value = opt.dataset.instructor;
    });
</script>
@endpush
