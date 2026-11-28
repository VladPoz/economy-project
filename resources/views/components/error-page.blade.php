@props(['code', 'title', 'text', 'icon' => 'alert'])

<x-layouts.guest :title="$title">
    <div class="mx-auto max-w-lg py-10 text-center">
        <p class="num text-6xl font-semibold tracking-[-0.04em] text-ink-300">{{ $code }}</p>
        <h1 class="mt-3 text-2xl font-semibold tracking-[-0.02em] text-ink-900">{{ $title }}</h1>
        <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-ink-600">{{ $text }}</p>

        <div class="mt-7 flex flex-wrap justify-center gap-2">
            <x-ui.button href="{{ url('/') }}">
                <x-ui.icon name="chevron-left" class="h-4 w-4" />
                {{ __('errors.back_home') }}
            </x-ui.button>

            @auth
                <x-ui.button href="{{ route('dashboard') }}" variant="secondary">{{ __('nav.dashboard') }}</x-ui.button>
            @endauth
        </div>
    </div>
</x-layouts.guest>
