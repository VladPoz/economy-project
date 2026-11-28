@props(['title' => null])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ? $title.' / ' : '' }}{{ __('app.app_name') }}</title>
    <meta name="description" content="{{ __('app.tagline') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Onest:wght@400;500;600;700&display=swap" rel="stylesheet">
    @include('partials.locale-bootstrap')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-canvas text-ink-900">
    <a href="#main" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-ink-900 focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-paper">
        {{ __('common.skip_to_content') }}
    </a>

    <div x-data="{ mobileNav: false }" @keydown.escape.window="mobileNav = false">
        <header class="sticky top-0 z-30 border-b border-rule bg-paper">
            <div class="shell flex h-16 items-center gap-3">
                <x-ui.logo />

                <nav class="ml-6 hidden items-center gap-1 md:flex" aria-label="{{ __('nav.main') }}">
                    <a href="{{ route('workshop.index') }}" @if (request()->routeIs('workshop.*')) aria-current="page" @endif class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('workshop.*') ? 'bg-accent-50 text-accent-800' : 'text-ink-600 hover:bg-paper-2 hover:text-ink-900' }}">
                        {{ __('nav.workshop') }}
                    </a>
                    <a href="{{ route('templates.index') }}" @if (request()->routeIs('templates.*')) aria-current="page" @endif class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('templates.*') ? 'bg-accent-50 text-accent-800' : 'text-ink-600 hover:bg-paper-2 hover:text-ink-900' }}">
                        {{ __('nav.templates') }}
                    </a>
                </nav>

                <div class="ml-auto flex items-center gap-2">
                    <x-ui.lang-switcher />

                    @auth
                        <x-ui.button href="{{ route('dashboard') }}" size="sm">{{ __('nav.dashboard') }}</x-ui.button>
                    @else
                        <a href="{{ route('login') }}" class="hidden rounded-lg px-3 py-2 text-sm font-semibold text-ink-700 transition-colors hover:bg-paper-2 sm:inline-flex">
                            {{ __('nav.login') }}
                        </a>
                        <x-ui.button href="{{ route('register') }}" size="sm">{{ __('nav.register') }}</x-ui.button>
                    @endauth

                    <button
                        type="button"
                        @click="mobileNav = !mobileNav"
                        class="grid h-10 w-10 place-items-center rounded-lg border border-rule text-ink-700 md:hidden"
                        :aria-expanded="mobileNav"
                        aria-controls="guest-mobile-nav"
                        aria-label="{{ __('nav.menu') }}"
                    >
                        <x-ui.icon name="menu" class="h-5 w-5" />
                    </button>
                </div>
            </div>

            <div id="guest-mobile-nav" x-show="mobileNav" x-cloak x-transition.opacity class="border-t border-rule bg-paper md:hidden">
                <nav class="shell flex flex-col gap-1 py-3" aria-label="{{ __('nav.main') }}">
                    <a href="{{ route('workshop.index') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-ink-700 hover:bg-paper-2">{{ __('nav.workshop') }}</a>
                    <a href="{{ route('templates.index') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-ink-700 hover:bg-paper-2">{{ __('nav.templates') }}</a>
                    @guest
                        <a href="{{ route('login') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-ink-700 hover:bg-paper-2">{{ __('nav.login') }}</a>
                    @endguest
                </nav>
            </div>
        </header>

        <main id="main" class="shell py-8">
            <x-ui.flash />
            {{ $slot }}
        </main>

        <footer class="border-t border-rule py-8">
            <div class="shell flex flex-col items-center justify-between gap-4 text-sm text-ink-500 sm:flex-row">
                <x-ui.logo />
                <p>&copy; {{ now()->year }} {{ __('app.app_name') }}. {{ __('landing.footer') }}</p>
            </div>
        </footer>
    </div>
</body>
</html>
