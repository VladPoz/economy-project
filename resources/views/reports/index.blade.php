<x-layouts.app :title="__('reports.title')">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-[-0.02em]">{{ __('reports.title') }}</h1>
            <p class="mt-1 text-sm text-ink-600">{{ __('reports.subtitle') }}</p>
        </div>

        <x-ui.button href="{{ route('reports.create') }}">
            <x-ui.icon name="plus" class="h-4 w-4" />
            {{ __('reports.create') }}
        </x-ui.button>
    </div>

    <form method="GET" action="{{ route('reports.index') }}" class="mt-6 flex flex-wrap items-center gap-2 border-y border-rule py-3">
        <div class="relative min-w-56 flex-1">
            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-500">
                <x-ui.icon name="search" class="h-4 w-4" />
            </span>
            <input
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="{{ __('reports.search_placeholder') }}"
                class="min-h-10 w-full rounded-lg border border-ink-300 bg-paper py-2.5 pl-9 pr-3 text-sm placeholder:text-ink-500 focus:border-ink-400 focus:outline-2 focus:outline-offset-2 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60"
            >
        </div>

        <select name="status" class="min-h-10 rounded-lg border border-ink-300 bg-paper px-3 py-2.5 text-sm focus:border-ink-400 focus:outline-2 focus:outline-offset-2 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60">
            <option value="">{{ __('reports.filter_status') }}: {{ __('common.all') }}</option>
            @foreach (['draft' => 'status_draft', 'published' => 'status_published', 'hidden' => 'status_hidden'] as $value => $key)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ __('reports.'.$key) }}</option>
            @endforeach
        </select>

        <select name="sort" class="min-h-10 rounded-lg border border-ink-300 bg-paper px-3 py-2.5 text-sm focus:border-ink-400 focus:outline-2 focus:outline-offset-2 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60">
            @foreach (['updated' => 'sort_updated', 'newest' => 'sort_newest', 'likes' => 'sort_likes', 'popularity' => 'sort_popularity'] as $value => $key)
                <option value="{{ $value }}" @selected(request('sort', 'updated') === $value)>{{ __('reports.'.$key) }}</option>
            @endforeach
        </select>

        <x-ui.button type="submit" variant="secondary">{{ __('common.apply') }}</x-ui.button>

        @if (request()->hasAny(['q', 'status', 'sort']))
            <a href="{{ route('reports.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-ink-600 hover:text-ink-900">
                {{ __('common.reset') }}
            </a>
        @endif
    </form>

    @if ($reports->isEmpty())
        <div class="mt-6">
            <x-ui.empty-state icon="document" :title="__('reports.empty_title')" :text="__('reports.empty_text')">
                <div class="flex flex-wrap justify-center gap-2">
                    <x-ui.button href="{{ route('reports.create') }}">{{ __('reports.empty_cta') }}</x-ui.button>
                    <x-ui.button href="{{ route('templates.index') }}" variant="secondary">{{ __('nav.templates') }}</x-ui.button>
                </div>
            </x-ui.empty-state>
        </div>
    @else
        <div class="mt-4 overflow-x-auto">
            <table class="w-full min-w-[54rem] border-collapse text-sm">
                <caption class="sr-only">{{ __('reports.title') }}</caption>
                <thead>
                    <tr class="border-b border-rule text-left text-xs text-ink-500">
                        <th scope="col" class="py-2.5 pr-4 font-medium">{{ __('reports.form_title') }}</th>
                        <th scope="col" class="hidden px-4 py-2.5 font-medium md:table-cell">{{ __('reports.form_category') }}</th>
                        <th scope="col" class="hidden px-4 py-2.5 font-medium lg:table-cell">{{ __('reports.card_rows', ['count' => '']) }}</th>
                        <th scope="col" class="hidden px-4 py-2.5 font-medium sm:table-cell">{{ __('workshop.detail_updated') }}</th>
                        <th scope="col" class="px-4 py-2.5 text-right font-medium">{{ __('common.views') }}</th>
                        <th scope="col" class="px-4 py-2.5 text-right font-medium">{{ __('common.likes') }}</th>
                        <th scope="col" class="px-4 py-2.5 text-right font-medium">{{ __('common.status') }}</th>
                        <th scope="col" class="py-2.5 pl-4 text-right font-medium">{{ __('common.actions') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-rule/70">
                    @foreach ($reports as $report)
                        <tr class="group">
                            <th scope="row" class="max-w-md py-3 pr-4 text-left font-normal">
                                <a href="{{ route('reports.show', $report) }}" class="block truncate font-medium text-ink-900 hover:text-accent-800">
                                    {{ $report->title }}
                                </a>
                                <span class="mt-0.5 block truncate text-xs text-ink-500">
                                    {{ $report->periodLabel() ?? __('reports.card_no_period') }}
                                    <span aria-hidden="true">/</span>
                                    {{ $report->currency }}
                                </span>
                            </th>
                            <td class="hidden px-4 py-3 text-ink-600 md:table-cell">{{ $report->categoryLabel() }}</td>
                            <td class="num hidden px-4 py-3 text-ink-600 lg:table-cell">{{ $report->rows_count }}</td>
                            <td class="num hidden px-4 py-3 text-xs text-ink-500 sm:table-cell">{{ $report->updated_at->format('d.m.Y') }}</td>
                            <td class="num px-4 py-3 text-right text-ink-600">{{ $report->views_count }}</td>
                            <td class="num px-4 py-3 text-right text-ink-600">{{ $report->likes_count }}</td>
                            <td class="px-4 py-3 text-right">
                                <x-ui.badge :color="$report->status === 'published' ? 'green' : ($report->status === 'hidden' ? 'amber' : 'gray')">
                                    {{ $report->statusLabel() }}
                                </x-ui.badge>
                            </td>
                            <td class="py-3 pl-4">
                                <div class="flex items-center justify-end gap-0.5">
                                    <a href="{{ route('reports.edit', $report) }}" title="{{ __('common.edit') }}" class="grid h-9 w-9 place-items-center rounded-md text-ink-500 hover:bg-paper-2 hover:text-ink-900">
                                        <x-ui.icon name="pencil" class="h-4 w-4" />
                                        <span class="sr-only">{{ __('common.edit') }}</span>
                                    </a>
                                    <a href="{{ route('reports.pdf', $report) }}" title="{{ __('reports.pdf') }}" class="grid h-9 w-9 place-items-center rounded-md text-ink-500 hover:bg-paper-2 hover:text-ink-900">
                                        <x-ui.icon name="pdf" class="h-4 w-4" />
                                        <span class="sr-only">{{ __('reports.pdf') }}</span>
                                    </a>

                                    <form method="POST" action="{{ route('reports.duplicate', $report) }}">
                                        @csrf
                                        <button type="submit" title="{{ __('common.duplicate') }}" class="grid h-9 w-9 place-items-center rounded-md text-ink-500 hover:bg-paper-2 hover:text-ink-900">
                                            <x-ui.icon name="copy" class="h-4 w-4" />
                                            <span class="sr-only">{{ __('common.duplicate') }}</span>
                                        </button>
                                    </form>

                                    <form method="POST" action="{{ route('reports.destroy', $report) }}" onsubmit="return confirm(@js(__('reports.delete_confirm', ['title' => $report->title])));">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="{{ __('common.delete') }}" class="grid h-9 w-9 place-items-center rounded-md text-ink-500 hover:bg-danger-50 hover:text-danger-700">
                                            <x-ui.icon name="trash" class="h-4 w-4" />
                                            <span class="sr-only">{{ __('common.delete') }}</span>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $reports->links() }}
        </div>
    @endif
</x-layouts.app>
