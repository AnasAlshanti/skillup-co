@extends('layouts.dashboard')

@section('title', __('ui.reviews_management'))

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-star me-2 text-primary"></i>{{ __('ui.reviews_management') }}</h3>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">{{ __('ui.student') }}</th>
                        <th>{{ __('ui.courses') }}</th>
                        <th>{{ __('ui.your_rating') }}</th>
                        <th>{{ __('ui.your_comment') }}</th>
                        <th>{{ __('ui.status') }}</th>
                        <th class="text-end pe-3">{{ __('ui.actions') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reviews as $review)
                        <tr>
                            <td class="ps-3">{{ $review->user?->name }}</td>
                            <td>{{ Str::limit($review->course?->title, 30) }}</td>
                            <td class="rating-stars text-nowrap">
                                @for ($i = 1; $i <= 5; $i++)<i class="bi bi-star{{ $i <= $review->rating ? '-fill' : '' }}"></i>@endfor
                            </td>
                            <td class="small">{{ Str::limit($review->comment, 60) }}</td>
                            <td>
                                <span class="badge {{ $review->is_approved ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ $review->is_approved ? __('ui.approved') : __('ui.pending') }}
                                </span>
                            </td>
                            <td class="text-end pe-3">
                                <form method="POST" action="{{ route('admin.reviews.approve', $review) }}" class="d-inline">
                                    @csrf
                                    <button class="btn btn-sm {{ $review->is_approved ? 'btn-outline-warning' : 'btn-outline-success' }}" title="{{ $review->is_approved ? __('ui.pending') : __('ui.approved') }}">
                                        <i class="bi bi-{{ $review->is_approved ? 'eye-slash' : 'check2' }}"></i>
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" class="d-inline" onsubmit="return confirm('{{ __('ui.confirm_delete') }}')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-body-secondary">—</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
<div class="mt-3 d-flex justify-content-center">{{ $reviews->links('pagination::bootstrap-5') }}</div>
@endsection
