<x-layouts.app :title="__('admin.reports')">
    <div>
        <h1 class="text-2xl font-semibold tracking-[-0.02em]">{{ __('admin.reports_title') }}</h1>
        <p class="mt-1 text-sm text-ink-600">{{ __('admin.reports_subtitle') }}</p>
    </div>

    @include('admin.partials.nav')

    <form method="GET" action="{{ route('admin.reports.index') }}" class="flex flex-wrap items-center gap-2 border-y border-rule py-3">
        <div class="relative min-w-56 flex-1">
            <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-ink-600">
                <x-ui.icon name="search" class="h-4 w-4" />
            </span>
            <input
                type="search"
                name="q"
                value="{{ request('q') }}"
                placeholder="{{ __('admin.search_reports') }}"
                class="min-h-10 w-full rounded-lg border border-ink-300 bg-paper py-2.5 pl-9 pr-3 text-sm placeholder:text-ink-500 focus:border-ink-400 focus:outline-2 focus:outline-offset-2 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60"
            >
        </div>

        <select name="filter" class="min-h-10 rounded-lg border border-ink-300 bg-paper px-3 py-2.5 text-sm focus:border-ink-400 focus:outline-2 focus:outline-offset-2 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60">
            <option value="">{{ __('common.all') }}</option>
            @foreach (['published' => 'status_published', 'hidden' => 'hidden', 'trashed' => 'deleted'] as $value => $key)
                <option value="{{ $value }}" @selected(request('filter') === $value)>{{ __('admin.'.$key) }}</option>
            @endforeach
        </select>

        <x-ui.button type="submit" variant="secondary">{{ __('common.apply') }}</x-ui.button>

        @if (request()->hasAny(['q', 'filter']))
            <a href="{{ route('admin.reports.index') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-ink-600 hover:text-ink-900">
                {{ __('common.reset') }}
            </a>
        @endif
    </form>

    @if ($reports->isEmpty())
        <div class="mt-6">
            <x-ui.empty-state icon="document" :title="__('admin.empty_reports')" />
        </div>
    @else
        <div class="mt-4 border-y border-rule">
            <div class="scrollbar-thin overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead>
                        <tr class="border-b border-rule bg-paper-2 text-left text-xs font-medium text-ink-500">
                            <th class="px-4 py-3">{{ __('admin.report') }}</th>
                            <th class="px-4 py-3">{{ __('admin.author') }}</th>
                            <th class="px-4 py-3">{{ __('common.status') }}</th>
                            <th class="num px-4 py-3 text-center">{{ __('common.likes') }}</th>
                            <th class="num px-4 py-3 text-center">{{ __('common.imports') }}</th>
                            <th class="num px-4 py-3 text-center">{{ __('admin.complaints') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule/70">
                        @foreach ($reports as $report)
                            <tr class="{{ $report->trashed() ? 'opacity-60' : '' }}">
                                <td class="px-4 py-3">
                                    <p class="max-w-xs truncate font-medium text-ink-900">{{ $report->title }}</p>
                                    <p class="text-xs text-ink-600">{{ $report->categoryLabel() }} · {{ $report->currency }}</p>
                                </td>
                                <td class="px-4 py-3 text-ink-600">
                                    <span class="block max-w-40 truncate">{{ $report->user?->name ?? '-' }}</span>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($report->trashed())
                                        <x-ui.badge color="red">{{ __('admin.deleted') }}</x-ui.badge>
                                    @elseif ($report->status === 'hidden')
                                        <x-ui.badge color="amber">{{ __('admin.hidden') }}</x-ui.badge>
                                    @elseif ($report->isPublished())
                                        <x-ui.badge color="green">{{ __('reports.status_published') }}</x-ui.badge>
                                    @else
                                        <x-ui.badge color="gray">{{ $report->statusLabel() }}</x-ui.badge>
                                    @endif
                                </td>
                                <td class="num px-4 py-3 text-center text-ink-600">{{ $report->likes_count }}</td>
                                <td class="num px-4 py-3 text-center text-ink-600">{{ $report->imports_count }}</td>
                                <td class="num px-4 py-3 text-center text-ink-600">{{ $report->complaints_count }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-1">
                                        @if ($report->trashed())
                                            <form method="POST" action="{{ route('admin.reports.restore', $report->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <x-ui.button type="submit" variant="secondary" size="sm">
                                                    <x-ui.icon name="refresh" class="h-3.5 w-3.5" />
                                                    {{ __('admin.restore') }}
                                                </x-ui.button>
                                            </form>
                                        @else
                                            @if ($report->status === 'hidden')
                                                <form method="POST" action="{{ route('admin.reports.unhide', $report) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <x-ui.button type="submit" variant="secondary" size="sm">{{ __('admin.unhide') }}</x-ui.button>
                                                </form>
                                            @else
                                                <form method="POST" action="{{ route('admin.reports.hide', $report) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <x-ui.button type="submit" variant="secondary" size="sm">{{ __('admin.hide') }}</x-ui.button>
                                                </form>
                                            @endif

                                            <form method="POST" action="{{ route('admin.reports.destroy', $report) }}" onsubmit="return confirm(@js(__('admin.confirm_delete_report')));">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="grid h-8 w-8 place-items-center rounded-lg text-ink-600 transition-colors hover:bg-danger-50 hover:text-danger-600" title="{{ __('admin.delete') }}">
                                                    <x-ui.icon name="trash" class="h-4 w-4" />
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-6">
            {{ $reports->links() }}
        </div>
    @endif
</x-layouts.app>
