<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['lesson_id', 'type', 'prompt', 'correct_answer', 'explanation', 'sort_order', 'translations'])]
class Question extends Model
{
    use HasTranslations;

    public const TYPE_MULTIPLE_CHOICE = 'multiple_choice';
    public const TYPE_FILL_BLANK = 'fill_blank';
    public const TYPE_MATCHING = 'matching';

    public const TYPE_OPTIONS = [
        self::TYPE_MULTIPLE_CHOICE => 'Multiple Choice',
        self::TYPE_FILL_BLANK => 'Fill in the Blank',
        self::TYPE_MATCHING => 'Word Matching',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'translations' => 'array',
        ];
    }

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(AnswerOption::class)->orderBy('sort_order');
    }

    public function typeLabel(): string
    {
        return __(self::TYPE_OPTIONS[$this->type] ?? $this->type);
    }

    public function checkAnswer(mixed $submission): bool
    {
        return match ($this->type) {
            self::TYPE_MULTIPLE_CHOICE => $this->checkMultipleChoice($submission),
            self::TYPE_FILL_BLANK => $this->checkFillBlank($submission),
            self::TYPE_MATCHING => $this->checkMatching($submission),
            default => false,
        };
    }

    public function expectedAnswerSummary(): string
    {
        if ($this->type === self::TYPE_MULTIPLE_CHOICE) {
            return (string) ($this->options->firstWhere('is_correct', true)?->option_text ?? '');
        }

        if ($this->type === self::TYPE_FILL_BLANK) {
            return str_replace('|', ' / ', (string) $this->correct_answer);
        }

        if ($this->type === self::TYPE_MATCHING) {
            return $this->options
                ->map(fn (AnswerOption $opt) => "{$opt->option_text} = {$opt->t('match_text')}")
                ->implode('; ');
        }

        return '';
    }

    private function checkMultipleChoice(mixed $submission): bool
    {
        if (! is_scalar($submission) || ! is_numeric((string) $submission)) {
            return false;
        }

        $option = $this->options->firstWhere('id', (int) $submission);

        return (bool) $option?->is_correct;
    }

    private function checkFillBlank(mixed $submission): bool
    {
        if (! is_string($submission) && ! is_numeric($submission)) {
            return false;
        }

        $normalizedInput = self::normalizeText((string) $submission);
        if ($normalizedInput === '') {
            return false;
        }

        $variants = array_filter(array_map(
            self::normalizeText(...),
            explode('|', (string) $this->correct_answer),
        ));

        return in_array($normalizedInput, $variants, true);
    }

    private function checkMatching(mixed $submission): bool
    {
        if (! is_array($submission) || $this->options->isEmpty()) {
            return false;
        }

        foreach ($this->options as $option) {
            $selected = $submission[$option->id] ?? $submission[(string) $option->id] ?? null;
            if (! is_string($selected)) {
                return false;
            }

            $normalizedSelected = self::normalizeText($selected);
            $validMatches = array_unique([
                self::normalizeText((string) $option->match_text),
                self::normalizeText($option->t('match_text')),
            ]);

            if (! in_array($normalizedSelected, $validMatches, true)) {
                return false;
            }
        }

        return true;
    }

    public static function normalizeText(string $value): string
    {
        $collapsed = preg_replace('/\s+/u', ' ', trim($value)) ?? '';
        $trimmedPunctuation = rtrim($collapsed, '.!?');

        return mb_strtolower(trim($trimmedPunctuation));
    }
}
