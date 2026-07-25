@extends('layouts.dashboard')

@section('title', __('ui.contact_messages'))

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<h3 class="fw-bold mb-4"><i class="bi bi-envelope me-2 text-primary"></i>{{ __('ui.contact_messages') }}</h3>

@forelse ($messages as $message)
    <div class="card border-0 shadow-sm mb-3 {{ $message->is_read ? '' : 'border-start border-4 border-danger' }}">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <strong>{{ $message->name }}</strong>
                    @if (! $message->is_read)<span class="badge bg-danger ms-1">{{ __('ui.pending') }}</span>@endif
                    <div class="small text-body-secondary">
                        <i class="bi bi-envelope me-1"></i>{{ $message->email }}
                        @if ($message->phone) — <i class="bi bi-telephone me-1"></i><span dir="ltr">{{ $message->phone }}</span>@endif
                        — {{ $message->created_at->format('Y-m-d H:i') }}
                    </div>
                    @if ($message->subject)<div class="fw-bold mt-2">{{ $message->subject }}</div>@endif
                    <p class="mb-0 mt-1 lh-lg">{{ $message->message }}</p>
                </div>
                <div class="text-nowrap">
                    @if (! $message->is_read)
                        <form method="POST" action="{{ route('admin.messages.read', $message) }}" class="d-inline">
                            @csrf
                            <button class="btn btn-sm btn-outline-success" title="{{ __('ui.approved') }}"><i class="bi bi-check2"></i></button>
                        </form>
                    @endif
                    <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" class="d-inline" onsubmit="return confirm('{{ __('ui.confirm_delete') }}')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="text-center py-5 text-body-secondary"><i class="bi bi-inbox display-3"></i><p class="mt-3">—</p></div>
@endforelse

<div class="mt-3 d-flex justify-content-center">{{ $messages->links('pagination::bootstrap-5') }}</div>
@endsection
