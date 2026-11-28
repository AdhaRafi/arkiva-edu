<?php

namespace App\Http\Controllers;

use App\Models\LearningLevel;
use App\Models\Lesson;
use App\Models\Question;
use App\Models\Topic;
use App\Support\AiMagazineCatalog;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class StudentCatalogController extends Controller
{
    public function home(): View
    {
        $levels = LearningLevel::published()
            ->withCount([
                'topics' => fn ($query) => $query->where('is_published', true),
            ])
            ->with([
                'topics' => fn ($query) => $query->published()->with([
                    'lessons' => fn ($lq) => $lq->published()->withCount('questions'),
                ]),
            ])
            ->get();

        $totalLessonsCount = Lesson::query()
            ->where('is_published', true)
            ->whereHas('topic', fn ($q) => $q->where('is_published', true)
                ->whereHas('learningLevel', fn ($lq) => $lq->where('is_published', true)))
            ->count();

        $totalQuestionsCount = Question::query()
            ->whereHas('lesson', fn ($lq) => $lq->where('is_published', true)
                ->whereHas('topic', fn ($tq) => $tq->where('is_published', true)
                    ->whereHas('learningLevel', fn ($lvq) => $lvq->where('is_published', true))))
            ->count();

        return view('student.home', [
            'levels' => $levels,
            'totalLessonsCount' => $totalLessonsCount,
            'totalQuestionsCount' => $totalQuestionsCount,
        ]);
    }

    public function level(LearningLevel $level): View
    {
        abort_unless($level->is_published, 404);

        $allLevels = LearningLevel::published()->get();

        $topics = $level->topics()
            ->published()
            ->with([
                'lessons' => fn ($query) => $query->published()->withCount('questions'),
            ])
            ->get();

        $completedLessonIds = LearningLevel::resolvedCompletedLessonIds(Auth::user());
        $stageAward = $level->awardProgress($completedLessonIds);

        return view('student.level', [
            'level' => $level,
            'allLevels' => $allLevels,
            'topics' => $topics,
            'completedLessonIds' => $completedLessonIds,
            'stageAward' => $stageAward,
        ]);
    }

    public function lesson(LearningLevel $level, Topic $topic, Lesson $lesson): View
    {
        abort_unless($level->is_published && $topic->is_published && $lesson->is_published, 404);

        $lesson->loadCount('questions');

        $nextLesson = $topic->lessons()
            ->published()
            ->where('sort_order', '>', $lesson->sort_order)
            ->first();

        return view('student.lesson', [
            'level' => $level,
            'topic' => $topic,
            'lesson' => $lesson,
            'nextLesson' => $nextLesson,
        ]);
    }

    public function magazine(?string $issueSlug = null): View
    {
        $issues = AiMagazineCatalog::all();

        if ($issueSlug !== null && ! isset($issues[$issueSlug])) {
            abort(404);
        }

        $currentIssue = AiMagazineCatalog::findOrDefault($issueSlug);

        return view('student.magazine', [
            'issues' => $issues,
            'currentIssue' => $currentIssue,
        ]);
    }
}
