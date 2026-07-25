<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">{{ __('ui.title_ar') }} *</label>
        <input type="text" name="title_ar" class="form-control" value="{{ $lesson?->title_ar }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('ui.title_en') }} *</label>
        <input type="text" name="title_en" class="form-control" dir="ltr" value="{{ $lesson?->title_en }}" required>
    </div>
    <div class="col-md-8">
        <label class="form-label">{{ __('ui.video_url') }}</label>
        <input type="url" name="video_url" class="form-control" dir="ltr" value="{{ $lesson?->video_url }}" placeholder="https://www.youtube.com/watch?v=...">
    </div>
    <div class="col-md-2">
        <label class="form-label">{{ __('ui.duration') }} ({{ __('ui.minutes') }})</label>
        <input type="number" name="duration_minutes" min="0" class="form-control" value="{{ $lesson?->duration_minutes ?? 0 }}">
    </div>
    <div class="col-md-2">
        <label class="form-label">{{ __('ui.sort_order') }}</label>
        <input type="number" name="sort_order" min="0" class="form-control" value="{{ $lesson?->sort_order ?? 0 }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('ui.description_ar') }}</label>
        <textarea name="content_ar" rows="3" class="form-control">{{ $lesson?->content_ar }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('ui.description_en') }}</label>
        <textarea name="content_en" rows="3" class="form-control" dir="ltr">{{ $lesson?->content_en }}</textarea>
    </div>
    <div class="col-12">
        <div class="form-check form-switch">
            <input type="checkbox" name="is_free_preview" value="1" id="fp{{ $lesson?->id ?? 'new' }}" class="form-check-input" @checked($lesson?->is_free_preview)>
            <label for="fp{{ $lesson?->id ?? 'new' }}" class="form-check-label">{{ __('ui.free_preview') }}</label>
        </div>
    </div>
</div>
