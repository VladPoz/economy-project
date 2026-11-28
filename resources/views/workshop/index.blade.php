@php $layoutComponent = auth()->check() ? 'layouts.app' : 'layouts.guest'; @endphp
<x-dynamic-component :component="$layoutComponent" :title="__('workshop.title')">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-[-0.02em]">{{ __('workshop.title') }}</h1>
            <p class="mt-1 text-sm text-ink-600">{{ __('workshop.subtitle') }}</p>
        </div>
    </div>

    <form method="GET" action="{{ route('workshop.index') }}" class="mt-6 flex flex-wrap items-center gap-2 border-y border-rule py-3">
        <div class="relative min-w-56 flex-1">
            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-500">
                <x-ui.icon name="search" class="h-4 w-4" />
            </span>
            <input
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="{{ __('workshop.search_placeholder') }}"
                class="min-h-10 w-full rounded-lg border border-ink-300 bg-paper py-2.5 pl-9 pr-3 text-sm placeholder:text-ink-500 focus:border-ink-400 focus:outline-2 focus:outline-offset-2 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60"
            >
        </div>

        <select name="category" class="min-h-10 rounded-lg border border-ink-300 bg-paper px-3 py-2.5 text-sm focus:border-ink-400 focus:outline-2 focus:outline-offset-2 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60">
            <option value="">{{ __('workshop.filter_category') }}: {{ __('common.all') }}</option>
            @foreach (['pnl', 'balance', 'cashflow', 'budget', 'forecast', 'other'] as $category)
                <option value="{{ $category }}" @selected(request('category') === $category)>{{ __('categories.'.$category) }}</option>
            @endforeach
        </select>

        <select name="currency" class="min-h-10 rounded-lg border border-ink-300 bg-paper px-3 py-2.5 text-sm focus:border-ink-400 focus:outline-2 focus:outline-offset-2 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60">
            <option value="">{{ __('workshop.filter_currency') }}: {{ __('common.all') }}</option>
            @foreach (['KZT', 'RUB', 'USD', 'EUR'] as $currency)
                <option value="{{ $currency }}" @selected(request('currency') === $currency)>{{ $currency }}</option>
            @endforeach
        </select>

        <select name="sort" class="min-h-10 rounded-lg border border-ink-300 bg-paper px-3 py-2.5 text-sm focus:border-ink-400 focus:outline-2 focus:outline-offset-2 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60">
            @foreach (['popular' => 'sort_popular', 'likes' => 'sort_likes', 'newest' => 'sort_newest', 'imports' => 'sort_imports'] as $value => $key)
                <option value="{{ $value }}" @selected(request('sort', 'popular') === $value)>{{ __('workshop.'.$key) }}</option>
            @endforeach
        </select>

        <x-ui.button type="submit" variant="secondary">{{ __('common.apply') }}</x-ui.button>

        @if (request()->hasAny(['q', 'category', 'currency', 'sort']))
            <a href="{{ route('workshop.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-ink-600 hover:text-ink-900">
                {{ __('workshop.filter_reset') }}
            </a>
        @endif
    </form>

    @if ($reports->isEmpty())
        <div class="mt-6">
            <x-ui.empty-state icon="globe" :title="__('workshop.empty_title')" :text="__('workshop.empty_text')">
                <x-ui.button href="{{ route('reports.index') }}">{{ __('reports.title') }}</x-ui.button>
            </x-ui.empty-state>
        </div>
    @else
        <p class="mt-4 text-xs text-ink-500">{{ __('workshop.results', ['count' => $reports->total()]) }}</p>

        <div class="mt-2 grid border-t border-rule md:grid-cols-2 md:gap-x-8 xl:grid-cols-3">
            @foreach ($reports as $report)
                @php
                    $liked = in_array($report->id, $likedIds, true);
                    $isOwner = $report->isOwnedBy(auth()->user());
                @endphp

                <article class="flex min-w-0 flex-col border-b border-rule py-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex flex-wrap items-center gap-2">
                            <x-ui.badge color="blue">{{ $report->categoryLabel() }}</x-ui.badge>
                            <span class="num text-xs text-ink-500">{{ $report->currency }}</span>
                        </div>
                        @if ($isOwner)
                            <x-ui.badge color="amber">{{ __('workshop.own_report') }}</x-ui.badge>
                        @endif
                    </div>

                    <a href="{{ route('workshop.show', $report) }}" class="mt-3 block">
                        <h2 class="line-clamp-2 text-base font-semibold leading-snug text-ink-900 transition-colors hover:text-accent-800">{{ $report->title }}</h2>
                    </a>

                    <p class="mt-1 line-clamp-2 min-h-9 text-xs leading-relaxed text-ink-500">
                        {{ $report->description ?: $report->categoryLabel() }}
                    </p>

                    <div class="mt-3 flex items-center gap-2 text-xs text-ink-500">
                        <x-ui.avatar :user="$report->user" size="h-6 w-6 text-xs" />
                        <span class="truncate">{{ __('workshop.card_by', ['name' => $report->user->name]) }}</span>
                    </div>

                    <div class="mt-4 flex items-center gap-4 border-t border-rule pt-3 text-xs text-ink-500">
                        <span class="inline-flex items-center gap-1"><x-ui.icon name="eye" class="h-3.5 w-3.5" /><span class="num">{{ $report->views_count }}</span></span>
                        <span class="inline-flex items-center gap-1 {{ $liked ? 'text-danger-700' : '' }}"><x-ui.icon name="heart" class="h-3.5 w-3.5 {{ $liked ? 'fill-current' : '' }}" /><span class="num">{{ $report->likes_count }}</span></span>
                        <span class="inline-flex items-center gap-1"><x-ui.icon name="download" class="h-3.5 w-3.5" /><span class="num">{{ $report->imports_count }}</span></span>
                    </div>

                    <div class="mt-3 flex items-center justify-between gap-3">
                        <a href="{{ route('workshop.show', $report) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-ink-800 transition-colors hover:text-accent-800">
                            {{ __('workshop.open') }}
                            <x-ui.icon name="arrow-right" class="h-3.5 w-3.5" />
                        </a>
                        @include('reports.partials.import-button', ['report' => $report])
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-6">
            {{ $reports->links() }}
        </div>
    @endif
</x-dynamic-component>
