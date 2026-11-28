<x-layouts.guest :title="__('auth.reset_title')">
    <x-auth-shell :title="__('auth.reset_title')" :subtitle="__('auth.reset_subtitle')">
        <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <x-ui.input :label="__('auth.email')" name="email" type="email" :value="$email" autocomplete="email" required />
            <x-ui.input :label="__('auth.new_password')" name="password" type="password" autocomplete="new-password" required />
            <x-ui.input :label="__('auth.confirm_new_password')" name="password_confirmation" type="password" autocomplete="new-password" required />

            <x-ui.button type="submit" class="w-full">{{ __('auth.reset_button') }}</x-ui.button>
        </form>

        <x-slot:footer>
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 font-semibold text-accent-700 hover:text-accent-800">
                <x-ui.icon name="chevron-left" class="h-4 w-4" />
                {{ __('auth.back_to_login') }}
            </a>
        </x-slot:footer>
    </x-auth-shell>
</x-layouts.guest>
