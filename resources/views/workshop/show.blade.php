@php
    $totalRows = $report->rows->where('row_type', 'total');
    if ($totalRows->isEmpty()) {
        $totalRows = $report->rows->where('row_type', 'data');
    }
    $chartData = $report->columns->map(function ($column) use ($totalRows) {
        return round($totalRows->sum(fn ($row) => (float) ($row->cells->firstWhere('report_column_id', $column->id)?->calculated_value ?? 0)), 2);
    });
@endphp

@php $layoutComponent = auth()->check() ? 'layouts.app' : 'layouts.guest'; @endphp
<x-dynamic-component :component="$layoutComponent" :title="$report->title">
    <a href="{{ route('workshop.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-ink-600 hover:text-ink-800">
        <x-ui.icon name="chevron-left" class="h-4 w-4" />
        {{ __('workshop.title') }}
    </a>

    <div class="mt-4 grid gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <h1 class="text-2xl font-semibold tracking-[-0.02em]">{{ $report->title }}</h1>
                        <x-ui.badge color="blue">{{ $report->categoryLabel() }}</x-ui.badge>
                        @if ($isOwner)
                            <x-ui.badge color="amber">{{ __('workshop.own_report') }}</x-ui.badge>
                        @endif
                    </div>
                    <p class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-ink-600">
                        <span>{{ __('workshop.card_by', ['name' => $report->user->name]) }}</span>
                        @if ($report->periodLabel())
                            <span aria-hidden="true">/</span>
                            <span>{{ $report->periodLabel() }}</span>
                        @endif
                        <span aria-hidden="true">/</span>
                        <span class="num">{{ $report->currency }}</span>
                    </p>
                </div>
            </div>

            @if ($report->description)
                <x-ui.card class="mt-4">
                    <h2 class="text-sm font-semibold text-ink-800">{{ __('workshop.detail_about') }}</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-600">{{ $report->description }}</p>
                </x-ui.card>
            @endif

            <x-ui.card class="mt-4" padding="p-0">
                <div class="flex items-center justify-between gap-3 border-b border-rule px-4 py-3">
                    <h2 class="text-sm font-semibold text-ink-800">{{ __('workshop.detail_preview') }}</h2>
                    <span class="text-xs text-ink-600">{{ __('reports.card_rows', ['count' => $report->rows->count()]) }}</span>
                </div>
                @include('reports.partials.table', ['report' => $report, 'columns' => $report->columns, 'rows' => $report->rows])
            </x-ui.card>

            @if ($chartData->filter(fn ($value) => $value != 0)->isNotEmpty())
                <x-ui.card class="mt-4">
                    <h2 class="text-base font-semibold">{{ __('builder.chart_title') }}</h2>
                    <div class="mt-4 h-56">
                        <canvas id="workshop-chart" aria-hidden="true"></canvas>
                    </div>
                </x-ui.card>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const canvas = document.getElementById('workshop-chart');

                        if (!canvas || !window.Chart) {
                            return;
                        }

                        const theme = window.finChartTheme();

                        new window.Chart(canvas, {
                            type: 'bar',
                            data: {
                                labels: @json($report->columns->pluck('label')),
                                datasets: [{
                                    data: @json($chartData),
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
                                    y: { beginAtZero: true, grid: { color: theme.grid }, ticks: { color: theme.muted, font: { family: theme.font }, callback: (value) => theme.format(value) } },
                                    x: { grid: { display: false }, ticks: { color: theme.muted, font: { family: theme.font } } },
                                },
                            },
                        });
                    });
                </script>
            @endif
        </div>

        <div class="space-y-4">
            <x-ui.card>
                <h2 class="text-sm font-semibold text-ink-800">{{ __('workshop.detail_stats') }}</h2>

                <dl class="mt-3 divide-y divide-rule border-y border-rule text-sm">
                    <div class="flex items-center justify-between gap-2 py-2">
                        <dt class="text-ink-600">{{ __('common.views') }}</dt>
                        <dd class="num font-semibold text-ink-900">{{ $report->views_count }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2 py-2">
                        <dt class="text-ink-600">{{ __('common.likes') }}</dt>
                        <dd class="num font-semibold text-ink-900">{{ $report->likes_count }}</dd>
                    </div>
                    <div class="flex items-center justify-between gap-2 py-2">
                        <dt class="text-ink-600">{{ __('common.imports') }}</dt>
                        <dd class="num font-semibold text-ink-900">{{ $report->imports_count }}</dd>
                    </div>
                </dl>

                <div class="mt-4 flex flex-wrap items-center gap-2">
                    @include('reports.partials.like-button')
                    @include('reports.partials.import-button')
                    @include('reports.partials.complaint-modal')
                </div>

                <div class="mt-4 space-y-2 border-t border-rule pt-3 text-xs text-ink-600">
                    <p class="flex items-center justify-between gap-2">
                        <span>{{ __('workshop.detail_published') }}</span>
                        <span class="num font-medium text-ink-700">{{ $report->published_at?->format('d.m.Y') ?? '-' }}</span>
                    </p>
                    <p class="flex items-center justify-between gap-2">
                        <span>{{ __('workshop.detail_updated') }}</span>
                        <span class="num font-medium text-ink-700">{{ $report->updated_at->format('d.m.Y') }}</span>
                    </p>
                </div>
            </x-ui.card>

            <x-ui.card>
                <div class="flex items-center gap-3">
                    <x-ui.avatar :user="$report->user" size="h-10 w-10 text-sm" />
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-ink-900">{{ $report->user->name }}</p>
                        <p class="truncate text-xs text-ink-600">{{ $report->user->company ?: __('workshop.detail_author') }}</p>
                    </div>
                </div>

                @if ($report->user->bio)
                    <p class="mt-3 text-xs leading-relaxed text-ink-600">{{ $report->user->bio }}</p>
                @endif
            </x-ui.card>

            <x-ui.button href="{{ route('reports.pdf', $report) }}" variant="secondary" class="w-full">
                <x-ui.icon name="pdf" class="h-4 w-4" />
                {{ __('reports.pdf') }}
            </x-ui.button>
        </div>
    </div>
</x-dynamic-component>
