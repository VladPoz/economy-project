@auth
    @if ($report->isOwnedBy(auth()->user()))
        <span class="inline-flex h-9 cursor-default items-center gap-1.5 rounded-lg border border-rule bg-paper-2 px-3 text-xs font-semibold text-ink-500" title="{{ __('workshop.own_report') }}">
            <x-ui.icon name="download" class="h-4 w-4" />
            {{ __('workshop.import') }}
        </span>
    @else
        <form method="POST" action="{{ route('workshop.import', $report) }}">
            @csrf
            <button type="submit" class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-accent-600 px-3 text-xs font-semibold text-paper transition-colors hover:bg-accent-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">
                <x-ui.icon name="download" class="h-4 w-4" />
                {{ __('workshop.import') }}
            </button>
        </form>
    @endif
@else
    <a href="{{ route('login') }}" class="inline-flex h-9 items-center gap-1.5 rounded-lg bg-accent-600 px-3 text-xs font-semibold text-paper transition-colors hover:bg-accent-700" title="{{ __('workshop.login_to_import') }}">
        <x-ui.icon name="download" class="h-4 w-4" />
        {{ __('workshop.import') }}
    </a>
@endauth
