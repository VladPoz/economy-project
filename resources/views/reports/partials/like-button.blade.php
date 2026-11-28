@auth
    <form method="POST" action="{{ route('reports.like', $report) }}">
        @csrf
        <button
            type="submit"
            class="inline-flex h-10 items-center gap-1.5 rounded-lg border px-3 text-sm font-semibold transition-colors focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus {{ $liked ? 'border-danger-200 bg-danger-50 text-danger-700' : 'border-ink-300 bg-paper text-ink-700 hover:border-ink-400 hover:bg-paper-2' }}"
            title="{{ $liked ? __('common.liked') : __('common.like') }}"
            @if ($liked) aria-pressed="true" @endif
        >
            <x-ui.icon name="heart" class="h-4 w-4 {{ $liked ? 'fill-current' : '' }}" />
            <span class="num">{{ $report->likes_count }}</span>
            <span class="sr-only">{{ $liked ? __('common.liked') : __('common.like') }}</span>
        </button>
    </form>
@else
    <a
        href="{{ route('login') }}"
        class="inline-flex h-10 items-center gap-1.5 rounded-lg border border-ink-300 bg-paper px-3 text-sm font-semibold text-ink-700 transition-colors hover:border-ink-400 hover:bg-paper-2"
        title="{{ __('workshop.login_to_like') }}"
    >
        <x-ui.icon name="heart" class="h-4 w-4" />
        <span class="num">{{ $report->likes_count }}</span>
    </a>
@endauth
