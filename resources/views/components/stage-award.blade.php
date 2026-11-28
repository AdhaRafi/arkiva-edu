@props([
    'level',
    'award',
    'compact' => false,
])

@php
    $theme = $level->visualTheme();
    $unlocked = (bool) ($award['unlocked'] ?? false);
    $total = (int) ($award['total'] ?? 0);
    $completed = (int) ($award['completed'] ?? 0);
    $percentage = (int) ($award['percentage'] ?? 0);
    $defaultName = auth()->user()?->name ?? '';
    $inputId = 'award-recipient-' . $level->slug . '-' . uniqid();

    $certConfig = [
        'initialName' => $defaultName,
        'fallbackName' => __('Arkiva Edu Learner'),
        'stageSlug' => $level->slug,
        'stageCode' => $level->name,
        'stageLabel' => $level->t('stage_label'),
        'tagline' => $theme['tagline'] ?? '',
        'logoUrl' => asset('images/arkiva-logo-icon.png'),
        'characterUrl' => asset(ltrim($theme['card_image'] ?? '/images/cards/sd_cutout.png', '/')),
        'badgeLabel' => __('STAGE COMPLETION AWARD'),
        'eyebrow' => __('CERTIFICATE OF ACHIEVEMENT'),
        'presentedTo' => __('This award is proudly presented to'),
        'bodyText' => __('For completing all :total interactive English lesson(s) in stage', ['total' => $total]),
        'dateLabel' => __('Issued Date'),
        'issuedDate' => now()->translatedFormat('d M Y'),
        'statusLabel' => __('Achievement'),
        'statusValue' => __('100% Stage Completed'),
        'verifiedLabel' => __('Verified by'),
    ];
@endphp

@if($total > 0)
    @if($unlocked)
        <section
            x-data="stageAwardCard(@js($certConfig))"
            aria-label="{{ __('Stage Completion Award') }} {{ $level->name }}"
            class="rounded-3xl border-2 border-[#F59E0B] bg-white dark:bg-[#1E1C2A] p-5 sm:p-7 shadow-[0_14px_34px_rgba(245,158,11,0.14)]"
        >
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-center">
                <div class="lg:col-span-5 space-y-4">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FEF3C7] text-[#92400E] dark:bg-[#452B09] dark:text-[#FDE68A] text-xs font-extrabold">
                        <svg aria-hidden="true" class="w-4 h-4" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 1a.75.75 0 01.65.375l1.855 3.215 3.635.752a.75.75 0 01.404 1.244l-2.502 2.695.417 3.666a.75.75 0 01-1.07.756L10 12.164l-3.389 1.539a.75.75 0 01-1.07-.756l.417-3.666L3.456 6.586a.75.75 0 01.404-1.244l3.635-.752L9.35 1.375A.75.75 0 0110 1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ __('Stage Award Unlocked!') }}</span>
                    </span>

                    <h3 class="font-display text-xl sm:text-2xl font-extrabold text-[#141418] dark:text-[#F5F5F7] leading-snug">
                        {{ $level->name }} · {{ $level->t('stage_label') }}
                    </h3>

                    <p class="text-sm text-[#4A4A55] dark:text-[#C8C6D4]">
                        {{ __('Congratulations! You completed every lesson in :stage. Customize your name below and download your PNG certificate.', ['stage' => $level->name]) }}
                    </p>

                    <div>
                        <label for="{{ $inputId }}" class="block text-xs font-bold text-[#141418] dark:text-[#F5F5F7] mb-1.5">
                            {{ __('Name on Award') }}
                        </label>
                        <input
                            id="{{ $inputId }}"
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
                        aria-label="{{ __('Certificate preview for :stage', ['stage' => $level->name]) }}"
                        class="w-full h-auto rounded-2xl border border-[#E5DAC8] dark:border-[#342F49] shadow-md block bg-[#FAF5EC]"
                    ></canvas>
                </div>
            </div>
        </section>
    @elseif(! $compact)
        <div class="rounded-2xl border border-[#E5DAC8] dark:border-[#342F49] bg-white/90 dark:bg-[#1E1C2A] p-4 sm:p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="space-y-1">
                <p class="font-display text-base font-bold text-[#141418] dark:text-[#F5F5F7]">
                    {{ __('Stage Completion Award') }} ({{ $level->name }})
                </p>
                <p class="text-xs sm:text-sm text-[#52525B] dark:text-[#C4C2CE]">
                    {{ __('Complete all :total lessons in :stage to unlock your downloadable PNG Award (:done/:total completed).', ['total' => $total, 'stage' => $level->name, 'done' => $completed]) }}
                </p>
            </div>
            <div class="sm:w-44 shrink-0">
                <div class="flex items-center justify-between text-xs font-bold text-[#5B32F0] dark:text-[#C4B5FD] mb-1">
                    <span>{{ $completed }}/{{ $total }}</span>
                    <span>{{ $percentage }}%</span>
                </div>
                <div class="h-2.5 w-full rounded-full bg-[#EFE6D8] dark:bg-[#2C283B] overflow-hidden">
                    <div class="h-full rounded-full bg-[#5B32F0] dark:bg-[#A78BFA] transition-all duration-300" style="width: {{ $percentage }}%;"></div>
                </div>
            </div>
        </div>
    @endif
@endif
