@props(['href' => null, 'light' => false])

<a href="{{ $href ?? route('home') }}" class="flex items-center gap-2.5 active:translate-y-px" aria-label="{{ __('app.app_name') }}">
    <span class="grid h-8 w-8 place-items-center rounded-md bg-ink-900" aria-hidden="true">
        <svg viewBox="0 0 20 20" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
            <path d="M4 5.5h12M4 10h12M4 14.5h7" class="text-paper" />
            <rect x="14" y="12.5" width="3" height="3" rx="0.5" fill="var(--color-accent-400)" stroke="none" />
        </svg>
    </span>
    <span class="text-base font-semibold tracking-[-0.02em] {{ $light ? 'text-paper' : 'text-ink-900' }}">
        {{ __('app.app_name') }}
    </span>
</a>
