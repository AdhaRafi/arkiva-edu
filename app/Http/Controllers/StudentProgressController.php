<?php

namespace App\Http\Controllers;

use App\Models\LearningLevel;
use App\Models\Lesson;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class StudentProgressController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();

        $attempts = $user->quizAttempts()
            ->with('lesson.topic.learningLevel')
            ->latest('completed_at')
            ->limit(30)
            ->get();

        $completedLessonIds = LearningLevel::resolvedCompletedLessonIds($user);

        $totalPublishedLessons = Lesson::where('is_published', true)
            ->whereHas('topic', fn ($q) => $q->where('is_published', true)
                ->whereHas('learningLevel', fn ($lq) => $lq->where('is_published', true)))
            ->count();

        $levels = LearningLevel::published()->get();
        $levelAwards = $levels->mapWithKeys(fn (LearningLevel $lv): array => [
            $lv->id => $lv->awardProgress($completedLessonIds),
        ]);

        return view('student.progress', [
            'attempts' => $attempts,
            'completedLessonsCount' => count($completedLessonIds),
            'totalPublishedLessons' => $totalPublishedLessons,
            'levels' => $levels,
            'levelAwards' => $levelAwards,
        ]);
    }
}
