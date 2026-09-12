<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_published' => 'boolean',
        'price' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function instructor()
    {
        return $this->belongsTo(Instructor::class);
    }

    public function lessons()
    {
        return $this->hasMany(Lesson::class)->orderBy('sort_order');
    }

    public function enrollments()
    {
        return $this->hasMany(Enrollment::class);
    }

    public function students()
    {
        return $this->belongsToMany(User::class, 'enrollments')->withTimestamps();
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function quizzes()
    {
        return $this->hasMany(Quiz::class);
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function getTitleAttribute(): string
    {
        return app()->getLocale() === 'ar' ? $this->title_ar : $this->title_en;
    }

    public function getDescriptionAttribute(): ?string
    {
        return app()->getLocale() === 'ar' ? $this->description_ar : $this->description_en;
    }

    public function getRequirementsAttribute(): ?string
    {
        return app()->getLocale() === 'ar' ? $this->requirements_ar : $this->requirements_en;
    }

    public function getAvgRatingAttribute(): float
    {
        // Reuse already-loaded reviews rather than firing an AVG per course
        if ($this->relationLoaded('reviews')) {
            $approved = $this->reviews->where('is_approved', true);

            return $approved->isEmpty() ? 0.0 : round($approved->avg('rating'), 1);
        }

        return round($this->reviews()->where('is_approved', true)->avg('rating') ?? 0, 1);
    }

    public function getImageUrlAttribute(): string
    {
        return $this->image ? asset($this->image) : asset('images/course-placeholder.svg');
    }
}
