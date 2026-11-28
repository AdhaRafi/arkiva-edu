<?php

namespace App\Livewire;

use App\Models\LearningLevel;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\QuizAttempt;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Locked;
use Livewire\Component;

class LessonExercise extends Component
{
    #[Locked]
    public int $lessonId;

    #[Locked]
    public string $levelSlug;

    #[Locked]
    public string $levelName;

    public int $currentIndex = 0;

    public ?string $selectedOption = null;

    public string $textAnswer = '';

    /** @var array<int|string, string> */
    public array $matchingAnswers = [];

    /** @var list<string> */
    public array $shuffledMeanings = [];

    public bool $checked = false;

    public bool $lastIsCorrect = false;

    public ?string $validationMessage = null;

    /** @var array<int, bool> */
    public array $results = [];

    public bool $finished = false;

    public bool $attemptSaved = false;

    public function mount(Lesson $lesson, string $levelSlug, string $levelName): void
    {
        $this->lessonId = $lesson->id;
        $this->levelSlug = $levelSlug;
        $this->levelName = $levelName;
        $this->prepareQuestionState();
    }

    /**
     * @return Collection<int, Question>
     */
    protected function loadQuestions(): Collection
    {
        return Question::query()
            ->where('lesson_id', $this->lessonId)
            ->with('options')
            ->orderBy('sort_order')
            ->get();
    }

    protected function prepareQuestionState(): void
    {
        $this->selectedOption = null;
        $this->textAnswer = '';
        $this->matchingAnswers = [];
        $this->shuffledMeanings = [];
        $this->checked = false;
        $this->lastIsCorrect = false;
        $this->validationMessage = null;

        $questions = $this->loadQuestions();
        $question = $questions[$this->currentIndex] ?? null;

        if ($question && $question->type === Question::TYPE_MATCHING) {
            $meanings = $question->options
                ->map(fn ($opt): string => $opt->t('match_text'))
                ->filter(fn (string $val): bool => filled($val))
                ->values()
                ->all();

            $shuffled = $meanings;
            shuffle($shuffled);
            if (count($shuffled) > 1 && $shuffled === $meanings) {
                $first = array_shift($shuffled);
                $shuffled[] = $first;
            }

            $this->shuffledMeanings = $shuffled;
            foreach ($question->options as $option) {
                $this->matchingAnswers[$option->id] = '';
            }
        }
    }

    public function submitAnswer(): void
    {
        $this->validationMessage = null;

        $questions = $this->loadQuestions();
        $question = $questions[$this->currentIndex] ?? null;

        if (! $question) {
            return;
        }

        if ($question->type === Question::TYPE_MULTIPLE_CHOICE && ($this->selectedOption === null || $this->selectedOption === '')) {
            $this->validationMessage = __('Please choose an answer option before checking.');

            return;
        }

        if ($question->type === Question::TYPE_FILL_BLANK && trim($this->textAnswer) === '') {
            $this->validationMessage = __('Please type your answer in the blank field first.');

            return;
        }

        if ($question->type === Question::TYPE_MATCHING) {
            foreach ($question->options as $option) {
                $chosen = trim((string) ($this->matchingAnswers[$option->id] ?? ''));
                if ($chosen === '') {
                    $this->validationMessage = __('Please match every English word with its meaning first.');

                    return;
                }
            }
        }

        $submission = match ($question->type) {
            Question::TYPE_MULTIPLE_CHOICE => $this->selectedOption,
            Question::TYPE_FILL_BLANK => $this->textAnswer,
            Question::TYPE_MATCHING => $this->matchingAnswers,
            default => null,
        };

        $isCorrect = $question->checkAnswer($submission);

        $this->lastIsCorrect = $isCorrect;
        $this->checked = true;
        $this->results[$question->id] = $isCorrect;
    }

    public function retryQuestion(): void
    {
        $this->prepareQuestionState();
    }

    public function nextQuestion(): void
    {
        $questions = $this->loadQuestions();

        if ($this->currentIndex + 1 < $questions->count()) {
            $this->currentIndex++;
            $this->prepareQuestionState();

            return;
        }

        $this->finishExercise();
    }

    public function finishExercise(): void
    {
        $questions = $this->loadQuestions();
        $total = $questions->count();
        $correct = count(array_filter($this->results));

        if ($total > 0) {
            $guestCompleted = array_map('intval', (array) session('guest_completed_lessons', []));
            if (! in_array($this->lessonId, $guestCompleted, true)) {
                $guestCompleted[] = $this->lessonId;
                session()->put('guest_completed_lessons', array_values($guestCompleted));
            }

            if (! $this->attemptSaved && Auth::check()) {
                QuizAttempt::create([
                    'user_id' => Auth::id(),
                    'lesson_id' => $this->lessonId,
                    'correct_count' => $correct,
                    'total_questions' => $total,
                    'completed_at' => now(),
                ]);
                $this->attemptSaved = true;
            }
        }

        $this->finished = true;
    }

    public function restartExercise(): void
    {
        $this->currentIndex = 0;
        $this->results = [];
        $this->finished = false;
        $this->attemptSaved = false;
        $this->prepareQuestionState();
    }

    public function render(): View
    {
        $questions = $this->loadQuestions();
        $currentQuestion = $questions[$this->currentIndex] ?? null;
        $totalQuestions = $questions->count();
        $correctCount = count(array_filter($this->results));
        $scorePercentage = $totalQuestions > 0 ? (int) round(($correctCount / $totalQuestions) * 100) : 0;

        $levelModel = null;
        $stageAward = null;
        if ($this->finished) {
            $levelModel = LearningLevel::query()->where('slug', $this->levelSlug)->first();
            if ($levelModel) {
                $stageAward = $levelModel->awardProgress(LearningLevel::resolvedCompletedLessonIds(Auth::user()));
            }
        }

        return view('livewire.lesson-exercise', [
            'questions' => $questions,
            'currentQuestion' => $currentQuestion,
            'totalQuestions' => $totalQuestions,
            'correctCount' => $correctCount,
            'scorePercentage' => $scorePercentage,
            'levelModel' => $levelModel,
            'stageAward' => $stageAward,
        ]);
    }
}
