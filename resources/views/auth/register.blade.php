<x-layouts.guest :title="__('auth.register_title')">
    <x-auth-shell :title="__('auth.register_title')" :subtitle="__('auth.register_subtitle')">
        <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
            @csrf

            <x-ui.input :label="__('auth.name')" name="name" autocomplete="name" required autofocus />
            <x-ui.input :label="__('auth.email')" name="email" type="email" autocomplete="email" required />
            <x-ui.input :label="__('auth.password')" name="password" type="password" autocomplete="new-password" required />
            <x-ui.input :label="__('auth.password_confirmation')" name="password_confirmation" type="password" autocomplete="new-password" required />

            <x-ui.button type="submit" class="w-full">{{ __('auth.register') }}</x-ui.button>
        </form>

        <x-slot:footer>
            {{ __('auth.have_account') }}
            <a href="{{ route('login') }}" class="font-semibold text-accent-700 hover:text-accent-800">{{ __('nav.login') }}</a>
        </x-slot:footer>
    </x-auth-shell>
</x-layouts.guest>
