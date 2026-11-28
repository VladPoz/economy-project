@props(['title' => null])

@php
    $user = auth()->user();

    $navigation = [
        ['route' => 'dashboard', 'pattern' => 'dashboard', 'label' => __('nav.dashboard')],
        ['route' => 'reports.index', 'pattern' => 'reports.*', 'label' => __('nav.reports')],
        ['route' => 'workshop.index', 'pattern' => 'workshop.*', 'label' => __('nav.workshop')],
        ['route' => 'templates.index', 'pattern' => 'templates.*', 'label' => __('nav.templates')],
    ];
@endphp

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
            <div class="shell flex h-16 items-center gap-4">
                <x-ui.logo />

                <nav class="ml-4 hidden items-center gap-1 lg:flex" aria-label="{{ __('nav.main') }}">
                    @foreach ($navigation as $item)
                        @php $active = request()->routeIs($item['pattern']); @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            @if ($active) aria-current="page" @endif
                            class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ $active ? 'bg-accent-50 text-accent-800' : 'text-ink-600 hover:bg-paper-2 hover:text-ink-900' }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach

                    @if ($user?->isAdmin())
                        <a
                            href="{{ route('admin.dashboard') }}"
                            @if (request()->routeIs('admin.*')) aria-current="page" @endif
                            class="rounded-lg px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('admin.*') ? 'bg-accent-50 text-accent-800' : 'text-ink-600 hover:bg-paper-2 hover:text-ink-900' }}"
                        >
                            {{ __('nav.admin') }}
                        </a>
                    @endif
                </nav>

                <div class="ml-auto flex items-center gap-1.5">
                    <x-ui.lang-switcher />

                    <a href="{{ route('profile.edit') }}" class="grid h-10 w-10 place-items-center rounded-full" aria-label="{{ __('nav.profile') }}">
                        <x-ui.avatar :user="$user" />
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" title="{{ __('nav.logout') }}" aria-label="{{ __('nav.logout') }}" class="grid h-10 w-10 place-items-center rounded-lg text-ink-500 transition-colors hover:bg-paper-2 hover:text-ink-900 disabled:opacity-55">
                            <x-ui.icon name="logout" class="h-4 w-4" />
                        </button>
                    </form>

                    <button
                        type="button"
                        @click="mobileNav = !mobileNav"
                        class="grid h-10 w-10 place-items-center rounded-lg border border-rule text-ink-700 lg:hidden"
                        :aria-expanded="mobileNav"
                        aria-controls="mobile-nav"
                        aria-label="{{ __('nav.menu') }}"
                    >
                        <x-ui.icon name="menu" class="h-5 w-5" />
                    </button>
                </div>
            </div>

            <div id="mobile-nav" x-show="mobileNav" x-cloak x-transition.opacity class="border-t border-rule bg-paper lg:hidden">
                <nav class="shell flex flex-col gap-1 py-3" aria-label="{{ __('nav.main') }}">
                    @foreach ($navigation as $item)
                        @php $active = request()->routeIs($item['pattern']); @endphp
                        <a
                            href="{{ route($item['route']) }}"
                            @if ($active) aria-current="page" @endif
                            class="rounded-lg px-3 py-2.5 text-sm font-medium {{ $active ? 'bg-accent-50 text-accent-800' : 'text-ink-700 hover:bg-paper-2' }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach

                    @if ($user?->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs('admin.*') ? 'bg-accent-50 text-accent-800' : 'text-ink-700 hover:bg-paper-2' }}">
                            {{ __('nav.admin') }}
                        </a>
                    @endif

                    <a href="{{ route('profile.edit') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-ink-700 hover:bg-paper-2">
                        {{ __('nav.profile') }}
                    </a>
                </nav>
            </div>
        </header>

        <main id="main" class="shell flex-1 py-6 lg:py-8">
            <x-ui.flash />
            {{ $slot }}
        </main>

        <footer class="shell pb-6 text-xs text-ink-500">
            <div class="flex flex-wrap items-center justify-between gap-2 border-t border-rule pt-4">
                <span>{{ __('app.app_name') }}</span>
                <span>{{ __('app.tagline') }}</span>
            </div>
        </footer>
    </div>
</body>
</html>
