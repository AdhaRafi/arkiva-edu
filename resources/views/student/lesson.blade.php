@php
    $theme = $level->visualTheme();
@endphp

<x-layouts.student :title="$lesson->t('title')">
    <div class="bg-[#FAF5EC] dark:bg-[#1A1822] pt-5 pb-8">
        <div class="max-w-3xl mx-auto px-4 sm:px-6">
            <nav aria-label="{{ __('Breadcrumb') }}" class="text-sm text-[#52525B] dark:text-[#C4C2CE] mb-3">
                <ol class="flex flex-wrap items-center gap-1.5 font-medium">
                    <li><a href="{{ route('home') }}" class="inline-flex items-center min-h-11 px-1 text-[#5B32F0] dark:text-[#A78BFA] hover:underline">{{ __('Home') }}</a></li>
                    <li aria-hidden="true">/</li>
                    <li><a href="{{ route('levels.show', $level) }}" class="inline-flex items-center min-h-11 px-1 text-[#5B32F0] dark:text-[#A78BFA] hover:underline">{{ $level->name }}</a></li>
                    <li aria-hidden="true">/</li>
                    <li class="font-semibold text-[#141418] dark:text-[#F5F5F7]">{{ $topic->t('title') }}</li>
                </ol>
            </nav>

            <div class="flex flex-wrap items-center gap-2 text-xs font-bold">
                <span class="px-3 py-1 rounded-full {{ $theme['pill'] }}">
                    {{ $level->name }} · {{ $level->t('stage_label') }}
                </span>
                <span class="px-3 py-1 rounded-full bg-white dark:bg-[#242130] text-[#141418] dark:text-[#F5F5F7]">
                    {{ __('Difficulty:') }} {{ $lesson->t('difficulty') }}
                </span>
                <span class="text-[#52525B] dark:text-[#C4C2CE]">
                    {{ $lesson->questions_count }} {{ __('exercises') }}
                </span>
            </div>

            <h1 class="font-display mt-3 font-bold text-[#141418] dark:text-[#F5F5F7] leading-snug" style="font-size: clamp(1.55rem, 3.2vw, 2.25rem);">
                {{ $lesson->t('title') }}
            </h1>

            @if($lesson->t('summary'))
                <p class="mt-2 text-sm sm:text-base text-[#52525B] dark:text-[#C4C2CE]">
                    {{ $lesson->t('summary') }}
                </p>
            @endif
        </div>
    </div>

    <div class="w-full overflow-hidden leading-none bg-white dark:bg-[#131218]" aria-hidden="true">
        <svg class="w-full h-5 sm:h-7 text-[#FAF5EC] dark:text-[#1A1822] block" viewBox="0 0 1440 48" preserveAspectRatio="none" fill="currentColor">
            <path d="M0,0 L1440,0 L1440,22 Q1410,48 1380,22 T1320,22 T1260,22 T1200,22 T1140,22 T1080,22 T1020,22 T960,22 T900,22 T840,22 T780,22 T720,22 T660,22 T600,22 T540,22 T480,22 T420,22 T360,22 T300,22 T240,22 T180,22 T120,22 T60,22 T0,22 Z" />
        </svg>
    </div>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 pt-6 pb-8">
        <article class="rounded-3xl bg-[#FAF7F0] dark:bg-[#1E1C28] p-6 sm:p-8">
            @if($lesson->mediaUrl())
                <div class="mb-5">
                    @if(str_ends_with(strtolower($lesson->media_path), '.mp3') || str_ends_with(strtolower($lesson->media_path), '.wav') || str_ends_with(strtolower($lesson->media_path), '.m4a'))
                        <audio controls class="w-full" src="{{ $lesson->mediaUrl() }}">
                            {{ __('Your browser does not support the audio player.') }}
                        </audio>
                    @else
                        <img
                            src="{{ $lesson->mediaUrl() }}"
                            alt="{{ $lesson->t('title') }}"
                            class="max-w-full h-auto rounded-2xl"
                        >
                    @endif
                </div>
            @endif

            <div class="lesson-prose text-base text-[#141418] dark:text-[#F5F5F7]">
                {!! str($lesson->t('content'))->sanitizeHtml() !!}
            </div>
        </article>

        <section id="practice" aria-labelledby="practice-heading" class="mt-8">
            <livewire:lesson-exercise
                :lesson="$lesson"
                :level-slug="$level->slug"
                :level-name="$level->name"
            />
        </section>

        @if($nextLesson)
            <div class="mt-6 rounded-2xl {{ $theme['pastel_card'] }} p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-bold text-[#52525B] dark:text-[#C4C2CE]">{{ __('Next lesson in this topic') }}</p>
                    <p class="font-display font-bold text-lg text-[#141418] dark:text-[#F5F5F7]">{{ $nextLesson->t('title') }}</p>
                </div>
                <a
                    href="{{ route('lessons.show', [$level, $topic, $nextLesson]) }}"
                    class="inline-flex items-center justify-center min-h-11 px-5 rounded-full bg-[#5B32F0] text-white dark:bg-[#A78BFA] dark:text-[#141418] text-sm font-semibold"
                >
                    {{ __('Open Next Lesson') }}
                </a>
            </div>
        @endif
    </div>
</x-layouts.student>
