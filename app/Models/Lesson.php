<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'topic_id',
    'title',
    'slug',
    'difficulty',
    'summary',
    'content',
    'media_path',
    'sort_order',
    'is_published',
    'translations',
])]
class Lesson extends Model
{
    use HasTranslations;

    public const DIFFICULTY_OPTIONS = [
        'Beginner (A1)' => 'Beginner (CEFR A1)',
        'Elementary (A2)' => 'Elementary (CEFR A2)',
        'Intermediate (B1)' => 'Intermediate (CEFR B1)',
        'Upper Intermediate (B2)' => 'Upper Intermediate (CEFR B2)',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_published' => 'boolean',
            'translations' => 'array',
        ];
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class)->orderBy('sort_order');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order');
    }

    public function mediaUrl(): ?string
    {
        if (! $this->media_path) {
            return null;
        }

        return Storage::disk(config('filesystems.uploads_disk', 's3'))->url($this->media_path);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
