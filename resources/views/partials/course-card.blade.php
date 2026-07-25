<div class="card course-card border-0 shadow-sm h-100">
    <img src="{{ $course->image_url }}" class="card-img-top" alt="{{ $course->title }}">
    <div class="card-body d-flex flex-column">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="badge rounded-pill bg-primary-subtle-brand text-primary">{{ $course->category?->name }}</span>
            @if ((float) $course->price === 0.0)
                <span class="badge bg-success">{{ __('ui.free') }}</span>
            @else
                <span class="fw-bold text-gold">${{ number_format($course->price, 0) }}</span>
            @endif
        </div>
        <h5 class="card-title fw-bold">{{ $course->title }}</h5>
        <p class="card-text small text-body-secondary flex-grow-1">{{ Str::limit($course->description, 95) }}</p>
        <div class="d-flex justify-content-between small text-body-secondary border-top pt-2 mb-3">
            <span><i class="bi bi-clock me-1"></i>{{ $course->duration_hours }} {{ __('ui.hours') }}</span>
            <span><i class="bi bi-bar-chart me-1"></i>{{ __('ui.level_' . $course->level) }}</span>
            <span><i class="bi bi-people me-1"></i>{{ $course->enrollments_count ?? $course->enrollments()->count() }}</span>
        </div>
        <a href="{{ route('courses.show', $course->slug) }}" class="btn btn-outline-primary w-100 mt-auto">{{ __('ui.view') }} <i class="bi bi-arrow-{{ app()->getLocale() === 'ar' ? 'left' : 'right' }}"></i></a>
    </div>
</div>
