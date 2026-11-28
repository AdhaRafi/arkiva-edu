<x-layouts.student :title="__('Page Not Found')">
    <div class="max-w-xl mx-auto px-4 sm:px-6 pt-12 pb-16">
        <div role="alert" class="rounded-3xl bg-[#FAF5EC] dark:bg-[#1E1C28] p-8 text-center">
            <p class="text-xs font-bold uppercase tracking-wide text-[#991B1B] dark:text-[#FCA5A5]">404</p>
            <h1 class="font-display mt-1 text-2xl font-bold text-[#141418] dark:text-[#F5F5F7]">{{ __('Lesson or page not found') }}</h1>
            <p class="mt-2 text-sm text-[#52525B] dark:text-[#C4C2CE]">
                {{ __('The link you opened may have moved or has not been published yet.') }}
            </p>
            <div class="mt-6">
                <a
                    href="{{ route('home') }}"
                    class="inline-flex items-center justify-center min-h-11 px-6 rounded-full bg-[#5B32F0] text-white text-sm font-semibold"
                >
                    {{ __('Back to Home') }}
                </a>
            </div>
        </div>
    </div>
</x-layouts.student>
