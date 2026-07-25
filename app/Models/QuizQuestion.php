<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizQuestion extends Model
{
    protected $guarded = [];

    protected $casts = [
        'options_ar' => 'array',
        'options_en' => 'array',
    ];

    public function quiz()
    {
        return $this->belongsTo(Quiz::class);
    }

    public function getQuestionAttribute(): string
    {
        return app()->getLocale() === 'ar' ? $this->question_ar : $this->question_en;
    }

    public function getOptionsAttribute(): array
    {
        return app()->getLocale() === 'ar' ? $this->options_ar : $this->options_en;
    }
}
