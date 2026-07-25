<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">{{ __('ui.name_ar') }} *</label>
        <input type="text" name="name_ar" class="form-control" value="{{ $t?->name_ar }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('ui.name_en') }} *</label>
        <input type="text" name="name_en" class="form-control" dir="ltr" value="{{ $t?->name_en }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('ui.role') }} (AR)</label>
        <input type="text" name="role_ar" class="form-control" value="{{ $t?->role_ar }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('ui.role') }} (EN)</label>
        <input type="text" name="role_en" class="form-control" dir="ltr" value="{{ $t?->role_en }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('ui.message') }} (AR) *</label>
        <textarea name="content_ar" rows="3" class="form-control" required>{{ $t?->content_ar }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label">{{ __('ui.message') }} (EN) *</label>
        <textarea name="content_en" rows="3" class="form-control" dir="ltr" required>{{ $t?->content_en }}</textarea>
    </div>
    <div class="col-md-3">
        <label class="form-label">{{ __('ui.sort_order') }}</label>
        <input type="number" name="sort_order" class="form-control" value="{{ $t?->sort_order ?? 0 }}">
    </div>
</div>
