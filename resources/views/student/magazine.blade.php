@php
    $p2 = $currentIssue['p2'];
    $p3 = $currentIssue['p3'];
    $p4 = $currentIssue['p4'];
    $p5 = $currentIssue['p5'];
    $quizItems = $p5['quiz'];

    $correctMap = [
        'q1' => $quizItems[0]['correct'],
        'q2' => $quizItems[1]['correct'],
        'q3' => $quizItems[2]['correct'],
        'q4' => $quizItems[3]['correct'],
    ];

    $cPhotos = $currentIssue['carousel_photos'];

    $carouselPages = [
        [
            'num' => '01.',
            'badge' => __('Cover & Vocab'),
            'title' => $currentIssue['editorial_heading'],
            'desc' => $currentIssue['deck'],
            'img' => asset($cPhotos[1]['img']),
            'alt' => $cPhotos[1]['alt'],
            'bg' => 'bg-[#ECE4FF] dark:bg-[#231D38]',
            'numColor' => 'text-[#5B32F0] dark:text-[#C4B5FD]',
            'titleColor' => 'text-[#141418] dark:text-[#F5F5F7]',
            'descColor' => 'text-[#52525B] dark:text-[#C4C2CE]',
            'badgeClass' => 'bg-white/90 text-[#3B1D9E]',
        ],
        [
            'num' => '02.',
            'badge' => __('Explanations'),
            'title' => $p2['heading'],
            'desc' => $p2['photo_caption'],
            'img' => asset($cPhotos[2]['img']),
            'alt' => $cPhotos[2]['alt'],
            'bg' => 'bg-[#141418] dark:bg-[#272436]',
            'numColor' => 'text-[#A78BFA]',
            'titleColor' => 'text-white',
            'descColor' => 'text-[#D4D4D8]',
            'badgeClass' => 'bg-white/15 text-white',
        ],
        [
            'num' => '03.',
            'badge' => __('Infographics'),
            'title' => $p3['heading'],
            'desc' => $p3['sub'],
            'img' => asset($cPhotos[3]['img']),
            'alt' => $cPhotos[3]['alt'],
            'bg' => 'bg-[#FAF0D7] dark:bg-[#2B2416]',
            'numColor' => 'text-[#9A3412] dark:text-[#FDBA74]',
            'titleColor' => 'text-[#141418] dark:text-[#F5F5F7]',
            'descColor' => 'text-[#52525B] dark:text-[#C4C2CE]',
            'badgeClass' => 'bg-white/90 text-[#9A3412]',
        ],
        [
            'num' => '04.',
            'badge' => __('Arguments'),
            'title' => $p4['heading'],
            'desc' => $p4['intro'],
            'img' => asset($cPhotos[4]['img']),
            'alt' => $cPhotos[4]['alt'],
            'bg' => 'bg-[#EEF9EB] dark:bg-[#162619]',
            'numColor' => 'text-[#14532D] dark:text-[#BBF7D0]',
            'titleColor' => 'text-[#141418] dark:text-[#F5F5F7]',
            'descColor' => 'text-[#52525B] dark:text-[#C4C2CE]',
            'badgeClass' => 'bg-white/90 text-[#14532D]',
        ],
        [
            'num' => '05.',
            'badge' => __('Quiz & PNG Award'),
            'title' => $p5['table_heading'],
            'desc' => __('Complete the 4-question comprehension check on Page 05 to download your PNG certificate for this issue.'),
            'img' => asset($cPhotos[5]['img']),
            'alt' => $cPhotos[5]['alt'],
            'bg' => 'bg-[#EAF3FA] dark:bg-[#142230]',
            'numColor' => 'text-[#1E3A8A] dark:text-[#BFDBFE]',
            'titleColor' => 'text-[#141418] dark:text-[#F5F5F7]',
            'descColor' => 'text-[#52525B] dark:text-[#C4C2CE]',
            'badgeClass' => 'bg-white/90 text-[#1E3A8A]',
        ],
    ];

    $readerAwardConfig = [
        'initialName' => auth()->user()?->name ?? '',
        'fallbackName' => __('Arkiva AI Learner'),
        'stageSlug' => $currentIssue['slug'],
        'stageCode' => $currentIssue['issue_no'],
        'stageLabel' => $currentIssue['focus'],
        'tagline' => $currentIssue['title'],
        'logoUrl' => asset('images/arkiva-logo-icon.png'),
        'characterUrl' => asset($currentIssue['cutout']).'?v=4',
        'badgeLabel' => __('AI E-MAGAZINE READER AWARD'),
        'eyebrow' => __('CERTIFICATE OF AI & ENGLISH LITERACY'),
        'presentedTo' => __('This award is proudly presented to'),
        'bodyText' => $p5['award_body'],
        'dateLabel' => __('Issued Date'),
        'issuedDate' => now()->format('d M Y'),
        'statusLabel' => __('Edition Completed'),
        'statusValue' => $p5['award_title'],
        'verifiedLabel' => __('Published by'),
    ];
@endphp

<x-layouts.student :title="$currentIssue['issue_no'].' · '.$currentIssue['title']" :active-slug="$currentIssue['slug']">
    <div
        x-data="magazineReader({
            correctKey: @js($correctMap),
            quizIncompleteMsg: @js(__('Please answer all 4 questions first to unlock this issue PNG Award.')),
            ttsUnsupportedMsg: @js(__('Read aloud is not supported in this browser.')),
            ttsUnavailableMsg: @js(__('Voice playback is unavailable in this browser or device.')),
            ttsEmptyMsg: @js(__('No readable text found on this page.')),
        })"
        @mag-goto.window="setPage($event.detail, true)"
        @mag-print.window="printMagazine()"
        @mag-read-aloud.window="toggleReadAloud()"
        @keydown.right.window="if (!['INPUT', 'TEXTAREA', 'SELECT'].includes($event.target.tagName)) stepPage(1)"
        @keydown.left.window="if (!['INPUT', 'TEXTAREA', 'SELECT'].includes($event.target.tagName)) stepPage(-1)"
    >
        {{-- ================================================================== --}}
        {{-- BAND 1: AI LEARNING E-MAGAZINE LIBRARY SHELF (4 COMPLETE ISSUES)    --}}
        {{-- ================================================================== --}}
        <section class="no-print relative bg-[#FAF5EC] dark:bg-[#1A1822] overflow-hidden pt-8 sm:pt-12 pb-12 sm:pb-16">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 relative">
                <div class="text-center max-w-3xl mx-auto mb-8">
                    <p class="text-xs sm:text-sm font-extrabold uppercase tracking-wider text-[#5B32F0] dark:text-[#C4B5FD]">
                        {{ __('ARKIVA EDU · INTERACTIVE ENGLISH AI MAGAZINE LIBRARY · 4 EDITIONS') }}
                    </p>
                    <h1 class="font-display mt-2 font-extrabold tracking-[-0.025em] text-[#141418] dark:text-[#F5F5F7] leading-[1.1]" style="font-size: clamp(2rem, 4.4vw, 3.35rem);">
                        {{ __('Learn Artificial Intelligence Through Interactive English E-Magazines') }}
                    </h1>
                    <p class="mt-3.5 text-sm sm:text-base font-medium text-[#4A4A55] dark:text-[#C8C6D4]">
                        {{ __('Pick any of the 4 five-page magazine editions below to explore how AI works, build English tech vocabulary, study verified research infographics, and earn a downloadable PNG certificate for every edition you complete.') }}
                    </p>

                    <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                        <a
                            href="#magazine-reader"
                            @click.prevent="setPage(1, true)"
                            class="inline-flex items-center justify-center min-h-11 px-6 rounded-full bg-[#5B32F0] text-white dark:bg-[#A78BFA] dark:text-[#141418] text-sm font-bold hover:-translate-y-0.5 transition-transform duration-150"
                        >
                            {{ __('Read') }} {{ $currentIssue['issue_no'] }} ({{ __('5 Pages') }})
                        </a>
                        <a
                            href="#mag-quiz-award"
                            @click.prevent="setPage(5, false); setTimeout(() => document.getElementById('mag-quiz-award')?.scrollIntoView({ behavior: 'smooth' }), 120)"
                            class="inline-flex items-center justify-center min-h-11 px-6 rounded-full bg-white dark:bg-[#242130] border border-[#6D5CE7] dark:border-[#A78BFA] text-[#5B32F0] dark:text-[#DDD6FE] text-sm font-bold hover:bg-[#ECE4FF]/50 transition-colors"
                        >
                            {{ __('Take Quiz & Claim PNG Award') }}
                        </a>
                    </div>
                </div>

                {{-- 4 Tall Portrait Magazine Edition Cards --}}
                <div
                    role="navigation"
                    aria-label="Choose an AI Digital Magazine edition"
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5 items-stretch"
                >
                    @foreach($issues as $slug => $issueCard)
                        @php
                            $isSelected = $currentIssue['slug'] === $slug;
                            $issueHref = \App\Support\AiMagazineCatalog::issueUrl($slug).'#magazine-reader';
                        @endphp
                        <a
                            href="{{ $issueHref }}"
                            id="issue-card-{{ $slug }}"
                            @if($isSelected) aria-current="page" @endif
                            @click="if (!$event.metaKey && !$event.ctrlKey && !$event.shiftKey && !$event.altKey && $event.button === 0) { $event.preventDefault(); window.dispatchEvent(new CustomEvent('liquid-nav-go', { detail: { index: {{ $loop->index }}, href: $el.href, scrollReader: true } })); }"
                            class="group relative flex flex-col items-center text-center w-full max-w-sm mx-auto sm:max-w-none rounded-[20px] px-4 sm:px-5 pt-4 pb-0 text-white overflow-hidden transition-all duration-300 {{ $isSelected ? 'bg-[#5B32F0] dark:bg-[#552EE6] ring-4 ring-[#C82E29] dark:ring-[#FB7185] shadow-[0_20px_42px_rgba(74,37,212,0.34)] -translate-y-1.5' : 'bg-[#3F21B5] dark:bg-[#311B8F] ring-1 ring-white/15 hover:bg-[#4B28D2] dark:hover:bg-[#3E23B0] hover:-translate-y-1 shadow-lg' }}"
                        >
                            <svg aria-hidden="true" class="pointer-events-none absolute -top-8 -right-8 w-32 h-32 text-white/10" viewBox="0 0 140 140" fill="none">
                                <circle cx="70" cy="70" r="64" stroke="currentColor" stroke-width="1.5" />
                                <circle cx="70" cy="70" r="46" stroke="currentColor" stroke-width="1.5" />
                                <circle cx="70" cy="70" r="28" stroke="currentColor" stroke-width="1.5" />
                            </svg>
                            <div
                                aria-hidden="true"
                                class="pointer-events-none absolute inset-x-0 bottom-0 h-20 opacity-30"
                                style="background-image: radial-gradient(rgba(255, 255, 255, 0.75) 1.25px, transparent 1.25px); background-size: 14px 14px;"
                            ></div>

                            <div class="relative z-10 w-full rounded-xl bg-[#E8EEFF] py-2 px-3 flex items-center justify-center gap-1.5 shadow-xs">
                                <span class="font-display text-base sm:text-lg font-extrabold text-[#172554] tracking-tight">
                                    {{ $issueCard['pill'] }}
                                </span>
                                @if($isSelected)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-[#5B32F0] text-white text-[10px] font-bold tracking-normal">
                                        &#10003; {{ __('Reading') }}
                                    </span>
                                @endif
                            </div>

                            <p class="relative z-10 mt-3 text-xs font-semibold text-white/95">
                                ({{ $issueCard['subtitle'] }})
                            </p>

                            <p class="relative z-10 mt-1.5 font-display text-xs sm:text-sm font-extrabold tracking-[0.02em] text-white leading-snug">
                                {{ $issueCard['focus'] }}
                            </p>

                            <p class="relative z-10 mt-2.5 text-xs font-medium leading-[1.58] text-white/95">
                                {{ $issueCard['card_desc'] }}
                            </p>

                            <div class="relative z-10 mt-auto pt-2 -mx-3 w-[calc(100%+1.5rem)] flex justify-center items-end">
                                <img
                                    src="{{ asset($issueCard['cutout']) }}?v=4"
                                    alt="{{ $issueCard['cutout_alt'] }}"
                                    width="360"
                                    height="520"
                                    class="w-auto h-46 sm:h-50 object-contain object-bottom block select-none origin-bottom transition-transform duration-300 ease-out group-hover:scale-105"
                                >
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- Scalloped Wave Divider --}}
        <div class="no-print w-full overflow-hidden leading-none bg-white dark:bg-[#131218]" aria-hidden="true">
            <svg class="w-full h-6 sm:h-8 text-[#FAF5EC] dark:text-[#1A1822] block" viewBox="0 0 1440 48" preserveAspectRatio="none" fill="currentColor">
                <path d="M0,0 L1440,0 L1440,22 Q1410,48 1380,22 T1320,22 T1260,22 T1200,22 T1140,22 T1080,22 T1020,22 T960,22 T900,22 T840,22 T780,22 T720,22 T660,22 T600,22 T540,22 T480,22 T420,22 T360,22 T300,22 T240,22 T180,22 T120,22 T60,22 T0,22 Z" />
            </svg>
        </div>

        {{-- ================================================================== --}}
        {{-- BAND 2: INTERACTIVE 5-PAGE DIGITAL MAGAZINE READER                 --}}
        {{-- ================================================================== --}}
        <section id="magazine-reader" class="max-w-5xl mx-auto px-4 sm:px-6 pt-8 pb-6 scroll-mt-20">
            <div class="no-print rounded-2xl bg-[#FAF5EC] dark:bg-[#1A1822] border border-[#E5DAC8] dark:border-[#312C45] p-4 sm:p-5 mb-7">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pb-4 border-b border-[#E5DAC8] dark:border-[#312C45]">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-wider text-[#5B32F0] dark:text-[#C4B5FD]">
                            {{ __('NOW READING') }} · {{ $currentIssue['issue_no'] }} {{ __('OF 04 (5 PAGES)') }}
                        </p>
                        <h2 class="font-display text-lg sm:text-xl font-extrabold text-[#141418] dark:text-[#F5F5F7]">
                            {{ $currentIssue['title'] }}
                        </h2>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <button
                            type="button"
                            @click="toggleReadAloud()"
                            :aria-pressed="(ttsState === 'playing').toString()"
                            :class="ttsState === 'playing'
                                ? 'bg-[#141418] text-white border-[#141418] dark:bg-[#F59E0B] dark:text-[#141418] dark:border-[#F59E0B]'
                                : 'bg-white dark:bg-[#242130] text-[#5B32F0] dark:text-[#DDD6FE] border-[#5B32F0] dark:border-[#A78BFA] hover:bg-[#F3EEFF] dark:hover:bg-[#2D2840]'"
                            class="inline-flex items-center justify-center gap-1.5 min-h-11 px-4 rounded-full border text-xs sm:text-sm font-bold transition-colors cursor-pointer"
                        >
                            <svg x-show="ttsState !== 'playing'" aria-hidden="true" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                                <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5" />
                                <path d="M15.54 8.46a5 5 0 0 1 0 7.07" />
                                <path d="M19.07 4.93a10 10 0 0 1 0 14.14" />
                            </svg>
                            <svg x-show="ttsState === 'playing'" x-cloak aria-hidden="true" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="currentColor">
                                <rect x="6" y="4" width="4.5" height="16" rx="1.2" />
                                <rect x="13.5" y="4" width="4.5" height="16" rx="1.2" />
                            </svg>
                            <span x-text="ttsState === 'playing' ? @js(__('Pause Audio')) : (ttsState === 'paused' ? @js(__('Resume Audio')) : @js(__('Read Aloud')))">
                                {{ __('Read Aloud') }}
                            </span>
                        </button>

                        <button
                            type="button"
                            x-show="ttsState !== 'idle'"
                            x-cloak
                            @click="cycleTtsRate()"
                            :aria-label="@js(__('Speech speed')) + ': ' + ttsRate + 'x'"
                            class="inline-flex items-center justify-center min-h-11 px-3 rounded-full border border-[#DFD5C5] dark:border-[#342F49] bg-white dark:bg-[#242130] text-xs font-extrabold text-[#141418] dark:text-[#F5F5F7] cursor-pointer"
                            x-text="ttsRate + 'x'"
                        ></button>

                        <button
                            type="button"
                            x-show="ttsState !== 'idle'"
                            x-cloak
                            @click="stopReadAloud()"
                            class="inline-flex items-center justify-center min-h-11 px-3.5 rounded-full border border-[#DC2626]/40 bg-white dark:bg-[#242130] text-xs sm:text-sm font-bold text-[#B91C1C] dark:text-[#FCA5A5] cursor-pointer"
                        >
                            {{ __('Stop') }}
                        </button>

                        <button
                            type="button"
                            @click="stopReadAloud(); showAllPages = !showAllPages"
                            class="inline-flex items-center justify-center min-h-11 px-4 rounded-full border border-[#6D5CE7] dark:border-[#A78BFA] bg-white dark:bg-[#242130] text-xs sm:text-sm font-bold text-[#141418] dark:text-[#F5F5F7] cursor-pointer"
                            x-text="showAllPages ? @js(__('Single Page View')) : @js(__('Read All 5 Pages'))"
                        >
                            {{ __('Read All 5 Pages') }}
                        </button>

                        <button
                            type="button"
                            @click="printMagazine()"
                            class="inline-flex items-center justify-center gap-1.5 min-h-11 px-4 rounded-full bg-[#5B32F0] text-white dark:bg-[#A78BFA] dark:text-[#141418] text-xs sm:text-sm font-bold cursor-pointer"
                        >
                            <span>{{ __('Print / Save PDF') }}</span>
                        </button>
                    </div>
                </div>

                <p
                    x-show="ttsError"
                    x-cloak
                    role="status"
                    class="mt-3 rounded-xl bg-[#FEF2F2] dark:bg-[#2E1A1E] border border-[#FECACA] dark:border-[#7F1D1D] px-3.5 py-2 text-xs sm:text-sm font-semibold text-[#991B1B] dark:text-[#FCA5A5]"
                    x-text="ttsError"
                ></p>

                <div
                    role="tablist"
                    aria-label="Digital magazine pages"
                    class="mt-4 grid grid-cols-2 sm:grid-cols-5 gap-2"
                >
                    @php
                        $magTabs = [
                            1 => __('01 · Cover & Vocab'),
                            2 => __('02 · Explanations'),
                            3 => __('03 · Infographics'),
                            4 => __('04 · Pros & Cons'),
                            5 => __('05 · Quiz & Award'),
                        ];
                    @endphp
                    @foreach($magTabs as $pNum => $pLabel)
                        <button
                            type="button"
                            role="tab"
                            id="mag-tab-{{ $pNum }}"
                            :aria-selected="(!showAllPages && page === {{ $pNum }}).toString()"
                            @click="setPage({{ $pNum }}, false)"
                            :class="(!showAllPages && page === {{ $pNum }})
                                ? 'bg-[#5B32F0] text-white shadow-sm'
                                : 'bg-white dark:bg-[#242130] text-[#141418] dark:text-[#F5F5F7] border border-[#DFD5C5] dark:border-[#342F49] hover:border-[#5B32F0]'"
                            class="inline-flex items-center justify-center min-h-11 px-3 rounded-xl text-xs sm:text-[13px] font-bold transition-colors cursor-pointer text-center"
                        >
                            {{ $pLabel }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="space-y-10">
                {{-- PAGE 01 / 05: COVER SPREAD, EDITORIAL & ENGLISH AI VOCABULARY --}}
                <article
                    x-show="showAllPages || page === 1"
                    aria-label="Magazine Page 1: Cover, Editorial, and English AI Vocabulary"
                    class="mag-page rounded-3xl overflow-hidden border border-[#E5DAC8] dark:border-[#312C45] bg-white dark:bg-[#1B1926] shadow-lg"
                >
                    <div class="bg-[#4422C5] text-white px-6 sm:px-10 pt-8 pb-0 relative overflow-hidden">
                        <svg aria-hidden="true" class="pointer-events-none absolute -top-12 -right-12 w-64 h-64 text-white/10" viewBox="0 0 200 200" fill="none">
                            <circle cx="100" cy="100" r="90" stroke="currentColor" stroke-width="2" />
                            <circle cx="100" cy="100" r="65" stroke="currentColor" stroke-width="2" />
                            <circle cx="100" cy="100" r="40" stroke="currentColor" stroke-width="2" />
                        </svg>

                        <div class="relative z-10 flex flex-wrap items-center justify-between gap-2 pb-5 border-b border-white/20 text-xs font-bold tracking-wider uppercase">
                            <span>ARKIVA EDU · {{ __('AI Learning E-Magazine') }}</span>
                            <span>{{ $currentIssue['issue_no'] }} · {{ __('PAGE 01 / 05') }}</span>
                        </div>

                        <div class="relative z-10 grid grid-cols-1 md:grid-cols-12 gap-6 lg:gap-8 items-end pt-5 sm:pt-6">
                            <div class="md:col-span-7 pb-7 sm:pb-8 space-y-3.5 self-center">
                                <span class="inline-block px-3.5 py-1 rounded-full bg-[#FEF3C7] text-[#92400E] text-xs font-extrabold">
                                    {{ $currentIssue['badge_edition'] }}
                                </span>

                                <h3 class="font-display font-extrabold leading-[1.1] text-white" style="font-size: clamp(1.75rem, 3.3vw, 2.55rem);">
                                    {{ $currentIssue['title'] }}
                                </h3>

                                <p class="text-sm sm:text-base text-white/95 font-medium leading-relaxed">
                                    {{ $currentIssue['deck'] }}
                                </p>

                                <div class="pt-2 grid grid-cols-2 sm:grid-cols-4 gap-2.5 text-left">
                                    @foreach($currentIssue['teasers'] as $tItem)
                                        <div class="rounded-xl bg-white/12 p-3 border border-white/15">
                                            <p class="font-display text-xs font-extrabold text-[#FDE68A]">{{ $tItem['p'] }}</p>
                                            <p class="text-xs font-semibold text-white mt-0.5">{{ $tItem['t'] }}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="md:col-span-5 relative flex justify-center items-end self-end">
                                <div
                                    aria-hidden="true"
                                    class="pointer-events-none absolute bottom-4 w-60 h-60 sm:w-72 sm:h-72 rounded-full bg-white/10 border border-white/15"
                                ></div>
                                <img
                                    src="{{ asset($currentIssue['cover_cutout']) }}?v=4"
                                    alt="{{ $currentIssue['cutout_alt'] }}"
                                    width="560"
                                    height="820"
                                    class="relative z-10 w-auto h-76 sm:h-88 md:h-[365px] lg:h-[395px] max-w-full object-contain object-bottom block select-none drop-shadow-[0_14px_28px_rgba(14,7,45,0.28)]"
                                >
                            </div>
                        </div>
                    </div>

                    {{-- Editorial Intro + English AI Vocabulary Spotlight (Replaces Group Box!) --}}
                    <div class="p-6 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                        <div class="lg:col-span-6 space-y-3.5">
                            <p class="text-xs font-extrabold uppercase tracking-wider text-[#5B32F0] dark:text-[#C4B5FD]">
                                {{ __("EDITOR'S INTRODUCTION") }}
                            </p>
                            <h4 class="font-display text-xl sm:text-2xl font-extrabold text-[#141418] dark:text-[#F5F5F7] leading-snug">
                                {{ $currentIssue['editorial_heading'] }}
                            </h4>
                            <p class="text-sm sm:text-[15px] text-[#3F3F46] dark:text-[#D4D2DF] leading-relaxed">
                                {{ $currentIssue['editorial_p1'] }}
                            </p>
                            <p class="text-sm sm:text-[15px] text-[#3F3F46] dark:text-[#D4D2DF] leading-relaxed">
                                {{ $currentIssue['editorial_p2'] }}
                            </p>
                        </div>

                        <div class="lg:col-span-6 rounded-2xl bg-[#FAF5EC] dark:bg-[#242134] border border-[#E5DAC8] dark:border-[#3A3452] p-5 sm:p-6 space-y-3.5">
                            <div class="flex items-center justify-between gap-2">
                                <p class="font-display text-sm font-extrabold uppercase tracking-wide text-[#5B32F0] dark:text-[#C4B5FD]">
                                    {{ __('AI ENGLISH VOCABULARY IN THIS ISSUE') }}
                                </p>
                                <span class="px-2.5 py-0.5 rounded-full bg-[#ECE4FF] dark:bg-[#352C57] text-[#3B1D9E] dark:text-[#DDD6FE] text-[11px] font-bold">
                                    {{ __('4 Key Terms') }}
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                @foreach($currentIssue['vocab'] as $vItem)
                                    <div class="rounded-xl bg-white dark:bg-[#181624] p-3.5 border border-[#E5DAC8] dark:border-[#342F49]">
                                        <div class="flex items-baseline justify-between gap-2">
                                            <p class="font-display text-sm font-extrabold text-[#141418] dark:text-[#F5F5F7]">
                                                {{ $vItem['term'] }}
                                            </p>
                                            <span class="text-[11px] italic font-semibold text-[#5B32F0] dark:text-[#A78BFA]">
                                                {{ $vItem['pos'] }}
                                            </span>
                                        </div>
                                        <p class="mt-1 text-xs text-[#52525B] dark:text-[#C4C2CE] leading-relaxed">
                                            {{ $vItem['def'] }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </article>

                {{-- PAGE 02 / 05: EXPLANATIONS --}}
                <article
                    x-show="showAllPages || page === 2"
                    style="display: none;"
                    aria-label="Magazine Page 2: Explanations and Mechanisms"
                    class="mag-page rounded-3xl overflow-hidden border border-[#E5DAC8] dark:border-[#312C45] bg-white dark:bg-[#1B1926] shadow-lg p-6 sm:p-10 space-y-8"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-[#E5DAC8] dark:border-[#312C45] text-xs font-extrabold uppercase tracking-wider text-[#5B32F0] dark:text-[#C4B5FD]">
                        <span>{{ $currentIssue['issue_no'] }} · {{ __('DEEP-DIVE EXPLANATION') }}</span>
                        <span>{{ __('PAGE 02 / 05') }}</span>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <div class="lg:col-span-7 space-y-4">
                            <h3 class="font-display text-2xl sm:text-3xl font-extrabold text-[#141418] dark:text-[#F5F5F7] leading-tight">
                                {{ $p2['heading'] }}
                            </h3>
                            <p class="text-sm sm:text-[15px] text-[#3F3F46] dark:text-[#D4D2DF] leading-relaxed">
                                {{ $p2['p1'] }}
                            </p>
                            <p class="text-sm sm:text-[15px] text-[#3F3F46] dark:text-[#D4D2DF] leading-relaxed">
                                {{ $p2['p2'] }}
                            </p>
                        </div>

                        <div class="lg:col-span-5 rounded-2xl overflow-hidden bg-[#FAF5EC] dark:bg-[#242134] border border-[#E5DAC8] dark:border-[#3A3452]">
                            <img
                                src="{{ asset($p2['photo']) }}"
                                alt="{{ $p2['photo_alt'] }}"
                                width="600"
                                height="360"
                                class="w-full h-48 object-cover"
                            >
                            <div class="p-4">
                                <p class="font-display text-sm font-bold text-[#141418] dark:text-[#F5F5F7]">
                                    {{ $p2['photo_title'] }}
                                </p>
                                <p class="mt-1 text-xs text-[#52525B] dark:text-[#C4C2CE]">
                                    {{ $p2['photo_caption'] }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="font-display text-lg sm:text-xl font-extrabold text-[#141418] dark:text-[#F5F5F7] mb-4">
                            {{ $p2['cards_heading'] }}
                        </h4>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($p2['cards'] as $cItem)
                                <div class="rounded-2xl border p-5 {{ $cItem['bg'] }}">
                                    <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-bold {{ $cItem['pill'] }}">
                                        {{ $cItem['tag'] }}
                                    </span>
                                    <p class="font-display mt-2.5 text-base font-extrabold text-[#141418] dark:text-[#F5F5F7]">
                                        {{ $cItem['title'] }}
                                    </p>
                                    <p class="mt-1.5 text-xs sm:text-sm text-[#3F3F46] dark:text-[#D4D2DF] leading-relaxed">
                                        {{ $cItem['body'] }}
                                    </p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </article>

                {{-- PAGE 03 / 05: VERIFIED FACTS & INFOGRAPHICS --}}
                <article
                    x-show="showAllPages || page === 3"
                    style="display: none;"
                    aria-label="Magazine Page 3: Verified Facts and Infographics"
                    class="mag-page rounded-3xl overflow-hidden border border-[#E5DAC8] dark:border-[#312C45] bg-white dark:bg-[#1B1926] shadow-lg p-6 sm:p-10 space-y-8"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-[#E5DAC8] dark:border-[#312C45] text-xs font-extrabold uppercase tracking-wider text-[#5B32F0] dark:text-[#C4B5FD]">
                        <span>{{ $currentIssue['issue_no'] }} · {{ __('VERIFIED FACTS & INFOGRAPHICS') }}</span>
                        <span>{{ __('PAGE 03 / 05') }}</span>
                    </div>

                    <div>
                        <h3 class="font-display text-2xl sm:text-3xl font-extrabold text-[#141418] dark:text-[#F5F5F7]">
                            {{ $p3['heading'] }}
                        </h3>
                        <p class="mt-2 text-sm sm:text-[15px] text-[#52525B] dark:text-[#C4C2CE]">
                            {{ $p3['sub'] }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                        <div class="lg:col-span-7 rounded-2xl bg-[#FAF5EC] dark:bg-[#242134] border border-[#E5DAC8] dark:border-[#3A3452] p-6 flex flex-col justify-between">
                            <div>
                                <p class="text-xs font-extrabold uppercase tracking-wider text-[#5B32F0] dark:text-[#C4B5FD]">
                                    {{ $p3['chart_eyebrow'] }}
                                </p>
                                <h4 class="font-display mt-1 text-lg sm:text-xl font-extrabold text-[#141418] dark:text-[#F5F5F7]">
                                    {{ $p3['chart_question'] }}
                                </h4>

                                <div class="mt-6 space-y-5">
                                    @foreach($p3['bars'] as $bar)
                                        <div>
                                            <div class="flex justify-between gap-2 text-xs sm:text-sm font-bold text-[#141418] dark:text-[#F5F5F7] mb-1.5">
                                                <span>{{ $bar['label'] }}</span>
                                                <span class="shrink-0">{{ $bar['value_text'] }}</span>
                                            </div>
                                            <div class="w-full h-7 rounded-xl bg-white dark:bg-[#171522] border border-[#D6CCBA] dark:border-[#383250] p-1">
                                                <div class="h-full rounded-lg {{ $bar['color'] }}" style="width: {{ $bar['width'] }};"></div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <p class="mt-6 pt-3 border-t border-black/10 dark:border-white/10 text-xs text-[#52525B] dark:text-[#C4C2CE]">
                                {{ $p3['chart_source'] }}
                            </p>
                        </div>

                        <div class="lg:col-span-5 flex flex-col gap-4">
                            <div class="flex-1 rounded-2xl bg-[#4422C5] text-white p-6">
                                <p class="text-xs font-extrabold uppercase tracking-wider text-[#FDE68A]">
                                    {{ $p3['stat1_eyebrow'] }}
                                </p>
                                <p class="font-display mt-2 text-4xl font-extrabold">
                                    {{ $p3['stat1_big'] }}
                                </p>
                                <p class="mt-2 text-xs sm:text-sm text-white/95 leading-relaxed">
                                    {{ $p3['stat1_desc'] }}
                                </p>
                            </div>

                            <div class="flex-1 rounded-2xl bg-[#EEF9EB] dark:bg-[#162619] border border-[#C6E9BE] dark:border-[#25442B] p-6">
                                <p class="text-xs font-extrabold uppercase tracking-wider text-[#14532D] dark:text-[#86EFAC]">
                                    {{ $p3['stat2_eyebrow'] }}
                                </p>
                                <p class="font-display mt-2 text-4xl font-extrabold text-[#14532D] dark:text-[#BBF7D0]">
                                    {{ $p3['stat2_big'] }}
                                </p>
                                <p class="mt-2 text-xs sm:text-sm text-[#141418] dark:text-[#E4E4E7] leading-relaxed">
                                    {{ $p3['stat2_desc'] }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-[#E5DAC8] dark:border-[#3A3452] bg-white dark:bg-[#211E2E] p-6">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-[#5B32F0] dark:text-[#C4B5FD]">
                            {{ $p3['steps_eyebrow'] }}
                        </p>
                        <h4 class="font-display mt-1 text-lg font-extrabold text-[#141418] dark:text-[#F5F5F7]">
                            {{ $p3['steps_title'] }}
                        </h4>

                        <div class="mt-5 grid grid-cols-1 sm:grid-cols-4 gap-3">
                            @foreach($p3['steps'] as $st)
                                <div class="rounded-xl bg-[#FAF5EC] dark:bg-[#171522] p-4 border border-[#E5DAC8] dark:border-[#342F49]">
                                    <span class="font-display text-lg font-extrabold text-[#5B32F0] dark:text-[#A78BFA]">{{ $st['s'] }}</span>
                                    <p class="font-display text-sm font-bold text-[#141418] dark:text-[#F5F5F7] mt-1">{{ $st['t'] }}</p>
                                    <p class="text-xs text-[#52525B] dark:text-[#C4C2CE] mt-1">{{ $st['d'] }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </article>

                {{-- PAGE 04 / 05: CRITICAL ARGUMENTS --}}
                <article
                    x-show="showAllPages || page === 4"
                    style="display: none;"
                    aria-label="Magazine Page 4: Arguments and Counterarguments"
                    class="mag-page rounded-3xl overflow-hidden border border-[#E5DAC8] dark:border-[#312C45] bg-white dark:bg-[#1B1926] shadow-lg p-6 sm:p-10 space-y-8"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-[#E5DAC8] dark:border-[#312C45] text-xs font-extrabold uppercase tracking-wider text-[#5B32F0] dark:text-[#C4B5FD]">
                        <span>{{ $currentIssue['issue_no'] }} · {{ __('CRITICAL ARGUMENTS') }}</span>
                        <span>{{ __('PAGE 04 / 05') }}</span>
                    </div>

                    <div class="max-w-3xl">
                        <h3 class="font-display text-2xl sm:text-3xl font-extrabold text-[#141418] dark:text-[#F5F5F7]">
                            {{ $p4['heading'] }}
                        </h3>
                        <p class="mt-2 text-sm sm:text-[15px] text-[#3F3F46] dark:text-[#D4D2DF] leading-relaxed">
                            {{ $p4['intro'] }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="rounded-2xl border-2 border-[#15803D] bg-[#F0FDF4] dark:bg-[#0B2918] dark:border-[#22C55E] p-6 space-y-4">
                            <span class="inline-block px-3 py-1 rounded-full bg-[#15803D] text-white text-xs font-extrabold">
                                {{ __('SUPPORTING ARGUMENTS') }}
                            </span>
                            <h4 class="font-display text-xl font-extrabold text-[#14532D] dark:text-[#BBF7D0]">
                                {{ $p4['for_title'] }}
                            </h4>
                            <ul class="space-y-3 text-xs sm:text-sm text-[#141418] dark:text-[#E4E4E7] leading-relaxed">
                                @foreach($p4['for_points'] as $fp)
                                    <li><strong>{{ $fp['b'] }}</strong> {{ $fp['t'] }}</li>
                                @endforeach
                            </ul>
                        </div>

                        <div class="rounded-2xl border-2 border-[#B91C1C] bg-[#FEF2F2] dark:bg-[#2E1014] dark:border-[#F87171] p-6 space-y-4">
                            <span class="inline-block px-3 py-1 rounded-full bg-[#B91C1C] text-white text-xs font-extrabold">
                                {{ __('COUNTERARGUMENTS & LIMITS') }}
                            </span>
                            <h4 class="font-display text-xl font-extrabold text-[#7F1D1D] dark:text-[#FECACA]">
                                {{ $p4['against_title'] }}
                            </h4>
                            <ul class="space-y-3 text-xs sm:text-sm text-[#141418] dark:text-[#E4E4E7] leading-relaxed">
                                @foreach($p4['against_points'] as $ap)
                                    <li><strong>{{ $ap['b'] }}</strong> {{ $ap['t'] }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-[#FAF5EC] dark:bg-[#242134] border border-[#E5DAC8] dark:border-[#3A3452] p-6">
                        <p class="text-xs font-extrabold uppercase tracking-wider text-[#5B32F0] dark:text-[#C4B5FD]">
                            {{ __('EDITORIAL TAKEAWAY') }}
                        </p>
                        <p class="mt-1.5 font-display text-base sm:text-lg font-bold text-[#141418] dark:text-[#F5F5F7]">
                            {{ $p4['verdict'] }}
                        </p>
                    </div>
                </article>

                {{-- PAGE 05 / 05: COMPARISON TABLE, 4-Q QUIZ + PNG AWARD & SOURCES --}}
                <article
                    x-show="showAllPages || page === 5"
                    style="display: none;"
                    aria-label="Magazine Page 5: Action Table, Comprehension Quiz, PNG Certificate, and Sources"
                    class="mag-page rounded-3xl overflow-hidden border border-[#E5DAC8] dark:border-[#312C45] bg-white dark:bg-[#1B1926] shadow-lg p-6 sm:p-10 space-y-8"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-[#E5DAC8] dark:border-[#312C45] text-xs font-extrabold uppercase tracking-wider text-[#5B32F0] dark:text-[#C4B5FD]">
                        <span>{{ $currentIssue['issue_no'] }} · {{ __('PRACTICAL GUIDE, QUIZ & PNG AWARD') }}</span>
                        <span>{{ __('PAGE 05 / 05') }}</span>
                    </div>

                    <div>
                        <h3 class="font-display text-2xl sm:text-3xl font-extrabold text-[#141418] dark:text-[#F5F5F7]">
                            {{ $p5['table_heading'] }}
                        </h3>
                        <div class="mt-4 overflow-x-auto rounded-2xl border border-[#E5DAC8] dark:border-[#3A3452]">
                            <table class="w-full text-left border-collapse text-xs sm:text-sm">
                                <thead>
                                    <tr class="bg-[#FAF5EC] dark:bg-[#242134] text-[#141418] dark:text-[#F5F5F7]">
                                        <th class="p-4 font-display font-extrabold border-b border-[#E5DAC8] dark:border-[#3A3452]">{{ $p5['col1'] }}</th>
                                        <th class="p-4 font-display font-extrabold border-b border-[#E5DAC8] dark:border-[#3A3452] {{ $p5['col2_tone'] }}">{{ $p5['col2'] }}</th>
                                        <th class="p-4 font-display font-extrabold border-b border-[#E5DAC8] dark:border-[#3A3452] {{ $p5['col3_tone'] }}">{{ $p5['col3'] }}</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#E5DAC8] dark:divide-[#3A3452] text-[#27272A] dark:text-[#E4E4E7]">
                                    @foreach($p5['rows'] as $row)
                                        <tr>
                                            <td class="p-4 font-bold">{{ $row[0] }}</td>
                                            <td class="p-4">{{ $row[1] }}</td>
                                            <td class="p-4">{{ $row[2] }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div id="mag-quiz-award" class="no-print rounded-3xl bg-[#ECE4FF] dark:bg-[#241E3D] p-5 sm:p-7 space-y-5 scroll-mt-24">
                        <div>
                            <span class="inline-block px-3 py-0.5 rounded-full bg-[#5B32F0] text-white text-xs font-extrabold">
                                {{ $currentIssue['issue_no'] }} · {{ __('COMPREHENSION CHECK') }}
                            </span>
                            <h4 class="font-display mt-2 text-xl sm:text-2xl font-extrabold text-[#141418] dark:text-[#F5F5F7]">
                                {{ __('Answer All 4 Questions to Unlock Your :issue PNG Certificate', ['issue' => $currentIssue['issue_no']]) }}
                            </h4>
                        </div>

                        <div x-show="quizError" style="display: none;" role="alert" class="rounded-xl border border-[#B91C1C] bg-[#FEF2F2] text-[#991B1B] dark:bg-[#450A0A] dark:text-[#FCA5A5] px-4 py-3 text-sm font-bold" x-text="quizError"></div>

                        <div class="space-y-4 text-xs sm:text-sm">
                            @foreach($quizItems as $qIdx => $qObj)
                                @php $qKey = 'q'.($qIdx + 1); @endphp
                                <fieldset class="rounded-2xl bg-white dark:bg-[#181624] p-4 space-y-2">
                                    <legend class="font-bold text-[#141418] dark:text-[#F5F5F7]">{{ $qObj['q'] }}</legend>
                                    <div class="flex flex-wrap gap-2.5 pt-1">
                                        @foreach($qObj['options'] as $optKey => $optLabel)
                                            <label class="inline-flex items-center gap-2 min-h-11 px-3.5 rounded-xl border border-[#D4C4FC] dark:border-[#3E3566] cursor-pointer">
                                                <input type="radio" name="mag_{{ $currentIssue['slug'] }}_{{ $qKey }}" value="{{ $optKey }}" x-model="quizAnswers.{{ $qKey }}" class="accent-[#5B32F0]">
                                                <span>{{ $optLabel }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </fieldset>
                            @endforeach
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button
                                type="button"
                                @click="submitQuiz()"
                                class="inline-flex items-center justify-center min-h-11 px-6 rounded-full bg-[#5B32F0] text-white text-sm font-bold cursor-pointer"
                            >
                                {{ __('Finish Quiz & Unlock PNG Award') }}
                            </button>

                            <button
                                x-show="quizSubmitted"
                                style="display: none;"
                                type="button"
                                @click="resetQuiz()"
                                class="inline-flex items-center justify-center min-h-11 px-5 rounded-full bg-white dark:bg-[#181624] border border-[#6D5CE7] text-sm font-bold text-[#141418] dark:text-[#F5F5F7] cursor-pointer"
                            >
                                {{ __('Retry Quiz') }}
                            </button>

                            <p
                                x-show="quizSubmitted"
                                style="display: none;"
                                role="status"
                                aria-live="polite"
                                class="text-sm font-extrabold text-[#3B1D9E] dark:text-[#DDD6FE]"
                                x-text="`${@js(__('Score:'))} ${quizScore()} / 4 ${@js(__('correct!'))} (${@js(__('Key:'))} ${@js($p5['key_summary'])})`"
                            ></p>
                        </div>

                        <div
                            x-show="quizSubmitted"
                            style="display: none;"
                            x-data="stageAwardCard(@js($readerAwardConfig))"
                            x-effect="if (quizSubmitted) { $nextTick(() => drawCertificate()) }"
                            class="mt-5 rounded-3xl border-2 border-[#F59E0B] bg-white dark:bg-[#1E1C2A] p-5 sm:p-7 shadow-lg"
                        >
                            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                                <div class="lg:col-span-5 space-y-4">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FEF3C7] text-[#92400E] text-xs font-extrabold">
                                        &#9733; {{ __('E-Magazine Reader Award Unlocked!') }}
                                    </span>

                                    <h5 class="font-display text-xl sm:text-2xl font-extrabold text-[#141418] dark:text-[#F5F5F7] leading-snug">
                                        {{ $p5['award_title'] }}
                                    </h5>

                                    <p class="text-xs sm:text-sm text-[#4A4A55] dark:text-[#C8C6D4]">
                                        {{ __('Enter your name below to personalize and download your high-resolution PNG certificate for this AI E-Magazine edition.') }}
                                    </p>

                                    <div>
                                        <label for="mag-award-name" class="block text-xs font-bold text-[#141418] dark:text-[#F5F5F7] mb-1.5">
                                            {{ __('Name on Award') }}
                                        </label>
                                        <input
                                            id="mag-award-name"
                                            type="text"
                                            maxlength="60"
                                            x-model="recipientName"
                                            @input="drawCertificate()"
                                            placeholder="{{ __('Your Name') }}"
                                            class="w-full min-h-11 px-4 py-2.5 rounded-xl border border-[#78716C] dark:border-[#9CA3AF] bg-[#FAF7F0] dark:bg-[#131218] text-sm font-semibold text-[#141418] dark:text-[#F5F5F7]"
                                        >
                                    </div>

                                    <div class="flex flex-wrap items-center gap-3 pt-1">
                                        <button
                                            type="button"
                                            @click="downloadPng()"
                                            class="inline-flex items-center justify-center gap-2 min-h-11 px-6 rounded-full bg-[#5B32F0] hover:bg-[#4B28D2] text-white dark:bg-[#A78BFA] dark:text-[#141418] text-sm font-bold shadow-sm transition-colors cursor-pointer"
                                        >
                                            <svg aria-hidden="true" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                                                <polyline points="7 10 12 15 17 10" />
                                                <line x1="12" y1="15" x2="12" y2="3" />
                                            </svg>
                                            <span>{{ __('Download Award (PNG)') }}</span>
                                        </button>

                                        <span
                                            x-show="downloaded"
                                            style="display: none;"
                                            role="status"
                                            aria-live="polite"
                                            class="inline-flex items-center gap-1 text-xs font-bold text-[#15803D] dark:text-[#86EFAC]"
                                        >
                                            &#10003; {{ __('PNG award downloaded!') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="lg:col-span-7">
                                    <canvas
                                        x-ref="certCanvas"
                                        width="1600"
                                        height="1120"
                                        role="img"
                                        aria-label="Digital Magazine Reader Award PNG preview"
                                        class="w-full h-auto rounded-2xl border border-[#E5DAC8] dark:border-[#342F49] shadow-md block bg-[#FAF5EC]"
                                    ></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-[#FAF5EC] dark:bg-[#242134] border border-[#E5DAC8] dark:border-[#3A3452] p-6 space-y-3">
                        <h4 class="font-display text-base sm:text-lg font-extrabold text-[#141418] dark:text-[#F5F5F7]">
                            {{ __('References & Reliable Sources') }} ({{ $currentIssue['issue_no'] }})
                        </h4>
                        <ol class="list-decimal pl-5 space-y-2 text-xs sm:text-sm text-[#3F3F46] dark:text-[#D4D2DF]">
                            @foreach($p5['sources'] as $srcLine)
                                <li>{{ $srcLine }}</li>
                            @endforeach
                        </ol>
                    </div>
                </article>

                {{-- Bottom Page-Turn & Next-Edition Controls --}}
                <div x-show="!showAllPages" class="no-print flex flex-wrap items-center justify-between gap-4 pt-2">
                    <button
                        type="button"
                        @click="stepPage(-1)"
                        :disabled="page <= 1"
                        class="inline-flex items-center justify-center gap-2 min-h-11 px-5 rounded-full border border-[#6D5CE7] bg-white dark:bg-[#242130] text-sm font-bold text-[#141418] dark:text-[#F5F5F7] disabled:opacity-40 cursor-pointer disabled:cursor-not-allowed"
                    >
                        &larr; {{ __('Previous Page') }}
                    </button>

                    <span class="font-display text-sm font-extrabold text-[#5B32F0] dark:text-[#C4B5FD]" x-text="`${@js($currentIssue['issue_no'])} · ${@js(__('Page'))} ${page} ${@js(__('of 5'))}`">
                        {{ $currentIssue['issue_no'] }} · {{ __('Page') }} 1 {{ __('of 5') }}
                    </span>

                    <button
                        type="button"
                        @click="stepPage(1)"
                        :disabled="page >= 5"
                        class="inline-flex items-center justify-center gap-2 min-h-11 px-5 rounded-full bg-[#5B32F0] text-white dark:bg-[#A78BFA] dark:text-[#141418] text-sm font-bold disabled:opacity-40 cursor-pointer disabled:cursor-not-allowed"
                    >
                        {{ __('Next Page') }} &rarr;
                    </button>
                </div>
            </div>
        </section>

        {{-- ================================================================== --}}
        {{-- BAND 3: DRAGGABLE 5-CARD ISSUE SPREAD CAROUSEL (carousel-07)        --}}
        {{-- ================================================================== --}}
        <section
            class="no-print w-full py-14 sm:py-18 overflow-hidden select-none"
            x-data="stackedCarousel({{ count($carouselPages) }}, 0)"
            @keydown.left.stop.prevent="prev()"
            @keydown.right.stop.prevent="next()"
        >
            <div class="max-w-xl mx-auto px-4 sm:px-6 text-center mb-6">
                <p class="text-xs font-extrabold uppercase tracking-wider text-[#5B32F0] dark:text-[#C4B5FD]">
                    {{ $currentIssue['issue_no'] }} · {{ __('5-PAGE ISSUE AT A GLANCE') }}
                </p>
                <h2 class="font-display mt-1 text-2xl sm:text-4xl font-extrabold text-[#141418] dark:text-[#F5F5F7]">
                    {{ __('Swipe Through All 5 Magazine Pages') }}
                </h2>
                <p class="mt-2 text-sm sm:text-base text-[#52525B] dark:text-[#C4C2CE]">
                    {{ __('Drag the cards left or right to preview every spread inside this edition.') }}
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
                    aria-label="Draggable 5-page magazine preview carousel"
                ></div>

                @foreach($carouselPages as $idx => $card)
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
                                <p class="font-display text-2xl font-extrabold {{ $card['numColor'] }}">{{ $card['num'] }}</p>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $card['badgeClass'] }}">
                                    {{ $card['badge'] }}
                                </span>
                            </div>
                            <h3 class="font-display mt-1.5 text-base sm:text-lg font-extrabold {{ $card['titleColor'] }} line-clamp-2">
                                {{ $card['title'] }}
                            </h3>
                            <p class="mt-1.5 text-xs leading-relaxed {{ $card['descColor'] }} line-clamp-3">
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

            <div class="mt-4 flex flex-col items-center justify-center gap-3">
                <div class="flex items-center justify-center gap-3">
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

                    <div class="flex items-center gap-1.5" role="group" aria-label="Select magazine preview card">
                        @foreach($carouselPages as $idx => $card)
                            <button
                                type="button"
                                @click="goTo({{ $idx }})"
                                :aria-label="'Preview Page {{ $idx + 1 }}: {{ $card['title'] }}'"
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

                <button
                    type="button"
                    @click="setPage(activeIndex() + 1, true)"
                    class="inline-flex items-center justify-center min-h-11 px-6 rounded-full bg-[#5B32F0] text-white dark:bg-[#A78BFA] dark:text-[#141418] text-sm font-bold cursor-pointer"
                    x-text="`${@js(__('Open Page'))} 0${activeIndex() + 1} ${@js(__('in Reader'))}`"
                >
                    {{ __('Open Page') }} 01 {{ __('in Reader') }}
                </button>
            </div>
        </section>

        {{-- Floating Read Aloud mini-bar (visible only while actively reading or paused) --}}
        <div
            x-show="ttsState !== 'idle'"
            x-cloak
            role="region"
            aria-label="{{ __('Read Aloud') }}"
            class="no-print fixed bottom-5 left-4 right-20 sm:right-auto sm:left-5 z-40 flex items-center gap-2 rounded-full bg-[#181524] text-white border border-[#3B3358] shadow-xl pl-4 pr-2 py-1.5"
        >
            <span
                aria-hidden="true"
                :class="ttsState === 'playing' ? 'bg-[#34D399] tts-wave-dot' : 'bg-[#FBBF24]'"
                class="w-2.5 h-2.5 rounded-full shrink-0"
            ></span>
            <span class="text-xs sm:text-sm font-bold truncate max-w-[165px] sm:max-w-none">
                <span x-text="ttsState === 'playing' ? @js(__('Reading aloud')) : @js(__('Audio paused'))"></span>
                <span class="text-[#C4B5FD] ml-1" x-text="ttsTotal ? `${ttsIndex + 1}/${ttsTotal}` : ''"></span>
            </span>
            <button
                type="button"
                @click="toggleReadAloud()"
                :aria-label="ttsState === 'playing' ? @js(__('Pause Audio')) : @js(__('Resume Audio'))"
                class="inline-flex items-center justify-center min-h-11 min-w-11 rounded-full bg-[#5B32F0] hover:bg-[#6D46F5] text-white transition-colors cursor-pointer shrink-0"
            >
                <svg x-show="ttsState === 'playing'" aria-hidden="true" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                    <rect x="6" y="4" width="4.5" height="16" rx="1.2" />
                    <rect x="13.5" y="4" width="4.5" height="16" rx="1.2" />
                </svg>
                <svg x-show="ttsState !== 'playing'" aria-hidden="true" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                    <polygon points="7 4 20 12 7 20 7 4" />
                </svg>
            </button>
            <button
                type="button"
                @click="cycleTtsRate()"
                :aria-label="@js(__('Speech speed')) + ': ' + ttsRate + 'x'"
                class="inline-flex items-center justify-center min-h-11 px-2.5 rounded-full bg-white/10 hover:bg-white/20 text-xs font-extrabold text-white transition-colors cursor-pointer shrink-0"
                x-text="ttsRate + 'x'"
            ></button>
            <button
                type="button"
                @click="stopReadAloud()"
                aria-label="{{ __('Stop') }}"
                class="inline-flex items-center justify-center min-h-11 min-w-11 rounded-full bg-white/10 hover:bg-[#DC2626] text-white transition-colors cursor-pointer shrink-0"
            >
                <svg aria-hidden="true" class="w-4 h-4" viewBox="0 0 24 24" fill="currentColor">
                    <rect x="6" y="6" width="12" height="12" rx="1.5" />
                </svg>
            </button>
        </div>
    </div>
</x-layouts.student>
