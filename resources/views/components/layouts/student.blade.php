<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ isset($title) ? $title.' | '.config('app.name', 'Arkiva Edu') : config('app.name', 'Arkiva Edu').' · '.__('AI Learning E-Magazine') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <script>
        (function () {
            const saved = localStorage.getItem('theme');
            if (saved === 'dark') {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @if(config('app.static_export'))
        <style>[x-cloak="x-cloak"],[x-cloak=""] { display: none !important; }</style>
    @else
        @livewireStyles
    @endif
</head>
<body
    class="min-h-full flex flex-col bg-white text-[#141418] dark:bg-[#131218] dark:text-[#F5F5F7] antialiased"
    x-data="{
        menuOpen: false,
        fabOpen: false,
        darkMode: document.documentElement.classList.contains('dark'),
        toggleTheme() {
            this.darkMode = !this.darkMode;
            document.documentElement.classList.toggle('dark', this.darkMode);
            localStorage.setItem('theme', this.darkMode ? 'dark' : 'light');
        },
        jumpMagPage(p) {
            this.menuOpen = false;
            this.fabOpen = false;
            window.dispatchEvent(new CustomEvent('mag-goto', { detail: p }));
        },
        triggerMagPrint() {
            this.menuOpen = false;
            this.fabOpen = false;
            window.dispatchEvent(new CustomEvent('mag-print'));
        }
    }"
    @keydown.escape.window="menuOpen = false; fabOpen = false"
>
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-60 focus:min-h-11 focus:px-5 focus:py-2.5 focus:rounded-full focus:bg-[#5B32F0] focus:text-white font-semibold"
    >
        {{ __('Skip to main content') }}
    </a>

    @php
        $rawName = trim((string) config('app.name', 'Arkiva Edu'));
        $parts = preg_split('/\s+/', $rawName, 2) ?: [$rawName];
        $allIssues = \App\Support\AiMagazineCatalog::all();
        $activeIssueSlug = $activeSlug ?? request()->route('issueSlug') ?? 'ai-foundations';
        $homeHref = \App\Support\AiMagazineCatalog::issueUrl('ai-foundations');
        $fxByIndex = ['glow', 'spin', 'plane', 'drop'];
        $liquidNavItems = [];
        $initialNavIdx = 0;
        foreach (array_values($allIssues) as $idx => $iss) {
            if ($iss['slug'] === $activeIssueSlug) {
                $initialNavIdx = $idx;
            }
            $liquidNavItems[] = [
                'slug' => $iss['slug'],
                'label' => $iss['nav_label'],
                'short' => sprintf('%02d', $idx + 1),
                'href' => \App\Support\AiMagazineCatalog::issueUrl($iss['slug']),
                'fx' => $fxByIndex[$idx] ?? 'pop',
            ];
        }
    @endphp

    <header class="bg-[#FAF5EC] dark:bg-[#1A1822] border-b border-[#EFE6D8] dark:border-[#2C2838] sticky top-0 z-50 overflow-x-clip">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-2 lg:py-0 lg:h-18 flex flex-wrap lg:flex-nowrap items-center justify-between gap-y-2 gap-x-3">
            <a
                href="{{ $homeHref }}"
                @click="if (!$event.metaKey && !$event.ctrlKey && !$event.shiftKey && !$event.altKey && $event.button === 0) { $event.preventDefault(); window.dispatchEvent(new CustomEvent('liquid-nav-go', { detail: { index: 0, href: $el.href, scrollReader: false } })); }"
                class="order-1 inline-flex items-center gap-2.5 min-h-11 px-1 shrink-0"
            >
                <img
                    src="{{ asset('images/arkiva-logo-icon.png') }}"
                    alt=""
                    width="44"
                    height="42"
                    class="h-10 sm:h-11 w-auto object-contain dark:bg-[#FAF5EC] dark:p-1 dark:rounded-xl"
                >
                <span class="font-display text-xl sm:text-2xl font-extrabold tracking-tight leading-none">
                    <span class="text-[#3E1959] dark:text-[#EDE9FE]">{{ $parts[0] }}</span>@if(isset($parts[1]))<span class="ml-1 text-[#C82E29] dark:text-[#FB7185]">{{ $parts[1] }}</span>@endif
                </span>
            </a>

            <div class="order-3 w-full flex justify-center lg:order-2 lg:w-auto">
                <nav
                    x-data="liquidNavbar({ items: @js($liquidNavItems), initialActive: {{ $initialNavIdx }} })"
                    class="nimbus-nav"
                    :data-tone="tone"
                    :data-gl="glMode"
                    aria-label="{{ __('Main navigation') }}"
                    @keydown="onKeyDown($event)"
                >
                    <canvas class="nimbus-water" x-ref="waterCanvas" aria-hidden="true"></canvas>
                    <span class="nimbus-drop" x-ref="fallbackDrop" aria-hidden="true"></span>

                    @foreach($liquidNavItems as $idx => $navItem)
                        <a
                            href="{{ $navItem['href'] }}"
                            class="nimbus-item"
                            data-covered="{{ $idx === $initialNavIdx ? 'true' : 'false' }}"
                            :aria-current="current === {{ $idx }} ? 'page' : null"
                            aria-label="{{ $navItem['label'] }}"
                            @click="onItemClick($event, {{ $idx }})"
                        >
                            <span class="nv-ico" aria-hidden="true">
                                @if($idx === 0)
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M3.5 11.2 12 4l8.5 7.2" />
                                        <path d="M6 9.6V20h12V9.6" />
                                        <path class="nv-door" d="M10 20v-5h4v5Z" />
                                    </svg>
                                @elseif($idx === 1)
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <circle cx="12" cy="12" r="8.5" />
                                        <path d="M3.5 12h17M12 3.5c2.6 2.4 2.6 14.6 0 17M12 3.5c-2.6 2.4-2.6 14.6 0 17" />
                                    </svg>
                                @elseif($idx === 2)
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M21 12.2 3.6 5.4l2.7 6.8-2.7 6.4L21 12.2Zm-14.7 0H13" />
                                    </svg>
                                @else
                                    <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                        <path d="M12 3.5s6 6.4 6 10.6a6 6 0 0 1-12 0C6 9.9 12 3.5 12 3.5Z" />
                                    </svg>
                                @endif
                            </span>
                            <span class="nimbus-label hidden md:inline">{{ $navItem['label'] }}</span>
                            <span class="nimbus-label md:hidden">{{ $navItem['short'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <div class="order-2 lg:order-3 flex items-center gap-2 shrink-0">
                <button
                    type="button"
                    @click="toggleTheme()"
                    :aria-label="darkMode ? @js(__('Switch to light mode')) : @js(__('Switch to dark mode'))"
                    class="relative flex h-11 w-11 items-center justify-center rounded-full text-[#141418] dark:text-[#F5F5F7] hover:bg-[#EFE6D8]/80 dark:hover:bg-white/10 transition-colors overflow-hidden cursor-pointer"
                >
                    <span class="sr-only" x-text="darkMode ? @js(__('Switch to light mode')) : @js(__('Switch to dark mode'))">{{ __('Switch to dark mode') }}</span>
                    <svg
                        aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="absolute h-5 w-5 transition-all duration-300 ease-[cubic-bezier(0.34,1.56,0.64,1)] scale-100 translate-y-0 opacity-100 dark:scale-50 dark:translate-y-5 dark:opacity-0"
                    >
                        <circle cx="12" cy="12" r="4" />
                        <path d="M12 2v2" />
                        <path d="M12 20v2" />
                        <path d="m4.93 4.93 1.41 1.41" />
                        <path d="m17.66 17.66 1.41 1.41" />
                        <path d="M2 12h2" />
                        <path d="M20 12h2" />
                        <path d="m6.34 17.66-1.41 1.41" />
                        <path d="m19.07 4.93-1.41 1.41" />
                    </svg>
                    <svg
                        aria-hidden="true"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        class="absolute h-5 w-5 transition-all duration-300 ease-[cubic-bezier(0.34,1.56,0.64,1)] scale-50 translate-y-5 opacity-0 dark:scale-100 dark:translate-y-0 dark:opacity-100"
                    >
                        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                    </svg>
                </button>

                <button
                    type="button"
                    @click="triggerMagPrint()"
                    aria-label="{{ __('Print / PDF') }}"
                    class="inline-flex items-center justify-center gap-1.5 min-h-11 min-w-11 px-3 sm:px-4 rounded-full bg-[#5B32F0] text-white dark:bg-[#A78BFA] dark:text-[#141418] text-sm font-bold hover:opacity-95 transition-opacity cursor-pointer"
                >
                    <svg aria-hidden="true" class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 6 2 18 2 18 9" />
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                        <rect x="6" y="14" width="12" height="8" />
                    </svg>
                    <span class="hidden sm:inline">{{ __('Print / PDF') }}</span>
                </button>
            </div>
        </div>
    </header>

    <main id="main-content" class="relative z-0 isolate flex-1">
        {{ $slot }}
    </main>

    <footer class="mt-12">
        <div class="w-full overflow-hidden leading-none bg-white dark:bg-[#131218]" aria-hidden="true">
            <svg class="w-full h-6 sm:h-9 text-[#FAF5EC] dark:text-[#1A1822] block" viewBox="0 0 1440 48" preserveAspectRatio="none" fill="currentColor">
                <path d="M0,48 L0,24 Q30,0 60,24 T120,24 T180,24 T240,24 T300,24 T360,24 T420,24 T480,24 T540,24 T600,24 T660,24 T720,24 T780,24 T840,24 T900,24 T960,24 T1020,24 T1080,24 T1140,24 T1200,24 T1260,24 T1320,24 T1380,24 T1440,24 L1440,48 Z" />
            </svg>
        </div>

        <div class="bg-[#FAF5EC] dark:bg-[#1A1822] pt-8 pb-24 sm:pb-16">
            <div class="max-w-6xl mx-auto px-4 sm:px-6">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-8 border-b border-[#E8DEC9] dark:border-[#2C2838]">
                    <div class="md:col-span-5">
                        <a href="{{ $homeHref }}" class="inline-flex items-center gap-3 min-h-11">
                            <img
                                src="{{ asset('images/arkiva-logo-icon.png') }}"
                                alt=""
                                width="52"
                                height="50"
                                class="h-12 w-auto object-contain dark:bg-[#FAF5EC] dark:p-1.5 dark:rounded-xl"
                            >
                            <span class="font-display text-2xl font-extrabold tracking-tight">
                                <span class="text-[#3E1959] dark:text-[#EDE9FE]">{{ $parts[0] }}</span>@if(isset($parts[1]))<span class="ml-1 text-[#C82E29] dark:text-[#FB7185]">{{ $parts[1] }}</span>@endif
                            </span>
                        </a>
                        <p class="mt-2 max-w-sm text-sm text-[#52525B] dark:text-[#C4C2CE]">
                            {{ __('Interactive English E-Magazine library dedicated to learning Artificial Intelligence: how models work, study habits, prompt craft, and digital ethics.') }}
                        </p>
                    </div>

                    <div class="md:col-span-4">
                        <p class="font-display text-base font-bold text-[#141418] dark:text-[#F5F5F7]">{{ __('4 AI Magazine Editions') }}</p>
                        <ul class="mt-2 space-y-1 text-sm">
                            @foreach($allIssues as $slug => $issueItem)
                                <li>
                                    <a
                                        href="{{ \App\Support\AiMagazineCatalog::issueUrl($slug) }}"
                                        @click="if (!$event.metaKey && !$event.ctrlKey && !$event.shiftKey && !$event.altKey && $event.button === 0) { $event.preventDefault(); window.dispatchEvent(new CustomEvent('liquid-nav-go', { detail: { index: {{ $loop->index }}, href: $el.href, scrollReader: false } })); window.scrollTo({ top: 0, behavior: 'smooth' }); }"
                                        class="inline-flex items-center min-h-11 text-[#52525B] dark:text-[#C4C2CE] hover:text-[#5B32F0] dark:hover:text-[#A78BFA] font-medium"
                                    >
                                        {{ $issueItem['issue_no'] }} · {{ $issueItem['focus'] }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="md:col-span-3">
                        <p class="font-display text-base font-bold text-[#141418] dark:text-[#F5F5F7]">{{ __('Reader Tools') }}</p>
                        <ul class="mt-2 space-y-1 text-sm text-[#52525B] dark:text-[#C4C2CE]">
                            <li>
                                <button
                                    type="button"
                                    @click="jumpMagPage(5); setTimeout(() => document.getElementById('mag-quiz-award')?.scrollIntoView({ behavior: 'smooth' }), 120)"
                                    class="inline-flex items-center min-h-11 text-[#52525B] dark:text-[#C4C2CE] hover:text-[#5B32F0] font-medium cursor-pointer"
                                >
                                    {{ __('Quiz & PNG Award') }}
                                </button>
                            </li>
                            <li>
                                <button
                                    type="button"
                                    @click="triggerMagPrint()"
                                    class="inline-flex items-center min-h-11 text-[#5B32F0] dark:text-[#A78BFA] font-bold hover:underline cursor-pointer"
                                >
                                    {{ __('Print / Save 5-Page PDF') }}
                                </button>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="pt-6 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-[#52525B] dark:text-[#C4C2CE]">
                    <p>&copy; {{ date('Y') }} {{ config('app.name', 'Arkiva Edu') }}. {{ __('4 Editions · 20 Interactive Magazine Pages.') }}</p>
                    <p>{{ __('Sources cited: UNESCO, Pew Research Center, World Economic Forum, NeurIPS & Educational Researcher.') }}</p>
                </div>
            </div>
        </div>
    </footer>

    @php $isIndo = app()->getLocale() === 'id'; @endphp
    @if(! config('app.static_export'))
        <form id="arkiva-locale-form" method="POST" action="{{ route('locale.switch') }}" class="hidden">
            @csrf
            <input type="hidden" name="locale" value="{{ $isIndo ? 'en' : 'id' }}">
        </form>
    @endif

    <div
        class="arkiva-fab fixed bottom-5 right-5 z-50 flex flex-col items-end"
        data-open="false"
        :data-open="fabOpen ? 'true' : 'false'"
        @click.outside="fabOpen = false"
    >
        <div
            id="quick-features-menu"
            role="group"
            aria-label="{{ __('Quick features') }}"
            inert
            :inert="!fabOpen"
            class="arkiva-fab-menu mb-3 mr-1 flex flex-col items-start gap-2.5"
        >
            <button
                type="button"
                @click="triggerMagPrint()"
                style="--item-idx: 3; --eject-y: 238px;"
                class="arkiva-fab-item cursor-pointer"
            >
                <span aria-hidden="true" class="arkiva-fab-badge">
                    <svg class="arkiva-fab-badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                        <polyline points="6 9 6 2 18 2 18 9" />
                        <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                        <rect x="6" y="14" width="12" height="8" />
                    </svg>
                </span>
                <span class="arkiva-fab-label">{{ __('Print / Save PDF') }}</span>
            </button>

            <button
                type="button"
                @click="jumpMagPage(5); setTimeout(() => document.getElementById('mag-quiz-award')?.scrollIntoView({ behavior: 'smooth' }), 120)"
                style="--item-idx: 2; --eject-y: 180px;"
                class="arkiva-fab-item cursor-pointer"
            >
                <span aria-hidden="true" class="arkiva-fab-badge">
                    <svg class="arkiva-fab-badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="6" />
                        <path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11" />
                    </svg>
                </span>
                <span class="arkiva-fab-label">{{ __('Quiz & PNG Award') }}</span>
            </button>

            <button
                type="button"
                @click="toggleTheme()"
                style="--item-idx: 1; --eject-y: 122px;"
                class="arkiva-fab-item cursor-pointer"
            >
                <span aria-hidden="true" class="arkiva-fab-badge">
                    <svg x-show="!darkMode" class="arkiva-fab-badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z" />
                    </svg>
                    <svg x-show="darkMode" style="display: none;" class="arkiva-fab-badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="4" />
                        <path d="M12 2v2" />
                        <path d="M12 20v2" />
                        <path d="m4.93 4.93 1.41 1.41" />
                        <path d="m17.66 17.66 1.41 1.41" />
                        <path d="M2 12h2" />
                        <path d="M20 12h2" />
                        <path d="m6.34 17.66-1.41 1.41" />
                        <path d="m19.07 4.93-1.41 1.41" />
                    </svg>
                </span>
                <span class="arkiva-fab-label" x-text="darkMode ? @js(__('Light Theme')) : @js(__('Dark Theme'))">{{ __('Dark Theme') }}</span>
            </button>

            @if(config('app.static_export'))
                <a
                    id="arkiva-static-locale-link"
                    href="{{ \App\Support\AiMagazineCatalog::issueUrl($activeIssueSlug, $isIndo ? 'en' : 'id') }}"
                    style="--item-idx: 0; --eject-y: 64px;"
                    class="arkiva-fab-item cursor-pointer"
                >
                    <span aria-hidden="true" class="arkiva-fab-badge">
                        <svg class="arkiva-fab-badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m5 8 6 6" />
                            <path d="m4 14 6-6 2-3" />
                            <path d="M2 5h12" />
                            <path d="M7 2h1" />
                            <path d="m22 22-5-10-5 10" />
                            <path d="M14 18h6" />
                        </svg>
                    </span>
                    <span class="arkiva-fab-label">{{ $isIndo ? 'Terjemahkan UI: English' : 'Translate UI: Indonesia' }}</span>
                </a>
            @else
                <button
                    type="submit"
                    form="arkiva-locale-form"
                    style="--item-idx: 0; --eject-y: 64px;"
                    class="arkiva-fab-item cursor-pointer"
                >
                    <span aria-hidden="true" class="arkiva-fab-badge">
                        <svg class="arkiva-fab-badge-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                            <path d="m5 8 6 6" />
                            <path d="m4 14 6-6 2-3" />
                            <path d="M2 5h12" />
                            <path d="M7 2h1" />
                            <path d="m22 22-5-10-5 10" />
                            <path d="M14 18h6" />
                        </svg>
                    </span>
                    <span class="arkiva-fab-label">{{ $isIndo ? 'Terjemahkan UI: English' : 'Translate UI: Indonesia' }}</span>
                </button>
            @endif
        </div>

        <div class="relative flex items-center justify-center">
            <span aria-hidden="true" class="arkiva-fab-stem"></span>
            <button
                type="button"
                @click="fabOpen = !fabOpen"
                :aria-expanded="fabOpen.toString()"
                aria-controls="quick-features-menu"
                :aria-label="fabOpen ? @js(__('Close quick features menu')) : @js(__('Open translate and quick features'))"
                class="arkiva-fab-trigger cursor-pointer"
            >
                <svg aria-hidden="true" class="arkiva-fab-plus" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 5v14" />
                    <path d="M5 12h14" />
                </svg>
            </button>
        </div>
    </div>

    @if(config('app.static_export'))
        <script src="{{ rtrim((string) config('app.static_base', ''), '/') }}/vendor/livewire/livewire.min.js" data-navigate-once="true"></script>
    @else
        @livewireScripts
    @endif
</body>
</html>
