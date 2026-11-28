<x-layouts.student :title="__('My Progress')">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 pt-8 pb-10">
        <div class="rounded-3xl bg-[#5B32F0] text-white p-6 sm:p-8">
            <h1 class="font-display font-bold" style="font-size: clamp(1.6rem, 3vw, 2.25rem);">
                {{ auth()->user()->name }} · {{ __('Learning Progress') }}
            </h1>
            <p class="mt-1.5 text-sm sm:text-base text-white/90">
                {{ __('Completed lessons:') }} <strong>{{ $completedLessonsCount }}</strong> {{ __('of') }} <strong>{{ $totalPublishedLessons }}</strong> {{ __('published lessons.') }}
            </p>
        </div>

        @if(isset($levelAwards) && $levels->isNotEmpty())
            <section class="mt-6 space-y-4" aria-label="{{ __('Stage Awards & Certificates') }}">
                <h2 class="font-display text-lg sm:text-xl font-bold text-[#141418] dark:text-[#F5F5F7]">
                    {{ __('Stage Awards & Certificates') }}
                </h2>
                @foreach($levels as $stageLevel)
                    @if(isset($levelAwards[$stageLevel->id]))
                        <x-stage-award :level="$stageLevel" :award="$levelAwards[$stageLevel->id]" />
                    @endif
                @endforeach
            </section>
        @endif

        @if($attempts->isEmpty())
            <div role="status" class="mt-6 rounded-3xl bg-[#FAF5EC] dark:bg-[#1E1C28] p-6 sm:p-8">
                <h2 class="font-display text-lg sm:text-xl font-bold text-[#141418] dark:text-[#F5F5F7]">{{ __('No saved practice attempts yet') }}</h2>
                <p class="mt-1 text-sm text-[#52525B] dark:text-[#C4C2CE]">
                    {{ __('Pick a school stage below and finish a lesson quiz to record your first score here.') }}
                </p>
                <div class="mt-5 flex flex-wrap gap-2.5">
                    @foreach($levels as $level)
                        <a
                            href="{{ route('levels.show', $level) }}"
                            class="inline-flex items-center justify-center min-h-11 px-5 rounded-full bg-[#5B32F0] text-white text-sm font-semibold"
                        >
                            {{ __('Start') }} {{ $level->name }} {{ __('Lessons') }}
                        </a>
                    @endforeach
                </div>
            </div>
        @else
            <section class="mt-6 rounded-3xl bg-[#FAF7F0] dark:bg-[#1E1C28] overflow-hidden">
                <div class="px-6 py-4 border-b border-black/10 dark:border-white/10">
                    <h2 class="font-display text-lg sm:text-xl font-bold text-[#141418] dark:text-[#F5F5F7]">{{ __('Recent Practice Attempts') }}</h2>
                </div>

                <div class="divide-y divide-black/10 dark:divide-white/10">
                    @foreach($attempts as $attempt)
                        @php
                            $lesson = $attempt->lesson;
                            $topic = $lesson?->topic;
                            $level = $topic?->learningLevel;
                            $theme = $level?->visualTheme();
                            $pct = $attempt->scorePercentage();
                        @endphp
                        <div class="p-5 sm:px-6 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div>
                                <div class="flex flex-wrap items-center gap-2 text-xs font-semibold">
                                    @if($level && $theme)
                                        <span class="px-2.5 py-0.5 rounded-full {{ $theme['pill'] }}">
                                            {{ $level->name }}
                                        </span>
                                    @endif
                                    @if($lesson)
                                        <span class="text-[#52525B] dark:text-[#C4C2CE]">{{ __('Difficulty:') }} {{ $lesson->t('difficulty') }}</span>
                                    @endif
                                    <span class="text-[#52525B] dark:text-[#C4C2CE]">
                                        {{ $attempt->completed_at->format('d M Y, H:i') }}
                                    </span>
                                </div>

                                <p class="font-display mt-1 font-bold text-base sm:text-lg text-[#141418] dark:text-[#F5F5F7]">
                                    {{ $lesson ? $lesson->t('title') : __('Removed lesson') }}
                                </p>
                                <p class="text-sm text-[#52525B] dark:text-[#C4C2CE]">
                                    {{ __('Score:') }} <strong>{{ $attempt->correct_count }}/{{ $attempt->total_questions }}</strong> {{ __('correct') }} ({{ $pct }}%)
                                </p>
                            </div>

                            @if($lesson && $topic && $level && $lesson->is_published && $topic->is_published && $level->is_published)
                                <a
                                    href="{{ route('lessons.show', [$level, $topic, $lesson]) }}"
                                    class="inline-flex items-center justify-center min-h-11 px-5 rounded-full bg-white dark:bg-[#242130] border border-[#6D5CE7] text-sm font-semibold text-[#5B32F0] dark:text-[#DDD6FE]"
                                >
                                    {{ __('Practice Again') }}
                                </a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
</x-layouts.student>
