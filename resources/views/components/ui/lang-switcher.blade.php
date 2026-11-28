@props(['light' => false])

@php
    $locales = ['kk', 'ru', 'en'];
    $current = app()->getLocale();
    $short = ['kk' => 'Қаз', 'ru' => 'Рус', 'en' => 'Eng'];
@endphp

<div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false">
    <button
        type="button"
        @click="open = !open"
        class="inline-flex h-10 items-center gap-1.5 rounded-lg border px-2.5 text-xs font-semibold transition-colors {{ $light ? 'border-paper/20 text-paper hover:bg-paper/10' : 'border-rule bg-paper text-ink-700 hover:bg-paper-2' }}"
        aria-haspopup="true"
        :aria-expanded="open"
        aria-label="{{ __('common.language') }}"
    >
        <x-ui.icon name="globe" class="h-4 w-4" />
        {{ $short[$current] ?? $current }}
        <x-ui.icon name="chevron-down" class="h-3 w-3" />
    </button>

    <div
        x-show="open"
        x-cloak
        @click.outside="open = false"
        x-transition.opacity
        class="absolute right-0 z-50 mt-2 w-44 overflow-hidden rounded-lg border border-rule bg-paper py-1 shadow-lg"
    >
        @foreach ($locales as $locale)
            <a
                href="{{ route('locale.switch', $locale) }}"
                data-locale="{{ $locale }}"
                class="flex items-center justify-between px-3 py-2 text-sm transition-colors hover:bg-paper-2 {{ $current === $locale ? 'font-semibold text-accent-800' : 'text-ink-700' }}"
            >
                {{ __('locale.'.$locale) }}
                @if ($current === $locale)
                    <x-ui.icon name="check" class="h-4 w-4" />
                @endif
            </a>
        @endforeach
    </div>
</div>
