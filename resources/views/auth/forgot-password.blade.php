<x-layouts.guest :title="__('auth.reset_title')">
    <x-auth-shell :title="__('auth.reset_title')" :subtitle="__('auth.reset_subtitle')">
        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf

            <x-ui.input :label="__('auth.email')" name="email" type="email" autocomplete="email" required autofocus />

            <x-ui.button type="submit" class="w-full">{{ __('auth.send_link') }}</x-ui.button>
        </form>

        <x-slot:footer>
            <a href="{{ route('login') }}" class="inline-flex items-center gap-1.5 font-semibold text-accent-700 hover:text-accent-800">
                <x-ui.icon name="chevron-left" class="h-4 w-4" />
                {{ __('auth.back_to_login') }}
            </a>
        </x-slot:footer>
    </x-auth-shell>
</x-layouts.guest>
