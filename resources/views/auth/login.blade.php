<x-layouts.guest :title="__('auth.login_title')">
    <x-auth-shell :title="__('auth.login_title')" :subtitle="__('auth.login_subtitle')">
        <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
            @csrf

            <x-ui.input :label="__('auth.email')" name="email" type="email" autocomplete="email" required autofocus />
            <x-ui.input :label="__('auth.password')" name="password" type="password" autocomplete="current-password" required />

            <div class="flex items-center justify-between gap-4">
                <label class="inline-flex items-center gap-2 text-sm text-ink-600">
                    <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-ink-300 text-accent-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">
                    {{ __('auth.remember') }}
                </label>

                <a href="{{ route('password.request') }}" class="text-sm font-medium text-accent-700 hover:text-accent-800">
                    {{ __('auth.forgot') }}
                </a>
            </div>

            <x-ui.button type="submit" class="w-full">{{ __('auth.login') }}</x-ui.button>
        </form>

        <x-slot:footer>
            {{ __('auth.no_account') }}
            <a href="{{ route('register') }}" class="font-semibold text-accent-700 hover:text-accent-800">{{ __('nav.register') }}</a>
        </x-slot:footer>
    </x-auth-shell>
</x-layouts.guest>
