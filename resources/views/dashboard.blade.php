<x-layouts.app :title="__('dashboard.title')">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-[-0.02em]">{{ __('dashboard.welcome', ['name' => auth()->user()->name]) }}</h1>
            <p class="mt-1 text-sm text-ink-600">{{ __('dashboard.subtitle') }}</p>
        </div>

        <x-ui.button href="{{ route('reports.create') }}">
            <x-ui.icon name="plus" class="h-4 w-4" />
            {{ __('reports.create') }}
        </x-ui.button>
    </div>

    <div class="mt-8 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
        <x-ui.stat-card :label="__('dashboard.stats_reports')" :value="$stats['reports']" />
        <x-ui.stat-card :label="__('dashboard.stats_likes')" :value="$stats['likes']" />
        <x-ui.stat-card :label="__('dashboard.stats_imports')" :value="$stats['imports']" />
        <x-ui.stat-card :label="__('dashboard.stats_views')" :value="$stats['views']" />
    </div>

    <div class="mt-8 grid gap-6 xl:grid-cols-[1.6fr_1fr]">
        <x-ui.card>
            <div class="flex items-center justify-between gap-4">
                <div>
                    <h2 class="text-base font-semibold">{{ __('dashboard.chart_title') }}</h2>
                    <p class="mt-1 text-xs text-ink-500">{{ __('dashboard.subtitle') }}</p>
                </div>
            </div>

            @if (array_sum($chart['data']) > 0)
                <div class="mt-5 h-64">
                    <canvas id="dashboard-chart" aria-hidden="true"></canvas>
                </div>
            @else
                <div class="mt-5 flex h-64 items-center justify-center rounded-lg border border-dashed border-rule text-sm text-ink-500">
                    {{ __('dashboard.chart_empty') }}
                </div>
            @endif
        </x-ui.card>

        <div>
            <h2 class="text-base font-semibold">{{ __('dashboard.quick') }}</h2>

            <div class="mt-3 divide-y divide-rule border-y border-rule">
                <a href="{{ route('reports.create') }}" class="group flex items-center justify-between gap-3 py-3.5">
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold text-ink-900 group-hover:text-accent-800">{{ __('dashboard.new_report') }}</span>
                        <span class="mt-0.5 block text-xs text-ink-500">{{ __('dashboard.new_report_text') }}</span>
                    </span>
                    <x-ui.icon name="arrow-right" class="h-4 w-4 shrink-0 text-ink-400" />
                </a>

                <a href="{{ route('workshop.index') }}" class="group flex items-center justify-between gap-3 py-3.5">
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold text-ink-900 group-hover:text-accent-800">{{ __('dashboard.browse_workshop') }}</span>
                        <span class="mt-0.5 block text-xs text-ink-500">{{ __('dashboard.browse_workshop_text') }}</span>
                    </span>
                    <x-ui.icon name="arrow-right" class="h-4 w-4 shrink-0 text-ink-400" />
                </a>

                <a href="{{ route('templates.index') }}" class="group flex items-center justify-between gap-3 py-3.5">
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold text-ink-900 group-hover:text-accent-800">{{ __('nav.templates') }}</span>
                        <span class="mt-0.5 block text-xs text-ink-500">{{ __('dashboard.templates_text') }}</span>
                    </span>
                    <x-ui.icon name="arrow-right" class="h-4 w-4 shrink-0 text-ink-400" />
                </a>
            </div>
        </div>
    </div>

    <section class="mt-8">
        <div class="flex items-center justify-between gap-4">
            <h2 class="text-base font-semibold">{{ __('dashboard.recent') }}</h2>
            <a href="{{ route('reports.index') }}" class="text-sm font-semibold text-accent-800 hover:text-accent-900">
                {{ __('dashboard.view_all') }}
            </a>
        </div>

        @if ($recent->isEmpty())
            <div class="mt-3">
                <x-ui.empty-state icon="document" :title="__('dashboard.empty_title')" :text="__('dashboard.empty_text')">
                    <x-ui.button href="{{ route('reports.create') }}">{{ __('dashboard.empty_cta') }}</x-ui.button>
                </x-ui.empty-state>
            </div>
        @else
            <div class="mt-3 overflow-x-auto border-y border-rule">
                <table class="w-full min-w-[42rem] border-collapse text-sm">
                    <thead>
                        <tr class="border-b border-rule text-left text-xs text-ink-500">
                            <th scope="col" class="py-2.5 pr-4 font-medium">{{ __('reports.form_title') }}</th>
                            <th scope="col" class="hidden px-4 py-2.5 font-medium sm:table-cell">{{ __('reports.form_category') }}</th>
                            <th scope="col" class="hidden px-4 py-2.5 font-medium md:table-cell">{{ __('workshop.detail_updated') }}</th>
                            <th scope="col" class="px-4 py-2.5 text-right font-medium">{{ __('common.views') }}</th>
                            <th scope="col" class="px-4 py-2.5 text-right font-medium">{{ __('common.likes') }}</th>
                            <th scope="col" class="py-2.5 pl-4 text-right font-medium">{{ __('common.status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule/70">
                        @foreach ($recent as $report)
                            <tr>
                                <th scope="row" class="max-w-xs py-3 pr-4 text-left font-normal">
                                    <a href="{{ route('reports.show', $report) }}" class="block truncate font-medium text-ink-900 hover:text-accent-800">
                                        {{ $report->title }}
                                    </a>
                                    <span class="mt-0.5 block truncate text-xs text-ink-500 md:hidden">{{ $report->updated_at->format('d.m.Y') }}</span>
                                </th>
                                <td class="hidden px-4 py-3 text-ink-600 sm:table-cell">{{ $report->categoryLabel() }}</td>
                                <td class="num hidden px-4 py-3 text-xs text-ink-500 md:table-cell">{{ $report->updated_at->format('d.m.Y') }}</td>
                                <td class="num px-4 py-3 text-right text-ink-600">{{ $report->views_count }}</td>
                                <td class="num px-4 py-3 text-right text-ink-600">{{ $report->likes_count }}</td>
                                <td class="py-3 pl-4 text-right">
                                    <x-ui.badge :color="$report->status === 'published' ? 'green' : ($report->status === 'hidden' ? 'amber' : 'gray')">
                                        {{ $report->statusLabel() }}
                                    </x-ui.badge>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    @if (array_sum($chart['data']) > 0)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const canvas = document.getElementById('dashboard-chart');

                if (!canvas || !window.Chart) {
                    return;
                }

                const theme = window.finChartTheme();

                new window.Chart(canvas, {
                    type: 'bar',
                    data: {
                        labels: @json($chart['labels']),
                        datasets: [{
                            data: @json($chart['data']),
                            backgroundColor: theme.accent,
                            hoverBackgroundColor: theme.accentHover,
                            borderRadius: 4,
                            maxBarThickness: 44,
                        }],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false },
                            tooltip: { titleFont: { family: theme.font }, bodyFont: { family: theme.font } },
                        },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0, color: theme.muted, font: { family: theme.font }, callback: (value) => theme.format(value) }, grid: { color: theme.grid } },
                            x: { grid: { display: false }, ticks: { color: theme.muted, font: { family: theme.font } } },
                        },
                    },
                });
            });
        </script>
    @endif
</x-layouts.app>
