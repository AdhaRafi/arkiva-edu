@php
    $defaultSlug = $levels->first()?->slug ?? 'sd';
    $levelSlugs = $levels->pluck('slug')->values()->all();
@endphp

<x-layouts.student :title="__('Home')">
    <div
        x-data="{
            activeStage: @js($defaultSlug),
            activeSlide: 0,
            slugs: @js($levelSlugs),
            selectStage(slug) {
                this.activeStage = slug;
            },
            stepStage(delta) {
                if (!this.slugs.length) return;
                const idx = this.slugs.indexOf(this.activeStage);
                const next = (idx + delta + this.slugs.length) % this.slugs.length;
                this.activeStage = this.slugs[next];
            }
        }"
    >
        @if($levels->isEmpty())
            <section class="bg-[#FAF5EC] dark:bg-[#1A1822] py-16">
                <div class="max-w-3xl mx-auto px-4 sm:px-6 text-center">
                    <div role="status" class="rounded-3xl bg-white dark:bg-[#242130] p-8 sm:p-10 shadow-sm">
                        <h1 class="font-display text-2xl sm:text-3xl font-bold text-[#141418] dark:text-[#F5F5F7]">
                            {{ __('No Published School Stages Yet') }}
                        </h1>
                        <p class="mt-3 text-base text-[#52525B] dark:text-[#C4C2CE]">
                            {{ __('Run the database seeder or add learning stages in the Admin Panel to publish lessons here.') }}
                        </p>
                        <div class="mt-6">
                            <a
                                href="{{ url('/admin') }}"
                                class="inline-flex items-center justify-center min-h-11 px-6 rounded-full bg-[#5B32F0] text-white text-sm font-semibold"
                            >
                                {{ __('Open Admin Panel') }}
                            </a>
                        </div>
                    </div>
                </div>
            </section>
        @else
            {{-- BAND 2: Warm-Cream Centered Hero + Floating Doodles + Starburst Cutouts + Scalloped Wave over Real Stage Photo --}}
            <section class="relative bg-[#FAF5EC] dark:bg-[#1A1822] overflow-hidden pt-10 sm:pt-14 pb-12 sm:pb-16">
                <div class="max-w-6xl mx-auto px-4 sm:px-6 relative">
                    <svg aria-hidden="true" class="hidden md:block absolute -top-2 left-[24%] w-12 h-12 text-[#9CB6F0] dark:text-[#4F639C]" viewBox="0 0 64 64" fill="currentColor">
                        <polygon points="32,2 38,17 53,10 47,25 62,32 47,39 53,54 38,47 32,62 26,47 11,54 17,39 2,32 17,25 11,10 26,17" />
                    </svg>

                    <svg aria-hidden="true" class="hidden md:block absolute top-10 left-4 lg:left-10 w-28 h-20 text-[#98C95C]" viewBox="0 0 120 80" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M14 64 A44 44 0 0 1 102 52 L84 56 A26 26 0 0 0 32 64 Z" />
                    </svg>

                    <svg aria-hidden="true" class="hidden md:block absolute bottom-4 right-8 lg:right-16 w-12 h-12 text-[#FF6314]" viewBox="0 0 64 64" fill="currentColor">
                        <path d="M16 42 C8 32, 16 18, 24 28 C26 16, 38 14, 38 27 C46 18, 56 26, 48 40 C42 52, 24 52, 16 42 Z" />
                    </svg>

                    @foreach($levels as $level)
                        @php $theme = $level->visualTheme(); @endphp
                        <div
                            x-show="activeStage === '{{ $level->slug }}'"
                            style="{{ $loop->first ? '' : 'display: none;' }}"
                            aria-hidden="true"
                            class="hidden xl:block"
                        >
                            <div class="absolute bottom-6 left-2 w-24 h-24 starburst-12 bg-[#ECE4FF] shadow-sm overflow-hidden">
                                <img src="{{ $theme['cutout_left'] }}" alt="" class="w-full h-full object-cover">
                            </div>
                            <div class="absolute bottom-6 right-2 w-24 h-24 starburst-12 bg-[#FAF0D7] shadow-sm overflow-hidden">
                                <img src="{{ $theme['cutout_right'] }}" alt="" class="w-full h-full object-cover">
                            </div>
                        </div>
                    @endforeach

                    <div class="relative z-10 max-w-5xl mx-auto text-center">
                        <div
                            role="tablist"
                            aria-label="{{ __('Choose school stage') }}"
                            class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6 max-w-5xl mx-auto items-stretch"
                        >
                            @foreach($levels as $level)
                                @php $cardTheme = $level->visualTheme(); @endphp
                                <button
                                    type="button"
                                    role="tab"
                                    id="hero-tab-{{ $level->slug }}"
                                    :aria-selected="(activeStage === '{{ $level->slug }}').toString()"
                                    aria-controls="stage-panel-{{ $level->slug }}"
                                    @click="selectStage('{{ $level->slug }}')"
                                    @keydown.right.prevent="stepStage(1)"
                                    @keydown.left.prevent="stepStage(-1)"
                                    :class="activeStage === '{{ $level->slug }}'
                                        ? 'bg-[#5B32F0] dark:bg-[#552EE6] ring-4 ring-[#C82E29] dark:ring-[#FB7185] shadow-[0_20px_42px_rgba(74,37,212,0.34)] -translate-y-1.5'
                                        : 'bg-[#3F21B5] dark:bg-[#311B8F] ring-1 ring-white/15 hover:bg-[#4B28D2] dark:hover:bg-[#3E23B0] hover:-translate-y-1 shadow-lg'"
                                    class="group relative flex flex-col items-center text-center w-full max-w-md mx-auto md:max-w-none rounded-[20px] px-5 sm:px-6 pt-5 pb-0 text-white overflow-hidden transition-all duration-300 cursor-pointer"
                                >
                                    {{-- Subtle geometric ring & bottom dot accents matching reference card --}}
                                    <svg aria-hidden="true" class="pointer-events-none absolute -top-8 -right-8 w-36 h-36 text-white/10" viewBox="0 0 140 140" fill="none">
                                        <circle cx="70" cy="70" r="64" stroke="currentColor" stroke-width="1.5" />
                                        <circle cx="70" cy="70" r="46" stroke="currentColor" stroke-width="1.5" />
                                        <circle cx="70" cy="70" r="28" stroke="currentColor" stroke-width="1.5" />
                                    </svg>
                                    <span aria-hidden="true" class="pointer-events-none absolute top-14 right-7 w-6 h-6 rounded-full border border-white/25"></span>
                                    <span aria-hidden="true" class="pointer-events-none absolute top-1/2 -left-3 w-6 h-6 rounded-full border border-white/25"></span>
                                    <div
                                        aria-hidden="true"
                                        class="pointer-events-none absolute inset-x-0 bottom-0 h-24 opacity-30"
                                        style="background-image: radial-gradient(rgba(255, 255, 255, 0.75) 1.25px, transparent 1.25px); background-size: 14px 14px;"
                                    ></div>

                                    {{-- 1. Top Full-Width Light Pill Header --}}
                                    <div class="relative z-10 w-full rounded-xl bg-[#E8EEFF] py-2.5 px-4 flex items-center justify-center gap-2 shadow-xs">
                                        <span class="font-display text-lg sm:text-xl font-extrabold text-[#172554] tracking-tight">
                                            {{ $level->name }}
                                        </span>
                                        <span
                                            x-show="activeStage === '{{ $level->slug }}'"
                                            style="{{ $loop->first ? '' : 'display: none;' }}"
                                            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-[#5B32F0] text-white text-[11px] font-bold tracking-normal"
                                        >
                                            <svg aria-hidden="true" class="w-3 h-3" viewBox="0 0 20 20" fill="currentColor">
                                                <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                                            </svg>
                                            <span>{{ __('Active') }}</span>
                                        </span>
                                    </div>

                                    {{-- 2. Parenthetical Stage Subtitle --}}
                                    <p class="relative z-10 mt-3.5 text-sm font-semibold text-white/95">
                                        ({{ $level->t('stage_label') }})
                                    </p>

                                    {{-- 3. Bold Focus Headline --}}
                                    <p class="relative z-10 mt-1.5 font-display text-sm sm:text-[15px] font-extrabold tracking-[0.02em] text-white leading-snug">
                                        {{ $cardTheme['card_focus'] }}
                                    </p>

                                    {{-- 4. Centered Description Paragraph --}}
                                    <p class="relative z-10 mt-3 text-[13px] font-medium leading-[1.62] text-white/95">
                                        {{ $cardTheme['card_desc'] }}
                                    </p>

                                    {{-- 5. Bottom-Flush Cartoon Student Cutout --}}
                                    <div class="relative z-10 mt-auto pt-3 -mx-3 sm:-mx-4 w-[calc(100%+1.5rem)] sm:w-[calc(100%+2rem)] flex justify-center items-end">
                                        <img
                                            src="{{ $cardTheme['card_image'] }}"
                                            alt="{{ $cardTheme['card_alt'] }}"
                                            width="480"
                                            height="360"
                                            class="w-full max-w-[285px] h-42 sm:h-46 object-contain object-bottom block select-none origin-bottom transition-transform duration-300 ease-out group-hover:scale-105"
                                        >
                                    </div>
                                </button>
                            @endforeach
                        </div>

                        @foreach($levels as $level)
                            @php
                                $theme = $level->visualTheme();
                                $firstTopic = $level->topics->first();
                                $firstLesson = $firstTopic?->lessons->first();
                            @endphp
                            <div
                                x-show="activeStage === '{{ $level->slug }}'"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-y-1"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                style="{{ $loop->first ? '' : 'display: none;' }}"
                                class="mt-6"
                            >
                                <h1 class="font-display font-extrabold tracking-[-0.025em] text-[#141418] dark:text-[#F5F5F7] leading-[1.12]" style="font-size: clamp(2.05rem, 4.4vw, 3.35rem);">
                                    {{ $theme['headline'] }}
                                </h1>

                                <p class="mt-4 max-w-xl mx-auto text-sm sm:text-base font-medium text-[#4A4A55] dark:text-[#C8C6D4]">
                                    {{ $theme['subheadline'] }}
                                </p>

                                <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
                                    @if($firstTopic && $firstLesson)
                                        <a
                                            href="{{ route('lessons.show', [$level, $firstTopic, $firstLesson]) }}"
                                            class="inline-flex items-center justify-center min-h-11 px-6 rounded-full bg-[#5B32F0] text-white dark:bg-[#A78BFA] dark:text-[#141418] text-sm font-semibold hover:-translate-y-0.5 transition-transform duration-150"
                                        >
                                            {{ __('Start') }} {{ $level->name }} {{ __('Lesson') }}
                                        </a>
                                    @endif

                                    <a
                                        href="{{ route('levels.show', $level) }}"
                                        class="inline-flex items-center justify-center min-h-11 px-6 rounded-full bg-white/90 dark:bg-[#242130] border border-[#6D5CE7] dark:border-[#A78BFA] text-[#5B32F0] dark:text-[#DDD6FE] text-sm font-semibold hover:bg-white transition-colors"
                                    >
                                        {{ __('Explore') }} {{ $level->name }} {{ __('Topics') }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </section>

            {{-- Scalloped Wave Overlapping Full-Width Real Classroom Photograph --}}
            <section class="relative w-full bg-white dark:bg-[#131218]">
                <div class="relative max-w-[1440px] mx-auto overflow-hidden">
                    <div class="absolute top-0 inset-x-0 z-10 pointer-events-none leading-none" aria-hidden="true">
                        <svg class="w-full h-6 sm:h-9 text-[#FAF5EC] dark:text-[#1A1822] block" viewBox="0 0 1440 48" preserveAspectRatio="none" fill="currentColor">
                            <path d="M0,0 L1440,0 L1440,22 Q1410,48 1380,22 T1320,22 T1260,22 T1200,22 T1140,22 T1080,22 T1020,22 T960,22 T900,22 T840,22 T780,22 T720,22 T660,22 T600,22 T540,22 T480,22 T420,22 T360,22 T300,22 T240,22 T180,22 T120,22 T60,22 T0,22 Z" />
                        </svg>
                    </div>

                    @foreach($levels as $level)
                        @php $theme = $level->visualTheme(); @endphp
                        <div
                            x-show="activeStage === '{{ $level->slug }}'"
                            x-transition:enter="transition ease-out duration-200"
                            x-transition:enter-start="opacity-0"
                            x-transition:enter-end="opacity-100"
                            style="{{ $loop->first ? '' : 'display: none;' }}"
                            class="relative"
                        >
                            <img
                                src="{{ $theme['hero_photo'] }}"
                                alt="{{ $theme['hero_alt'] }}"
                                width="1400"
                                height="560"
                                class="w-full h-64 sm:h-88 md:h-[440px] object-cover"
                            >

                            <div class="max-w-6xl mx-auto px-4 sm:px-6 -mt-12 sm:-mt-14 relative z-20">
                                <div class="max-w-xl rounded-2xl bg-white dark:bg-[#1E1C28] p-4 sm:p-5 shadow-md border border-[#ECEAE4] dark:border-[#2E2A3D] flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                    <div>
                                        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold {{ $theme['pill'] }}">
                                            {{ __('Sample Phrase') }} ({{ $level->name }})
                                        </span>
                                        <p class="mt-1.5 font-display text-base sm:text-lg font-semibold text-[#141418] dark:text-[#F5F5F7]">
                                            "{{ $theme['sample_en'] }}"
                                        </p>
                                        <p class="text-xs sm:text-sm text-[#52525B] dark:text-[#C4C2CE]">
                                            {{ $theme['sample_id'] }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- BAND 3: Interactive Stage Lessons on Crisp White --}}
            <section class="max-w-6xl mx-auto px-4 sm:px-6 pt-12 sm:pt-16">
                <div class="rounded-3xl bg-[#4422C5] text-white p-6 sm:p-8 flex flex-col md:flex-row md:items-center justify-between gap-6 shadow-md">
                    <div class="space-y-2 max-w-2xl">
                        <span class="inline-block px-3 py-1 rounded-full bg-[#FEF3C7] text-[#92400E] text-xs font-extrabold">
                            {{ __('5-PAGE DIGITAL E-MAGAZINE · ISSUE 01') }}
                        </span>
                        <h2 class="font-display text-2xl sm:text-3xl font-extrabold leading-tight">
                            {{ __('Read Our Special Feature: How AI Helps Students Learn') }}
                        </h2>
                        <p class="text-sm sm:text-[15px] text-white/90 font-medium">
                            {{ __('Explore 5 interactive magazine pages covering personalized tutoring science, UNESCO and Pew survey infographics, pros and cons arguments, and smart study prompts.') }}
                        </p>
                    </div>
                    <div class="shrink-0">
                        <a
                            href="{{ route('magazine.show') }}"
                            class="inline-flex items-center justify-center min-h-11 px-6 rounded-full bg-white text-[#3B1D9E] hover:bg-[#FAF5EC] text-sm font-extrabold transition-colors"
                        >
                            {{ __('Open E-Magazine') }}
                        </a>
                    </div>
                </div>
            </section>

            <section id="explore-stages" class="max-w-6xl mx-auto px-4 sm:px-6 pt-14 sm:pt-16 pb-10">
                <div class="text-center max-w-xl mx-auto">
                    <h2 class="font-display text-2xl sm:text-4xl font-bold text-[#141418] dark:text-[#F5F5F7]">
                        {{ __('Lessons Tailored to Your Stage') }}
                    </h2>
                    <p class="mt-2 text-sm sm:text-base text-[#52525B] dark:text-[#C4C2CE]">
                        {{ __('Switch stage tabs to preview topics and short interactive lessons ready to practice right now.') }}
                    </p>

                    <div role="tablist" aria-label="{{ __('Filter lessons by stage') }}" class="mt-5 inline-flex flex-wrap justify-center gap-2">
                        @foreach($levels as $level)
                            <button
                                type="button"
                                role="tab"
                                :aria-selected="(activeStage === '{{ $level->slug }}').toString()"
                                @click="selectStage('{{ $level->slug }}')"
                                :class="activeStage === '{{ $level->slug }}'
                                    ? 'bg-[#5B32F0] text-white'
                                    : 'bg-[#FAF5EC] dark:bg-[#1E1C28] text-[#141418] dark:text-[#F5F5F7] hover:bg-[#ECE4FF]'"
                                class="inline-flex items-center justify-center min-h-11 px-5 rounded-full text-sm font-bold transition-colors cursor-pointer"
                            >
                                {{ $level->name }} ({{ $level->t('stage_label') }})
                            </button>
                        @endforeach
                    </div>
                </div>

                @foreach($levels as $level)
                    @php $theme = $level->visualTheme(); @endphp
                    <div
                        id="stage-panel-{{ $level->slug }}"
                        role="tabpanel"
                        aria-labelledby="hero-tab-{{ $level->slug }}"
                        x-show="activeStage === '{{ $level->slug }}'"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0"
                        x-transition:enter-end="opacity-100"
                        style="{{ $loop->first ? '' : 'display: none;' }}"
                        class="mt-8"
                    >
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                            @foreach($level->topics as $topic)
                                @foreach($topic->lessons as $lesson)
                                    <article class="flex flex-col justify-between rounded-2xl bg-[#FAF7F0] dark:bg-[#1E1C28] p-4 sm:p-5">
                                        <div>
                                            <div class="overflow-hidden rounded-xl bg-white dark:bg-[#131218]">
                                                <img
                                                    src="{{ $theme['stage_art'] }}"
                                                    alt="{{ $lesson->t('title') }}"
                                                    width="600"
                                                    height="360"
                                                    class="w-full h-44 object-cover"
                                                >
                                            </div>

                                            <div class="mt-3.5 flex flex-wrap items-center justify-between gap-2 text-xs font-semibold">
                                                <span class="px-2.5 py-1 rounded-full {{ $theme['pill'] }}">
                                                    {{ $level->name }} · {{ $lesson->t('difficulty') }}
                                                </span>
                                                <span class="text-[#52525B] dark:text-[#C4C2CE]">
                                                    {{ $lesson->questions_count }} {{ __('exercises') }}
                                                </span>
                                            </div>

                                            <h3 class="font-display mt-2.5 text-lg font-bold text-[#141418] dark:text-[#F5F5F7]">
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
                            @endforeach

                            <article class="flex flex-col justify-between rounded-2xl {{ $theme['pastel_card'] }} p-5">
                                <div>
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-bold {{ $theme['pastel_badge'] }}">
                                        {{ $theme['tagline'] }}
                                    </span>
                                    <h3 class="font-display mt-3 text-xl font-bold text-[#141418] dark:text-[#F5F5F7]">
                                        {{ __('All') }} {{ $level->name }} {{ __('Topics') }}
                                    </h3>
                                    <p class="mt-2 text-sm text-[#52525B] dark:text-[#C4C2CE]">
                                        {{ $level->t('description') }}
                                    </p>
                                </div>
                                <div class="mt-5">
                                    <a
                                        href="{{ route('levels.show', $level) }}"
                                        class="inline-flex items-center justify-center min-h-11 px-5 rounded-full bg-white dark:bg-[#131218] border border-[#6D5CE7] dark:border-[#A78BFA] text-[#5B32F0] dark:text-[#DDD6FE] text-sm font-semibold"
                                    >
                                        {{ __('View All') }} {{ $level->name }} ({{ $level->topics_count }} {{ __('Topics') }})
                                    </a>
                                </div>
                            </article>
                        </div>
                    </div>
                @endforeach
            </section>

            {{-- BAND 4: Interactive Draggable Stacked Card Carousel (@shadcnspace/carousel-07 spring physics) --}}
            @php
                $stepCards = [
                    [
                        'num' => '01.',
                        'badge' => 'SD · SMP · SMA',
                        'title' => __('Choose Your School Stage'),
                        'desc' => __('Start from Elementary, Junior High, or Senior High contexts matched to your daily conversations.'),
                        'img' => '/images/stages/sd.jpg',
                        'alt' => __('Choosing an elementary school learning stage'),
                        'bg' => 'bg-[#ECE4FF] dark:bg-[#231D38]',
                        'numColor' => 'text-[#5B32F0] dark:text-[#C4B5FD]',
                        'titleColor' => 'text-[#141418] dark:text-[#F5F5F7]',
                        'descColor' => 'text-[#52525B] dark:text-[#C4C2CE]',
                        'badgeClass' => 'bg-white/90 text-[#3B1D9E]',
                    ],
                    [
                        'num' => '02.',
                        'badge' => __('Short Guides'),
                        'title' => __('Read Concise Explanations'),
                        'desc' => __('Understand what an English phrase means and when to use it naturally in real situations.'),
                        'img' => '/images/stages/smp.jpg',
                        'alt' => __('Reading everyday school English conversations'),
                        'bg' => 'bg-[#141418] dark:bg-[#272436]',
                        'numColor' => 'text-[#A78BFA]',
                        'titleColor' => 'text-white',
                        'descColor' => 'text-[#D4D4D8]',
                        'badgeClass' => 'bg-white/15 text-white',
                    ],
                    [
                        'num' => '03.',
                        'badge' => __('Instant Feedback'),
                        'title' => __('Check Answers & Reasons'),
                        'desc' => __('See right away whether your answer is accurate, read a short explanation, and retry anytime.'),
                        'img' => '/images/stages/sma.jpg',
                        'alt' => __('Checking discussion and study exercise answers'),
                        'bg' => 'bg-[#FAF0D7] dark:bg-[#2B2416]',
                        'numColor' => 'text-[#9A3412] dark:text-[#FDBA74]',
                        'titleColor' => 'text-[#141418] dark:text-[#F5F5F7]',
                        'descColor' => 'text-[#52525B] dark:text-[#C4C2CE]',
                        'badgeClass' => 'bg-white/90 text-[#9A3412]',
                    ],
                    [
                        'num' => '04.',
                        'badge' => __('3 Exercise Types'),
                        'title' => __('Practice Varied Activities'),
                        'desc' => __('Build active recall through multiple choice, fill-in-the-blank, and word-to-meaning matching.'),
                        'img' => '/images/photos/class_hand.jpg',
                        'alt' => __('Students raising hands actively during classroom practice'),
                        'bg' => 'bg-[#EEF9EB] dark:bg-[#162619]',
                        'numColor' => 'text-[#14532D] dark:text-[#BBF7D0]',
                        'titleColor' => 'text-[#141418] dark:text-[#F5F5F7]',
                        'descColor' => 'text-[#52525B] dark:text-[#C4C2CE]',
                        'badgeClass' => 'bg-white/90 text-[#14532D]',
                    ],
                    [
                        'num' => '05.',
                        'badge' => __('Score History'),
                        'title' => __('Track Your Progress'),
                        'desc' => __('Sign in to your student account whenever you want to save scores and completed lessons.'),
                        'img' => '/images/photos/sd_photo.jpg',
                        'alt' => __('Students tracking learning milestones together'),
                        'bg' => 'bg-[#EAF3FA] dark:bg-[#142230]',
                        'numColor' => 'text-[#1E3A8A] dark:text-[#BFDBFE]',
                        'titleColor' => 'text-[#141418] dark:text-[#F5F5F7]',
                        'descColor' => 'text-[#52525B] dark:text-[#C4C2CE]',
                        'badgeClass' => 'bg-white/90 text-[#1E3A8A]',
                    ],
                ];
            @endphp

            <section
                class="w-full py-12 sm:py-16 overflow-hidden select-none"
                x-data="stackedCarousel({{ count($stepCards) }}, 1)"
                @keydown.left.prevent="prev()"
                @keydown.right.prevent="next()"
            >
                <div class="max-w-xl mx-auto px-4 sm:px-6 text-center mb-6">
                    <h2 class="font-display text-2xl sm:text-4xl font-bold text-[#141418] dark:text-[#F5F5F7]">
                        {{ __('Simple & Clear Learning Flow') }}
                    </h2>
                    <p class="mt-2 text-sm sm:text-base text-[#52525B] dark:text-[#C4C2CE]">
                        {{ __('Drag the cards left or right to explore how interactive practice works on Arkiva Edu.') }}
                    </p>
                </div>

                <div class="relative isolate w-full max-w-6xl mx-auto h-[410px] sm:h-[450px] flex items-center justify-center">
                    <div
                        @pointerdown="onPointerDown($event)"
                        @pointermove="onPointerMove($event)"
                        @pointerup="onPointerUp($event)"
                        @pointercancel="onPointerUp($event)"
                        style="touch-action: pan-y;"
                        class="absolute inset-0 z-50 cursor-grab active:cursor-grabbing"
                        aria-label="{{ __('Draggable learning steps carousel') }}"
                    ></div>

                    @foreach($stepCards as $idx => $card)
                        <article
                            :style="cardStyle({{ $idx }})"
                            class="absolute w-64 sm:w-76 lg:w-80 rounded-3xl {{ $card['bg'] }} p-5 sm:p-6 shadow-xl flex flex-col justify-between pointer-events-none will-change-transform"
                        >
                            <div
                                :style="dimStyle({{ $idx }})"
                                class="absolute inset-0 rounded-3xl bg-black pointer-events-none"
                                aria-hidden="true"
                            ></div>

                            <div class="relative z-10">
                                <div class="flex items-center justify-between gap-2">
                                    <p class="font-display text-2xl font-bold {{ $card['numColor'] }}">{{ $card['num'] }}</p>
                                    <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $card['badgeClass'] }}">
                                        {{ $card['badge'] }}
                                    </span>
                                </div>
                                <h3 class="font-display mt-1.5 text-lg sm:text-xl font-bold {{ $card['titleColor'] }}">
                                    {{ $card['title'] }}
                                </h3>
                                <p class="mt-1.5 text-xs sm:text-sm leading-relaxed {{ $card['descColor'] }}">
                                    {{ $card['desc'] }}
                                </p>
                            </div>

                            <div class="relative z-10 mt-4 overflow-hidden rounded-2xl">
                                <img
                                    src="{{ $card['img'] }}"
                                    alt="{{ $card['alt'] }}"
                                    width="480"
                                    height="280"
                                    draggable="false"
                                    class="w-full h-36 sm:h-40 object-cover"
                                >
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-4 flex items-center justify-center gap-3">
                    <button
                        type="button"
                        @click="prev()"
                        aria-label="{{ __('Previous card') }}"
                        class="inline-flex items-center justify-center min-h-11 min-w-11 rounded-full bg-[#FAF5EC] dark:bg-[#242130] border border-[#6D5CE7] dark:border-[#A78BFA] text-[#5B32F0] dark:text-[#DDD6FE] hover:bg-[#ECE4FF] transition-colors cursor-pointer"
                    >
                        <svg aria-hidden="true" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div class="flex items-center gap-1.5" role="group" aria-label="{{ __('Select learning step card') }}">
                        @foreach($stepCards as $idx => $card)
                            <button
                                type="button"
                                @click="goTo({{ $idx }})"
                                :aria-label="'{{ __('Show step') }} {{ $idx + 1 }}: {{ $card['title'] }}'"
                                :aria-current="(activeIndex() === {{ $idx }}).toString()"
                                class="inline-flex items-center justify-center min-h-11 min-w-11 cursor-pointer"
                            >
                                <span
                                    :class="activeIndex() === {{ $idx }} ? 'w-7 bg-[#5B32F0] dark:bg-[#A78BFA]' : 'w-2.5 bg-[#D4C8B8] dark:bg-[#3F3A52]'"
                                    class="h-2.5 rounded-full transition-all duration-200 block"
                                ></span>
                            </button>
                        @endforeach
                    </div>

                    <button
                        type="button"
                        @click="next()"
                        aria-label="{{ __('Next card') }}"
                        class="inline-flex items-center justify-center min-h-11 min-w-11 rounded-full bg-[#FAF5EC] dark:bg-[#242130] border border-[#6D5CE7] dark:border-[#A78BFA] text-[#5B32F0] dark:text-[#DDD6FE] hover:bg-[#ECE4FF] transition-colors cursor-pointer"
                    >
                        <svg aria-hidden="true" class="w-5 h-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            </section>

            {{-- BAND 5: Contained Vibrant Royal-Violet Banner with Real Live Curriculum Counts --}}
            <section class="max-w-6xl mx-auto px-4 sm:px-6 py-6">
                <div class="rounded-3xl bg-[#5B32F0] text-white p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                    <div class="lg:col-span-5">
                        <h2 class="font-display text-2xl sm:text-3xl font-bold leading-tight">
                            {{ __('Live Learning Catalog Ready to Explore') }}
                        </h2>
                        <p class="mt-2 text-sm text-white/90">
                            {{ __('Every count beside this note comes directly from active PostgreSQL lessons and grows as teachers publish new topics.') }}
                        </p>
                    </div>

                    <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                        <div class="rounded-2xl bg-white/15 p-4 sm:p-5">
                            <p class="font-display text-3xl font-bold text-white">{{ $levels->count() }}</p>
                            <p class="mt-1 text-xs sm:text-sm font-medium text-white/90">{{ __('School Stages (SD, SMP, SMA)') }}</p>
                        </div>
                        <div class="rounded-2xl bg-white/15 p-4 sm:p-5">
                            <p class="font-display text-3xl font-bold text-white">{{ $totalLessonsCount }}</p>
                            <p class="mt-1 text-xs sm:text-sm font-medium text-white/90">{{ __('Published Lessons') }}</p>
                        </div>
                        <div class="rounded-2xl bg-white/15 p-4 sm:p-5">
                            <p class="font-display text-3xl font-bold text-white">{{ $totalQuestionsCount }}</p>
                            <p class="mt-1 text-xs sm:text-sm font-medium text-white/90">{{ __('Interactive Questions') }}</p>
                        </div>
                    </div>
                </div>
            </section>

            {{-- BAND 6: Soft Pastel Cards Grid --}}
            <section class="max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
                <div class="text-center max-w-xl mx-auto mb-8">
                    <h2 class="font-display text-2xl sm:text-4xl font-bold text-[#141418] dark:text-[#F5F5F7]">
                        {{ __('Engaging Practice Formats') }}
                    </h2>
                    <p class="mt-2 text-sm sm:text-base text-[#52525B] dark:text-[#C4C2CE]">
                        {{ __('Each lesson combines real-world context with varied interactive question types.') }}
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="rounded-2xl bg-[#ECE4FF] dark:bg-[#1E1933] p-5 text-center">
                        <div class="w-12 h-12 mx-auto rounded-xl bg-white dark:bg-[#2E2552] flex items-center justify-center text-[#5B32F0] dark:text-[#DDD6FE] font-display font-bold text-lg">
                            A/B
                        </div>
                        <h3 class="font-display mt-3.5 text-lg font-bold text-[#141418] dark:text-[#F5F5F7]">{{ __('Multiple Choice') }}</h3>
                        <p class="mt-1 text-xs sm:text-sm text-[#52525B] dark:text-[#C4C2CE]">{{ __('Pick the most natural and polite response for everyday situations.') }}</p>
                    </div>

                    <div class="rounded-2xl bg-[#FAF0D7] dark:bg-[#292214] p-5 text-center">
                        <div class="w-12 h-12 mx-auto rounded-xl bg-white dark:bg-[#3D3118] flex items-center justify-center text-[#9A3412] dark:text-[#FDE68A] font-display font-bold text-lg">
                            Aa
                        </div>
                        <h3 class="font-display mt-3.5 text-lg font-bold text-[#141418] dark:text-[#F5F5F7]">{{ __('Fill in the Blank') }}</h3>
                        <p class="mt-1 text-xs sm:text-sm text-[#52525B] dark:text-[#C4C2CE]">{{ __('Type the missing English word with instant server-side checking.') }}</p>
                    </div>

                    <div class="rounded-2xl bg-[#EEF9EB] dark:bg-[#162619] p-5 text-center">
                        <div class="w-12 h-12 mx-auto rounded-xl bg-white dark:bg-[#1F3A24] flex items-center justify-center text-[#14532D] dark:text-[#BBF7D0] font-display font-bold text-lg">
                            A=B
                        </div>
                        <h3 class="font-display mt-3.5 text-lg font-bold text-[#141418] dark:text-[#F5F5F7]">{{ __('Word Matching') }}</h3>
                        <p class="mt-1 text-xs sm:text-sm text-[#52525B] dark:text-[#C4C2CE]">{{ __('Pair English vocabulary and phrases with their clear meanings.') }}</p>
                    </div>

                    <div class="rounded-2xl bg-[#EAF3FA] dark:bg-[#142230] p-5 text-center">
                        <div class="w-12 h-12 mx-auto rounded-xl bg-white dark:bg-[#1E344D] flex items-center justify-center text-[#1E3A8A] dark:text-[#BFDBFE] font-display font-bold text-lg">
                            A1+
                        </div>
                        <h3 class="font-display mt-3.5 text-lg font-bold text-[#141418] dark:text-[#F5F5F7]">{{ __('Flexible Difficulty') }}</h3>
                        <p class="mt-1 text-xs sm:text-sm text-[#52525B] dark:text-[#C4C2CE]">{{ __('Difficulty is set per lesson rather than locked to a grade level.') }}</p>
                    </div>
                </div>
            </section>

            {{-- BAND 7: Large Rounded Warm-Cream Split Container --}}
            <section class="max-w-6xl mx-auto px-4 sm:px-6 py-4">
                <div class="rounded-3xl bg-[#FAF5EC] dark:bg-[#1A1822] p-5 sm:p-8 lg:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-5 overflow-hidden rounded-2xl">
                        <img
                            src="/images/photos/class_hand.jpg"
                            alt="{{ __('Students raising their hands actively in class') }}"
                            width="800"
                            height="600"
                            class="w-full h-64 sm:h-80 object-cover"
                        >
                    </div>

                    <div class="lg:col-span-7">
                        <h2 class="font-display text-2xl sm:text-3xl font-bold text-[#141418] dark:text-[#F5F5F7] leading-tight">
                            {{ __('Active Practice Backed by Helpful Explanations') }}
                        </h2>
                        <p class="mt-2 text-sm sm:text-base text-[#52525B] dark:text-[#C4C2CE]">
                            {{ __('Every activity is built so students can test themselves freely, see why an answer works, and retry without pressure.') }}
                        </p>

                        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-[#FAF0D7] text-[#9A3412] font-bold text-sm">01</span>
                                <h3 class="font-display mt-2 text-base font-bold text-[#141418] dark:text-[#F5F5F7]">{{ __('Bilingual Support Toggle') }}</h3>
                                <p class="mt-0.5 text-xs sm:text-sm text-[#52525B] dark:text-[#C4C2CE]">{{ __('Read in full English or switch to Bahasa Indonesia from the bottom-right button anytime.') }}</p>
                            </div>
                            <div>
                                <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-[#ECE4FF] text-[#3B1D9E] font-bold text-sm">02</span>
                                <h3 class="font-display mt-2 text-base font-bold text-[#141418] dark:text-[#F5F5F7]">{{ __('Clear Answer Explanations') }}</h3>
                                <p class="mt-0.5 text-xs sm:text-sm text-[#52525B] dark:text-[#C4C2CE]">{{ __('Understand why a greeting or phrase fits the context after every check.') }}</p>
                            </div>
                            <div>
                                <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-[#EEF9EB] text-[#14532D] font-bold text-sm">03</span>
                                <h3 class="font-display mt-2 text-base font-bold text-[#141418] dark:text-[#F5F5F7]">{{ __('Open Lesson Preview') }}</h3>
                                <p class="mt-0.5 text-xs sm:text-sm text-[#52525B] dark:text-[#C4C2CE]">{{ __('Guests can read public lessons and complete exercises without creating an account first.') }}</p>
                            </div>
                            <div>
                                <span class="inline-flex items-center justify-center w-9 h-9 rounded-lg bg-[#EAF3FA] text-[#1E3A8A] font-bold text-sm">04</span>
                                <h3 class="font-display mt-2 text-base font-bold text-[#141418] dark:text-[#F5F5F7]">{{ __('Saved Progress History') }}</h3>
                                <p class="mt-0.5 text-xs sm:text-sm text-[#52525B] dark:text-[#C4C2CE]">{{ __('Sign in as a student to keep a record of quiz scores and finished lessons.') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- BAND 8: Interactive 4-Panel Expanding Photo Accordion Strip --}}
            <section class="max-w-6xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-7">
                    <div>
                        <span class="inline-block px-3 py-1 rounded-full bg-[#FDECE2] text-[#9A3412] dark:bg-[#362015] dark:text-[#FDBA74] text-xs font-bold uppercase tracking-wider">
                            {{ __('Age-Matched Contexts') }}
                        </span>
                        <h2 class="font-display mt-2 text-2xl sm:text-3xl font-bold text-[#141418] dark:text-[#F5F5F7]">
                            {{ __('Grow Step by Step Across SD, SMP & SMA') }}
                        </h2>
                    </div>
                    <p class="max-w-sm text-sm text-[#52525B] dark:text-[#C4C2CE]">
                        {{ __('Click any photo panel below to preview the real-life situations covered in each stage.') }}
                    </p>
                </div>

                @php
                    $slides = [
                        [
                            'title' => __('SD: Classroom Objects & Daily Greetings'),
                            'desc' => __('Name familiar items at your desk and greet teachers and friends politely.'),
                            'img' => '/images/stages/sd.jpg',
                            'url' => route('levels.show', 'sd'),
                            'cta' => __('Open SD Lessons'),
                        ],
                        [
                            'title' => __('SMP: School Conversations & Club Schedules'),
                            'desc' => __('Ask where rooms are located, give directions, and check after-school club times.'),
                            'img' => '/images/stages/smp.jpg',
                            'url' => route('levels.show', 'smp'),
                            'cta' => __('Open SMP Lessons'),
                        ],
                        [
                            'title' => __('SMA: Academic Discussions & Internship Emails'),
                            'desc' => __('Share polite counterarguments in group discussions and write clear formal emails.'),
                            'img' => '/images/stages/sma.jpg',
                            'url' => route('levels.show', 'sma'),
                            'cta' => __('Open SMA Lessons'),
                        ],
                        [
                            'title' => __('Review Your Practice Score History'),
                            'desc' => __('Keep track of lessons you have finished and revisit topics anytime.'),
                            'img' => '/images/photos/star_kid_2.jpg',
                            'url' => auth()->check() ? route('progress.index') : route('register'),
                            'cta' => auth()->check() ? __('View My Progress') : __('Create Student Account'),
                        ],
                    ];
                @endphp

                <div class="flex flex-col md:flex-row gap-3.5 md:h-80">
                    @foreach($slides as $idx => $slide)
                        <div
                            tabindex="0"
                            role="button"
                            :aria-expanded="(activeSlide === {{ $idx }}).toString()"
                            @click="activeSlide = {{ $idx }}"
                            @keydown.enter.prevent="activeSlide = {{ $idx }}"
                            @keydown.space.prevent="activeSlide = {{ $idx }}"
                            :class="activeSlide === {{ $idx }} ? 'md:flex-[3.2]' : 'md:flex-1'"
                            class="relative overflow-hidden rounded-2xl min-h-52 md:min-h-0 transition-all duration-300 cursor-pointer group"
                        >
                            <img
                                src="{{ $slide['img'] }}"
                                alt="{{ $slide['title'] }}"
                                class="absolute inset-0 w-full h-full object-cover"
                            >
                            <div class="absolute inset-0 bg-gradient-to-t from-[#141418]/90 via-[#141418]/35 to-transparent"></div>

                            <div class="relative z-10 h-full flex flex-col justify-end p-5 text-white">
                                <h3 class="font-display text-lg sm:text-xl font-bold leading-snug">
                                    {{ $slide['title'] }}
                                </h3>
                                <div x-show="activeSlide === {{ $idx }}" style="{{ $idx === 0 ? '' : 'display: none;' }}" class="mt-1.5">
                                    <p class="text-xs sm:text-sm text-white/90 max-w-md">{{ $slide['desc'] }}</p>
                                    <a
                                        href="{{ $slide['url'] }}"
                                        @click.stop
                                        class="mt-3 inline-flex items-center justify-center min-h-11 px-4 rounded-full bg-[#FF7A1A] text-[#141418] text-xs sm:text-sm font-bold hover:opacity-95"
                                    >
                                        {{ $slide['cta'] }}
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- BAND 9: Contained Vibrant Purple Bottom CTA Card --}}
            <section class="max-w-6xl mx-auto px-4 sm:px-6 pt-2 pb-6">
                <div class="relative overflow-hidden rounded-3xl bg-[#5B32F0] px-6 py-10 sm:px-12 sm:py-14 text-center text-white">
                    <svg aria-hidden="true" class="hidden sm:block absolute bottom-4 right-10 w-24 h-16 text-[#6EC6FF]" viewBox="0 0 120 80" fill="none" stroke="currentColor" stroke-width="3">
                        <path d="M14 64 A44 44 0 0 1 102 52 L84 56 A26 26 0 0 0 32 64 Z" />
                    </svg>
                    <svg aria-hidden="true" class="hidden sm:block absolute top-6 left-10 w-10 h-10 text-[#A78BFA]" viewBox="0 0 64 64" fill="currentColor">
                        <polygon points="32,2 38,17 53,10 47,25 62,32 47,39 53,54 38,47 32,62 26,47 11,54 17,39 2,32 17,25 11,10 26,17" />
                    </svg>

                    <div class="relative z-10 max-w-xl mx-auto">
                        <h2 class="font-display text-2xl sm:text-4xl font-bold leading-tight">
                            {{ __('Ready to Try Your First Practice Lesson Today?') }}
                        </h2>
                        <p class="mt-2.5 text-sm sm:text-base text-white/90">
                            {{ __('Pick your school stage above to start right away, or create a free student account to save every quiz score.') }}
                        </p>
                        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                            <a
                                href="#explore-stages"
                                class="inline-flex items-center justify-center min-h-11 px-6 rounded-full bg-[#FF7A1A] text-[#141418] text-sm font-bold hover:-translate-y-0.5 transition-transform duration-150"
                            >
                                {{ __('Choose a Lesson Now') }}
                            </a>
                            @guest
                                <a
                                    href="{{ route('register') }}"
                                    class="inline-flex items-center justify-center min-h-11 px-6 rounded-full bg-white/15 border border-white/40 text-white text-sm font-semibold hover:bg-white/25"
                                >
                                    {{ __('Create Student Account') }}
                                </a>
                            @endguest
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </div>
</x-layouts.student>
