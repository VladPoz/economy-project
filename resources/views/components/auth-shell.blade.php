@props(['title', 'subtitle' => null])

<div class="mx-auto max-w-md">
    <div class="rounded-xl border border-rule bg-paper p-6 sm:p-8">
        <h1 class="text-2xl font-semibold tracking-[-0.02em]">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-2 text-sm leading-relaxed text-ink-600">{{ $subtitle }}</p>
        @endif

        <div class="mt-7">
            {{ $slot }}
        </div>

        @if (isset($footer))
            <div class="mt-6 border-t border-rule pt-5 text-sm text-ink-600">
                {{ $footer }}
            </div>
        @endif
    </div>

    <p class="mt-6 text-center text-xs text-ink-500">
        <a href="{{ route('home') }}" class="font-medium text-ink-700 hover:text-ink-900">{{ __('app.app_name') }}</a>
        <span aria-hidden="true">/</span>
        {{ __('app.tagline') }}
    </p>
</div>
