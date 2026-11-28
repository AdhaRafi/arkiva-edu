<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'lesson_id', 'correct_count', 'total_questions', 'completed_at'])]
class QuizAttempt extends Model
{
    protected function casts(): array
    {
        return [
            'correct_count' => 'integer',
            'total_questions' => 'integer',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function scorePercentage(): int
    {
        if ($this->total_questions <= 0) {
            return 0;
        }

        return (int) round(($this->correct_count / $this->total_questions) * 100);
    }
}
