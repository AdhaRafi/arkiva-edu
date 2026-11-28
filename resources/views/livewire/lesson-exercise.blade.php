@php
    $surfaceTint = match ($levelSlug) {
        'sd' => 'bg-[#EEF9EB] dark:bg-[#162619]',
        'smp' => 'bg-[#EAF3FA] dark:bg-[#142230]',
        'sma' => 'bg-[#ECE4FF] dark:bg-[#1E1933]',
        default => 'bg-[#FAF0D7] dark:bg-[#292214]',
    };
@endphp

<div class="rounded-3xl {{ $surfaceTint }} p-5 sm:p-8">
    <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-black/10 dark:border-white/10">
        <h2 id="practice-heading" class="font-display text-xl sm:text-2xl font-bold text-[#141418] dark:text-[#F5F5F7]">
            {{ __('Interactive Practice') }} ({{ $levelName }})
        </h2>
        @if($totalQuestions > 0 && ! $finished)
            <span class="px-3.5 py-1 rounded-full bg-white dark:bg-[#242130] text-xs font-bold text-[#5B32F0] dark:text-[#DDD6FE]">
                {{ __('Question') }} {{ $currentIndex + 1 }} {{ __('of') }} {{ $totalQuestions }}
            </span>
        @endif
    </div>

    <div class="pt-5">
        <div wire:loading.delay class="mb-4 rounded-2xl bg-white dark:bg-[#242130] px-4 py-3 text-sm font-semibold text-[#141418] dark:text-[#F5F5F7]" role="status" aria-live="polite">
            {{ __('Checking your answer...') }}
        </div>

        @if($totalQuestions === 0)
            <div role="status" class="rounded-2xl bg-white dark:bg-[#242130] p-5">
                <p class="font-display font-bold text-base text-[#141418] dark:text-[#F5F5F7]">{{ __('No practice questions in this lesson yet') }}</p>
                <p class="mt-1 text-sm text-[#52525B] dark:text-[#C4C2CE]">
                    {{ __('You can review the lesson notes above, or pick another lesson from this stage to practice.') }}
                </p>
                <div class="mt-4">
                    <a
                        href="{{ route('levels.show', $levelSlug) }}"
                        class="inline-flex items-center min-h-11 px-5 rounded-full bg-[#5B32F0] text-white text-sm font-semibold"
                    >
                        {{ __('Browse') }} {{ $levelName }} {{ __('Lessons') }}
                    </a>
                </div>
            </div>
        @elseif($finished)
            <div class="space-y-5" role="region" aria-label="{{ __('Practice results') }}">
                <div class="rounded-2xl bg-[#5B32F0] text-white p-6">
                    <p class="text-xs font-bold uppercase tracking-wider text-white/85">{{ __('Practice Summary') }}</p>
                    <p class="font-display mt-1 text-2xl sm:text-3xl font-bold">
                        {{ $correctCount }} {{ __('of') }} {{ $totalQuestions }} {{ __('correct') }} ({{ $scorePercentage }}%)
                    </p>

                    @auth
                        <p class="mt-2 text-sm text-white/95 font-medium">
                            &#10003; {{ __('Your score has been saved to My Progress.') }}
                        </p>
                    @else
                        <p class="mt-2 text-sm text-white/90">
                            {{ __('You practiced as a guest. Log in or create a student account to save future quiz scores.') }}
                        </p>
                    @endauth
                </div>

                @if(isset($levelModel, $stageAward) && $levelModel && $stageAward)
                    <x-stage-award :level="$levelModel" :award="$stageAward" />
                @endif

                <div class="space-y-2.5">
                    <h3 class="font-display text-base font-bold text-[#141418] dark:text-[#F5F5F7]">{{ __('Answer Breakdown') }}</h3>
                    <ul class="space-y-2.5">
                        @foreach($questions as $index => $q)
                            @php
                                $qCorrect = (bool) ($results[$q->id] ?? false);
                            @endphp
                            <li class="rounded-2xl border p-4 text-sm {{ $qCorrect ? 'border-[#15803D] bg-[#F0FDF4] text-[#166534] dark:border-[#22C55E] dark:bg-[#052E16] dark:text-[#86EFAC]' : 'border-[#B91C1C] bg-[#FEF2F2] text-[#991B1B] dark:border-[#F87171] dark:bg-[#450A0A] dark:text-[#FCA5A5]' }}">
                                <div class="font-semibold">
                                    <span aria-hidden="true">{{ $qCorrect ? '✓' : '✕' }}</span>
                                    {{ __('Question') }} {{ $index + 1 }} ({{ $qCorrect ? __('Correct') : __('Needs review') }}): {{ $q->t('prompt') }}
                                </div>
                                @if(! $qCorrect)
                                    <p class="mt-1 text-[#141418] dark:text-[#F5F5F7]">
                                        {{ __('Expected answer:') }} <strong>{{ $q->expectedAnswerSummary() }}</strong>
                                    </p>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <button
                        type="button"
                        wire:click="restartExercise"
                        wire:loading.attr="disabled"
                        class="inline-flex items-center justify-center min-h-11 px-6 rounded-full bg-[#5B32F0] text-white dark:bg-[#A78BFA] dark:text-[#141418] text-sm font-semibold cursor-pointer"
                    >
                        {{ __('Restart Practice') }}
                    </button>

                    @auth
                        <a
                            href="{{ route('progress.index') }}"
                            class="inline-flex items-center justify-center min-h-11 px-5 rounded-full bg-white dark:bg-[#242130] border border-[#6D5CE7] text-sm font-semibold text-[#5B32F0] dark:text-[#DDD6FE]"
                        >
                            {{ __('Open My Progress') }}
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-flex items-center justify-center min-h-11 px-5 rounded-full bg-white dark:bg-[#242130] border border-[#6D5CE7] text-sm font-semibold text-[#5B32F0] dark:text-[#DDD6FE]"
                        >
                            {{ __('Log In to Save Progress') }}
                        </a>
                    @endauth

                    <a
                        href="{{ route('levels.show', $levelSlug) }}"
                        class="inline-flex items-center justify-center min-h-11 px-5 rounded-full bg-white dark:bg-[#242130] border border-[#6D5CE7] text-sm font-semibold text-[#141418] dark:text-[#F5F5F7]"
                    >
                        {{ __('Back to') }} {{ $levelName }} {{ __('Lessons') }}
                    </a>
                </div>
            </div>
        @elseif($currentQuestion)
            <div wire:key="question-{{ $currentQuestion->id }}">
                <span class="inline-block px-3 py-1 rounded-full bg-white dark:bg-[#242130] text-xs font-bold text-[#52525B] dark:text-[#C4C2CE]">
                    {{ $currentQuestion->typeLabel() }}
                </span>

                <p class="font-display mt-3 text-lg sm:text-xl font-bold text-[#141418] dark:text-[#F5F5F7]">
                    {{ $currentQuestion->t('prompt') }}
                </p>

                @if($validationMessage)
                    <div role="alert" class="mt-3 rounded-xl border border-[#B91C1C] bg-[#FEF2F2] text-[#991B1B] dark:border-[#F87171] dark:bg-[#450A0A] dark:text-[#FCA5A5] px-4 py-2.5 text-sm font-semibold">
                        <span aria-hidden="true">&#10005;</span> {{ $validationMessage }}
                    </div>
                @endif

                <div class="mt-4">
                    @if($currentQuestion->type === \App\Models\Question::TYPE_MULTIPLE_CHOICE)
                        <fieldset class="space-y-2.5">
                            <legend class="sr-only">{{ __('Answer choices for question') }} {{ $currentIndex + 1 }}</legend>
                            @foreach($currentQuestion->options as $option)
                                <label
                                    for="opt-{{ $option->id }}"
                                    class="flex items-center gap-3 min-h-11 px-4 py-3 rounded-2xl border cursor-pointer transition-colors {{ (string) $selectedOption === (string) $option->id ? 'border-2 border-[#5B32F0] bg-white dark:border-[#A78BFA] dark:bg-[#242130] font-semibold' : 'border-[#78716C] dark:border-[#8A857D] bg-white/90 dark:bg-[#1E1C28]' }}"
                                >
                                    <input
                                        id="opt-{{ $option->id }}"
                                        type="radio"
                                        name="question_{{ $currentQuestion->id }}"
                                        value="{{ $option->id }}"
                                        wire:model="selectedOption"
                                        @disabled($checked)
                                        class="w-4 h-4 accent-[#5B32F0]"
                                    >
                                    <span class="text-sm sm:text-base text-[#141418] dark:text-[#F5F5F7]">{{ $option->option_text }}</span>
                                </label>
                            @endforeach
                        </fieldset>
                    @elseif($currentQuestion->type === \App\Models\Question::TYPE_FILL_BLANK)
                        <div>
                            <label for="isian-{{ $currentQuestion->id }}" class="block text-sm font-semibold text-[#52525B] dark:text-[#C4C2CE] mb-1.5">
                                {{ __('Type the correct English word or phrase:') }}
                            </label>
                            <input
                                id="isian-{{ $currentQuestion->id }}"
                                type="text"
                                wire:model="textAnswer"
                                wire:keydown.enter="submitAnswer"
                                @disabled($checked)
                                autocomplete="off"
                                placeholder="{{ __('Type your answer here...') }}"
                                class="w-full sm:max-w-md min-h-11 px-4 py-2.5 rounded-xl border border-[#78716C] dark:border-[#A8A29E] bg-white dark:bg-[#131218] text-[#141418] dark:text-[#F5F5F7] text-base"
                            >
                        </div>
                    @elseif($currentQuestion->type === \App\Models\Question::TYPE_MATCHING)
                        <div class="space-y-3">
                            @foreach($currentQuestion->options as $option)
                                <div class="grid grid-cols-1 sm:grid-cols-2 items-center gap-2 sm:gap-4 rounded-2xl bg-white dark:bg-[#1E1C28] p-3.5 border border-[#78716C]/50">
                                    <label for="match-{{ $option->id }}" class="font-semibold text-sm sm:text-base text-[#141418] dark:text-[#F5F5F7]">
                                        {{ $option->option_text }}
                                    </label>
                                    <select
                                        id="match-{{ $option->id }}"
                                        wire:model="matchingAnswers.{{ $option->id }}"
                                        @disabled($checked)
                                        class="w-full min-h-11 px-3.5 py-2 rounded-xl border border-[#78716C] dark:border-[#A8A29E] bg-[#FAF7F0] dark:bg-[#131218] text-sm sm:text-base font-medium text-[#141418] dark:text-[#F5F5F7]"
                                    >
                                        <option value="">{{ __('Select matching meaning...') }}</option>
                                        @foreach($shuffledMeanings as $meaning)
                                            <option value="{{ $meaning }}">{{ $meaning }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                @if(! $checked)
                    <div class="mt-6">
                        <button
                            type="button"
                            wire:click="submitAnswer"
                            wire:loading.attr="disabled"
                            class="inline-flex items-center justify-center min-h-11 px-6 rounded-full bg-[#5B32F0] text-white dark:bg-[#A78BFA] dark:text-[#141418] text-sm font-semibold hover:opacity-95 cursor-pointer"
                        >
                            {{ __('Check Answer') }}
                        </button>
                    </div>
                @else
                    <div
                        role="status"
                        aria-live="polite"
                        class="mt-5 rounded-2xl border p-4 {{ $lastIsCorrect ? 'border-[#15803D] bg-[#F0FDF4] dark:border-[#22C55E] dark:bg-[#052E16]' : 'border-[#B91C1C] bg-[#FEF2F2] dark:border-[#F87171] dark:bg-[#450A0A]' }}"
                    >
                        <p class="font-display font-bold text-base {{ $lastIsCorrect ? 'text-[#166534] dark:text-[#86EFAC]' : 'text-[#991B1B] dark:text-[#FCA5A5]' }}">
                            <span aria-hidden="true">{{ $lastIsCorrect ? '✓' : '✕' }}</span>
                            {{ $lastIsCorrect ? __('Correct Answer!') : __('Not Quite Right') }}
                        </p>

                        @if(! $lastIsCorrect)
                            <p class="mt-1.5 text-sm text-[#141418] dark:text-[#F5F5F7]">
                                {{ __('Correct answer:') }} <strong>{{ $currentQuestion->expectedAnswerSummary() }}</strong>
                            </p>
                        @endif

                        @if($currentQuestion->t('explanation'))
                            <p class="mt-1.5 text-sm text-[#141418] dark:text-[#F5F5F7]">
                                {{ $currentQuestion->t('explanation') }}
                            </p>
                        @endif
                    </div>

                    <div class="mt-4 flex flex-wrap items-center gap-3">
                        <button
                            type="button"
                            wire:click="nextQuestion"
                            wire:loading.attr="disabled"
                            class="inline-flex items-center justify-center min-h-11 px-6 rounded-full bg-[#5B32F0] text-white dark:bg-[#A78BFA] dark:text-[#141418] text-sm font-semibold cursor-pointer"
                        >
                            {{ $currentIndex + 1 < $totalQuestions ? __('Next Question') : __('See Practice Results') }}
                        </button>

                        <button
                            type="button"
                            wire:click="retryQuestion"
                            wire:loading.attr="disabled"
                            class="inline-flex items-center justify-center min-h-11 px-5 rounded-full bg-white dark:bg-[#242130] border border-[#6D5CE7] text-sm font-semibold text-[#5B32F0] dark:text-[#DDD6FE] cursor-pointer"
                        >
                            {{ __('Try This Question Again') }}
                        </button>
                    </div>
                @endif
            </div>
        @endif
    </div>
</div>
