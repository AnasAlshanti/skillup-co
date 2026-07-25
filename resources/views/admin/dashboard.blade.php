@extends('layouts.dashboard')

@section('title', __('ui.admin_panel'))

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-speedometer2 me-2 text-primary"></i>{{ __('ui.statistics') }}</h3>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl">
        <div class="card stat-card p-3" style="background: linear-gradient(135deg,#10493f,#186A60)">
            <div class="d-flex justify-content-between align-items-center">
                <div><div class="fs-3 fw-bold">{{ $stats['students'] }}</div><div class="small opacity-75">{{ __('ui.total_students') }}</div></div>
                <i class="bi bi-people"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl">
        <div class="card stat-card p-3" style="background: linear-gradient(135deg,#b8880f,#DFA92C)">
            <div class="d-flex justify-content-between align-items-center">
                <div><div class="fs-3 fw-bold">{{ $stats['courses'] }}</div><div class="small opacity-75">{{ __('ui.total_courses') }}</div></div>
                <i class="bi bi-collection-play"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl">
        <div class="card stat-card p-3" style="background: linear-gradient(135deg,#1d3557,#457b9d)">
            <div class="d-flex justify-content-between align-items-center">
                <div><div class="fs-3 fw-bold">{{ $stats['instructors'] }}</div><div class="small opacity-75">{{ __('ui.total_instructors') }}</div></div>
                <i class="bi bi-person-video3"></i>
            </div>
        </div>
    </div>
    <div class="col-6 col-xl">
        <div class="card stat-card p-3" style="background: linear-gradient(135deg,#7b2d8b,#b06ab3)">
            <div class="d-flex justify-content-between align-items-center">
                <div><div class="fs-3 fw-bold">{{ $stats['certificates'] }}</div><div class="small opacity-75">{{ __('ui.total_certificates') }}</div></div>
                <i class="bi bi-award"></i>
            </div>
        </div>
    </div>
    <div class="col-12 col-xl">
        <div class="card stat-card p-3" style="background: linear-gradient(135deg,#0f4c5c,#2a9d8f)">
            <div class="d-flex justify-content-between align-items-center">
                <div><div class="fs-3 fw-bold">${{ number_format($stats['revenue'], 0) }}</div><div class="small opacity-75">{{ __('ui.revenue') }}</div></div>
                <i class="bi bi-cash-stack"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent fw-bold">{{ __('ui.enrollments_chart') }}</div>
            <div class="card-body"><canvas id="enrollChart" height="110"></canvas></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent fw-bold">{{ __('ui.courses_by_category') }}</div>
            <div class="card-body"><canvas id="catChart" height="220"></canvas></div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent fw-bold">{{ __('ui.latest_students') }}</div>
            <div class="list-group list-group-flush">
                @foreach ($latestStudents as $u)
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <span class="instructor-initials" style="width:38px;height:38px;font-size:1rem;border-width:2px">{{ mb_substr($u->name, 0, 1) }}</span>
                            <div><strong class="d-block">{{ $u->name }}</strong><span class="small text-body-secondary">{{ $u->email }}</span></div>
                        </div>
                        <span class="small text-body-secondary">{{ $u->created_at->format('Y-m-d') }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent fw-bold">{{ __('ui.latest_messages') }}</div>
            <div class="list-group list-group-flush">
                @forelse ($latestMessages as $m)
                    <div class="list-group-item">
                        <div class="d-flex justify-content-between">
                            <strong>{{ $m->name }} @if(! $m->is_read)<span class="badge bg-danger ms-1">●</span>@endif</strong>
                            <span class="small text-body-secondary">{{ $m->created_at->diffForHumans() }}</span>
                        </div>
                        <span class="small text-body-secondary">{{ Str::limit($m->message, 90) }}</span>
                    </div>
                @empty
                    <div class="list-group-item text-center text-body-secondary py-3">—</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
    const months = @json($chartMonths);
    const enrollments = @json($chartEnrollments);
    const catLabels = @json($categoriesChart->map(fn ($c) => $c->name));
    const catCounts = @json($categoriesChart->pluck('courses_count'));

    new Chart(document.getElementById('enrollChart'), {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: '{{ __('ui.enrollments_chart') }}',
                data: enrollments,
                borderColor: '#186A60',
                backgroundColor: 'rgba(24,106,96,.12)',
                fill: true,
                tension: .35,
                borderWidth: 2,
                pointRadius: 4,
                pointBackgroundColor: '#DFA92C'
            }]
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
        }
    });

    new Chart(document.getElementById('catChart'), {
        type: 'doughnut',
        data: {
            labels: catLabels,
            datasets: [{
                data: catCounts,
                backgroundColor: ['#186A60','#DFA92C','#457b9d','#b06ab3','#e35d6a','#2a9d8f','#f4a261','#7209b7'],
                borderWidth: 2
            }]
        },
        options: { plugins: { legend: { position: 'bottom', labels: { boxWidth: 14 } } } }
    });
</script>
@endpush
