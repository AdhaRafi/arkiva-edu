<x-layouts.student :title="__('Create Student Account')">
    <div class="max-w-md mx-auto px-4 sm:px-6 pt-10 pb-12">
        <div class="rounded-3xl bg-[#FAF5EC] dark:bg-[#1E1C28] p-6 sm:p-8">
            <div class="flex justify-center mb-4">
                <img
                    src="{{ asset('images/arkiva-logo-full.png') }}"
                    alt="Arkiva Edu"
                    width="150"
                    height="110"
                    class="h-24 w-auto object-contain dark:bg-[#FAF5EC] dark:px-4 dark:py-2 dark:rounded-2xl"
                >
            </div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-[#141418] dark:text-[#F5F5F7] text-center">{{ __('Create Student Account') }}</h1>
            <p class="mt-1 text-sm text-[#52525B] dark:text-[#C4C2CE] text-center">
                {{ __('Save your quiz scores and completed lessons across every school stage.') }}
            </p>

            @if($errors->any())
                <div role="alert" class="mt-4 rounded-2xl border border-[#B91C1C] bg-[#FEF2F2] text-[#991B1B] dark:border-[#F87171] dark:bg-[#450A0A] dark:text-[#FCA5A5] p-4 text-sm">
                    <p class="font-semibold"><span aria-hidden="true">&#10005;</span> {{ __('Please fix the following fields:') }}</p>
                    <ul class="mt-1 list-disc pl-5 space-y-0.5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" x-data="{ submitting: false }" @submit="submitting = true" class="mt-5 space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-[#141418] dark:text-[#F5F5F7] mb-1">{{ __('Your Name') }}</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        required
                        autocomplete="name"
                        placeholder="{{ __('Your name') }}"
                        class="w-full min-h-11 px-4 py-2.5 rounded-xl border border-[#78716C] dark:border-[#A8A29E] bg-white dark:bg-[#131218] text-[#141418] dark:text-[#F5F5F7] text-base"
                    >
                </div>

                <div>
                    <label for="email" class="block text-sm font-semibold text-[#141418] dark:text-[#F5F5F7] mb-1">{{ __('Email Address') }}</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="you@example.com"
                        class="w-full min-h-11 px-4 py-2.5 rounded-xl border border-[#78716C] dark:border-[#A8A29E] bg-white dark:bg-[#131218] text-[#141418] dark:text-[#F5F5F7] text-base"
                    >
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-[#141418] dark:text-[#F5F5F7] mb-1">{{ __('Password') }}</label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="{{ __('At least 8 characters') }}"
                        class="w-full min-h-11 px-4 py-2.5 rounded-xl border border-[#78716C] dark:border-[#A8A29E] bg-white dark:bg-[#131218] text-[#141418] dark:text-[#F5F5F7] text-base"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-[#141418] dark:text-[#F5F5F7] mb-1">{{ __('Confirm Password') }}</label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="{{ __('Repeat your password') }}"
                        class="w-full min-h-11 px-4 py-2.5 rounded-xl border border-[#78716C] dark:border-[#A8A29E] bg-white dark:bg-[#131218] text-[#141418] dark:text-[#F5F5F7] text-base"
                    >
                </div>

                <button
                    type="submit"
                    :disabled="submitting"
                    class="w-full inline-flex items-center justify-center min-h-11 px-6 rounded-full bg-[#5B32F0] text-white dark:bg-[#A78BFA] dark:text-[#141418] text-sm font-semibold hover:opacity-95 cursor-pointer disabled:opacity-60"
                >
                    <span x-text="submitting ? @js(__('Creating account...')) : @js(__('Save & Create Account'))">{{ __('Save & Create Account') }}</span>
                </button>
            </form>

            <p class="mt-5 pt-4 border-t border-black/10 dark:border-white/10 text-sm text-[#52525B] dark:text-[#C4C2CE] text-center">
                {{ __('Already have an account?') }}
                <a href="{{ route('login') }}" class="inline-flex items-center min-h-11 px-1 font-bold underline underline-offset-4 text-[#5B32F0] dark:text-[#A78BFA]">
                    {{ __('Log In Here') }}
                </a>
            </p>
        </div>
    </div>
</x-layouts.student>
