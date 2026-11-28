@php
    $theme = $level->visualTheme();
@endphp

<x-layouts.student :title="$level->name.' '.__('Lessons')">
    <section class="bg-[#FAF5EC] dark:bg-[#1A1822] pt-6 pb-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <nav aria-label="{{ __('Breadcrumb') }}" class="text-sm text-[#52525B] dark:text-[#C4C2CE] mb-4">
                <ol class="flex flex-wrap items-center gap-1.5 font-medium">
                    <li><a href="{{ route('home') }}" class="inline-flex items-center min-h-11 px-1 text-[#5B32F0] dark:text-[#A78BFA] hover:underline">{{ __('Home') }}</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="font-semibold text-[#141418] dark:text-[#F5F5F7]">{{ $level->name }} ({{ $level->t('stage_label') }})</li>
                </ol>
            </nav>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
                <div class="md:col-span-7">
                    <span class="inline-block px-3.5 py-1 rounded-full text-xs font-bold {{ $theme['pill'] }}">
                        {{ $level->name }} · {{ $level->t('stage_label') }}
                    </span>

                    <h1 class="font-display mt-3 font-bold text-[#141418] dark:text-[#F5F5F7] leading-tight" style="font-size: clamp(1.75rem, 3.5vw, 2.6rem);">
                        {{ $theme['headline'] }}
                    </h1>

                    @if($level->t('description'))
                        <p class="mt-2.5 text-sm sm:text-base text-[#52525B] dark:text-[#C4C2CE]">
                            {{ $level->t('description') }}
                        </p>
                    @endif

                    @if($allLevels->count() > 1)
                        <div class="mt-6 inline-flex flex-wrap items-center gap-1.5 p-1.5 rounded-full bg-[#F2E7D8] dark:bg-[#262331]" aria-label="{{ __('Switch school stage') }}">
                            @foreach($allLevels as $otherLevel)
                                <a
                                    href="{{ route('levels.show', $otherLevel) }}"
                                    class="inline-flex items-center justify-center min-h-11 px-4 rounded-full text-sm font-bold transition-colors {{ $otherLevel->id === $level->id ? 'bg-[#5B32F0] text-white shadow-sm' : 'text-[#141418] dark:text-[#F5F5F7] hover:bg-white/60' }}"
                                    @if($otherLevel->id === $level->id) aria-current="page" @endif
                                >
                                    {{ $otherLevel->name }} · {{ $otherLevel->t('stage_label') }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="md:col-span-5">
                    <div class="overflow-hidden rounded-3xl shadow-sm bg-white dark:bg-[#242130] p-2">
                        <img
                            src="{{ $theme['stage_art'] }}"
                            alt="{{ $level->name }} {{ __('stage illustration') }}"
                            width="800"
                            height="500"
                            class="w-full h-52 sm:h-60 rounded-2xl object-cover"
                        >
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="w-full overflow-hidden leading-none bg-white dark:bg-[#131218]" aria-hidden="true">
        <svg class="w-full h-5 sm:h-7 text-[#FAF5EC] dark:text-[#1A1822] block" viewBox="0 0 1440 48" preserveAspectRatio="none" fill="currentColor">
            <path d="M0,0 L1440,0 L1440,22 Q1410,48 1380,22 T1320,22 T1260,22 T1200,22 T1140,22 T1080,22 T1020,22 T960,22 T900,22 T840,22 T780,22 T720,22 T660,22 T600,22 T540,22 T480,22 T420,22 T360,22 T300,22 T240,22 T180,22 T120,22 T60,22 T0,22 Z" />
        </svg>
    </div>

    <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-8 pb-6 space-y-8">
        @if(isset($stageAward))
            <x-stage-award :level="$level" :award="$stageAward" />
        @endif

        @forelse($topics as $topic)
            <section class="rounded-3xl {{ $theme['pastel_card'] }} p-5 sm:p-8">
                <div class="pb-4 border-b border-black/10 dark:border-white/10">
                    <h2 class="font-display text-xl sm:text-2xl font-bold text-[#141418] dark:text-[#F5F5F7]">
                        {{ $topic->t('title') }}
                    </h2>
                    @if($topic->t('description'))
                        <p class="mt-1 text-sm text-[#52525B] dark:text-[#C4C2CE]">{{ $topic->t('description') }}</p>
                    @endif
                </div>

                @if($topic->lessons->isEmpty())
                    <p class="mt-4 text-sm text-[#52525B] dark:text-[#C4C2CE]">
                        {{ __('No published lessons in this topic yet. Please check another topic.') }}
                    </p>
                @else
                    <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        @foreach($topic->lessons as $lesson)
                            @php
                                $isDone = in_array($lesson->id, $completedLessonIds, true);
                            @endphp
                            <article class="flex flex-col justify-between rounded-2xl bg-white dark:bg-[#1E1C28] p-5 shadow-xs">
                                <div>
                                    <div class="flex flex-wrap items-center justify-between gap-2 text-xs font-semibold">
                                        <span class="px-2.5 py-1 rounded-full {{ $theme['pastel_badge'] }}">
                                            {{ __('Difficulty:') }} {{ $lesson->t('difficulty') }}
                                        </span>
                                        @if($isDone)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-[#EEF9EB] text-[#14532D] dark:bg-[#1F3A24] dark:text-[#BBF7D0] font-bold">
                                                <span aria-hidden="true">&#10003;</span> {{ __('Completed') }}
                                            </span>
                                        @else
                                            <span class="text-[#52525B] dark:text-[#C4C2CE]">{{ $lesson->questions_count }} {{ __('exercises') }}</span>
                                        @endif
                                    </div>

                                    <h3 class="font-display mt-3 text-lg font-bold text-[#141418] dark:text-[#F5F5F7]">
                                        {{ $lesson->t('title') }}
                                    </h3>
                                    @if($lesson->t('summary'))
                                        <p class="mt-1.5 text-sm text-[#52525B] dark:text-[#C4C2CE]">
                                            {{ $lesson->t('summary') }}
                                        </p>
                                    @endif
                                </div>

                                <div class="mt-5">
                                    <a
                                        href="{{ route('lessons.show', [$level, $topic, $lesson]) }}"
                                        class="inline-flex items-center justify-center w-full min-h-11 px-5 rounded-full bg-[#5B32F0] text-white dark:bg-[#A78BFA] dark:text-[#141418] text-sm font-semibold hover:opacity-95 transition-opacity"
                                    >
                                        {{ __('Open Lesson') }}
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </section>
        @empty
            <div role="status" class="rounded-3xl bg-[#FAF5EC] dark:bg-[#1E1C28] p-8 text-center">
                <h2 class="font-display text-xl font-bold text-[#141418] dark:text-[#F5F5F7]">
                    {{ __('No topics published for') }} {{ $level->name }}
                </h2>
                <p class="mt-1.5 text-sm text-[#52525B] dark:text-[#C4C2CE]">
                    {{ __('Lessons for this stage are being prepared. You can choose another stage on the home page.') }}
                </p>
                <div class="mt-5">
                    <a
                        href="{{ route('home') }}"
                        class="inline-flex items-center min-h-11 px-6 rounded-full bg-[#5B32F0] text-white text-sm font-semibold"
                    >
                        {{ __('Back to Stage Selection') }}
                    </a>
                </div>
            </div>
        @endforelse
    </div>
</x-layouts.student>
