<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $guarded = [];

    protected $casts = ['completed_at' => 'datetime'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    /**
     * Load everything progressPercent() needs up front.
     *
     * Without this each row costs four queries (course, lesson count, lesson
     * ids, completion count), so a page listing 100 students fired ~400. Here
     * the completion count rides along as a correlated subquery and the lesson
     * count comes from withCount, leaving two queries for the whole page.
     */
    public function scopeWithProgress(Builder $query): Builder
    {
        return $query
            ->select('enrollments.*')
            ->addSelect(['completed_lessons_count' => LessonCompletion::query()
                ->selectRaw('COUNT(*)')
                ->join('lessons', 'lessons.id', '=', 'lesson_completions.lesson_id')
                ->whereColumn('lesson_completions.user_id', 'enrollments.user_id')
                ->whereColumn('lessons.course_id', 'enrollments.course_id'),
            ])
            ->with(['course' => fn ($q) => $q->withCount('lessons')]);
    }

    public function progressPercent(): int
    {
        $total = $this->course?->lessons_count ?? $this->course?->lessons()->count() ?? 0;

        if ($total < 1) {
            return 0;
        }

        $done = $this->completed_lessons_count ?? LessonCompletion::query()
            ->where('user_id', $this->user_id)
            ->whereIn('lesson_id', Lesson::where('course_id', $this->course_id)->select('id'))
            ->count();

        return (int) round(min($done, $total) / $total * 100);
    }
}
