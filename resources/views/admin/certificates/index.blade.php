@extends('layouts.dashboard')

@section('title', __('ui.certificates_management'))

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
    <h3 class="fw-bold mb-0"><i class="bi bi-award me-2 text-primary"></i>{{ __('ui.certificates_management') }}</h3>
    <div class="d-flex gap-2">
        <button id="btnExport" class="btn btn-outline-primary" disabled>
            <i class="bi bi-download me-1"></i>{{ __('ui.export_selected') }} (<span id="selCount">0</span>)
        </button>
        <a href="{{ route('admin.certificates.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>{{ __('ui.generate_certificate') }}</a>
    </div>
</div>

<form method="GET" class="row g-2 mb-3">
    <div class="col-md-4">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('ui.search') }}...">
    </div>
    <div class="col-auto"><button class="btn btn-outline-primary"><i class="bi bi-search"></i></button></div>
</form>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3" style="width:38px">
                            <input type="checkbox" class="form-check-input" id="checkAll" title="{{ __('ui.select_all') }}">
                        </th>
                        <th>{{ __('ui.certificate_number') }}</th>
                        <th>{{ __('ui.student_name') }}</th>
                        <th>{{ __('ui.course_name') }}</th>
                        <th>{{ __('ui.issue_date') }}</th>
                        <th>QR</th>
                        <th>{{ __('ui.status') }}</th>
                        <th class="text-end pe-3">{{ __('ui.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($certificates as $certificate)
                        <tr>
                            <td class="ps-3">
                                <input type="checkbox" class="form-check-input cert-check" value="{{ $certificate->id }}">
                            </td>
                            <td dir="ltr"><code>{{ $certificate->certificate_number }}</code></td>
                            <td class="fw-bold">{{ $certificate->student_name }}</td>
                            <td>{{ Str::limit($certificate->course_name, 35) }}</td>
                            <td class="small">{{ $certificate->issue_date->format('Y-m-d') }}</td>
                            <td>
                                @if (! $certificate->show_qr)
                                    <span class="badge bg-secondary-subtle text-body-secondary" title="{{ __('ui.template_id_only') }}">
                                        <i class="bi bi-hash"></i> ID
                                    </span>
                                @elseif ($certificate->qr_path)
                                    <img src="{{ asset($certificate->qr_path) }}" style="width:38px;height:38px" alt="QR">
                                @else
                                    <form method="POST" action="{{ route('admin.certificates.qr', $certificate) }}" class="d-inline">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-secondary" title="{{ __('ui.regenerate_qr') }}"><i class="bi bi-qr-code"></i></button>
                                    </form>
                                @endif
                            </td>
                            <td>
                                <span class="badge {{ $certificate->status === 'valid' ? 'bg-success' : 'bg-danger' }}">
                                    {{ __('ui.' . $certificate->status) }}
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                @if ($certificate->file_path)
                                    <a href="{{ asset($certificate->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary" title="{{ __('ui.download_certificate') }}"><i class="bi bi-file-earmark-check"></i></a>
                                @else
                                    <a href="{{ route('certificates.print', $certificate->certificate_number) }}" target="_blank" class="btn btn-sm btn-outline-primary" title="{{ __('ui.print_certificate') }}"><i class="bi bi-printer"></i></a>
                                @endif
                                <a href="{{ route('verify.show', $certificate->certificate_number) }}" target="_blank" class="btn btn-sm btn-outline-success" title="{{ __('ui.verify_certificate') }}"><i class="bi bi-patch-check"></i></a>
                                <a href="{{ route('admin.certificates.edit', $certificate) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-pencil"></i></a>
                                <form method="POST" action="{{ route('admin.certificates.destroy', $certificate) }}" class="d-inline" onsubmit="return confirm('{{ __('ui.confirm_delete') }}')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $certificates->links('pagination::bootstrap-5') }}</div>
@endsection

@push('scripts')
<script>
    const checkAll = document.getElementById('checkAll');
    const boxes = () => Array.from(document.querySelectorAll('.cert-check'));
    const btnExport = document.getElementById('btnExport');
    const selCount = document.getElementById('selCount');

    function refresh() {
        const selected = boxes().filter(b => b.checked);
        selCount.textContent = selected.length;
        btnExport.disabled = selected.length === 0;
        checkAll.checked = selected.length > 0 && selected.length === boxes().length;
    }

    checkAll.addEventListener('change', function () {
        boxes().forEach(b => b.checked = this.checked);
        refresh();
    });
    boxes().forEach(b => b.addEventListener('change', refresh));

    btnExport.addEventListener('click', function () {
        const ids = boxes().filter(b => b.checked).map(b => b.value);
        if (!ids.length) return;
        window.open('{{ route('admin.certificates.export') }}?ids=' + ids.join(','), '_blank');
    });

    refresh();
</script>
@endpush
