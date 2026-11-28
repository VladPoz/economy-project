@php
    $layoutComponent = $shared && ! auth()->check() ? 'layouts.guest' : 'layouts.app';
    $totalRows = $report->rows->where('row_type', 'total');
    if ($totalRows->isEmpty()) {
        $totalRows = $report->rows->where('row_type', 'data');
    }
    $chartData = $report->columns->map(function ($column) use ($totalRows) {
        return round($totalRows->sum(fn ($row) => (float) ($row->cells->firstWhere('report_column_id', $column->id)?->calculated_value ?? 0)), 2);
    });
@endphp

<x-dynamic-component :component="$layoutComponent" :title="$report->title">

    @if ($shared)
        <div class="mb-4 flex items-start gap-3 rounded-xl border border-info-200 bg-info-50 px-4 py-3 text-sm text-info-800">
            <x-ui.icon name="share" class="mt-0.5 h-4 w-4 shrink-0" />
            <p>{{ __('reports.share_text') }}</p>
        </div>
    @endif

    <div class="flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            @unless ($shared)
                <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-ink-500 hover:text-ink-800">
                    <x-ui.icon name="chevron-left" class="h-4 w-4" />
                    {{ __('builder.back') }}
                </a>
            @endunless

            <div class="mt-2 flex flex-wrap items-center gap-2">
                <h1 class="text-2xl font-semibold tracking-[-0.02em]">{{ $report->title }}</h1>
                <x-ui.badge color="blue">{{ $report->categoryLabel() }}</x-ui.badge>
                @if ($report->isPublished())
                    <x-ui.badge color="green">{{ __('reports.status_published') }}</x-ui.badge>
                @else
                    <x-ui.badge color="gray">{{ $report->statusLabel() }}</x-ui.badge>
                @endif
            </div>

            <p class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-ink-600">
                <span>{{ $report->user->name }}</span>
                @if ($report->periodLabel())
                    <span aria-hidden="true">/</span>
                    <span>{{ $report->periodLabel() }}</span>
                @endif
                <span aria-hidden="true">/</span>
                <span>{{ $report->currency }}</span>
                <span aria-hidden="true">/</span>
                <span>{{ __('reports.updated_at') }} {{ $report->updated_at->format('d.m.Y H:i') }}</span>
            </p>

            @if ($report->description)
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-ink-600">{{ $report->description }}</p>
            @endif
        </div>

        <div class="flex flex-wrap items-center gap-2">
            @if ($canManage)
                <x-ui.button href="{{ route('reports.edit', $report) }}" variant="secondary">
                    <x-ui.icon name="pencil" class="h-4 w-4" />
                    {{ __('common.edit') }}
                </x-ui.button>
            @endif

            <x-ui.button href="{{ route('reports.pdf', $report) }}" variant="secondary">
                <x-ui.icon name="pdf" class="h-4 w-4" />
                {{ __('reports.pdf') }}
            </x-ui.button>

            @include('reports.partials.like-button')

            @unless ($shared)
                @include('reports.partials.share-modal')
                @include('reports.partials.complaint-modal')
            @endunless

            @if ($canManage)
                @if ($report->isPublished())
                    <form method="POST" action="{{ route('reports.unpublish', $report) }}">
                        @csrf
                        <x-ui.button type="submit" variant="ghost" size="md">{{ __('common.unpublish') }}</x-ui.button>
                    </form>
                @else
                    <form method="POST" action="{{ route('reports.publish', $report) }}">
                        @csrf
                        <x-ui.button type="submit">{{ __('common.publish') }}</x-ui.button>
                    </form>
                @endif
            @endif
        </div>
    </div>

    <div class="mt-5 flex flex-wrap items-center gap-x-5 gap-y-2 border-y border-rule py-2.5 text-xs text-ink-500">
        <span class="inline-flex items-center gap-1.5"><x-ui.icon name="eye" class="h-3.5 w-3.5" />{{ $report->views_count }} {{ __('workshop.views') }}</span>
        <span class="inline-flex items-center gap-1.5"><x-ui.icon name="heart" class="h-3.5 w-3.5" />{{ $report->likes_count }} {{ __('workshop.likes') }}</span>
        <span class="inline-flex items-center gap-1.5"><x-ui.icon name="download" class="h-3.5 w-3.5" />{{ $report->imports_count }} {{ __('workshop.imports') }}</span>
        <span class="ml-auto">{{ __('reports.card_rows', ['count' => $report->rows->count()]) }}</span>
    </div>

    <x-ui.card class="mt-4" padding="p-0">
        @include('reports.partials.table', ['report' => $report, 'columns' => $report->columns, 'rows' => $report->rows])
    </x-ui.card>

    @if ($balanceEnabled && $balanceHasInputs)
        @include('reports.partials.balance-ratios', ['report' => $report, 'balanceResults' => $balanceResults])
    @endif

    @if ($report->settingsValue('show_chart', true) && $chartData->filter(fn ($value) => $value != 0)->isNotEmpty())
        <x-ui.card class="mt-4">
            <div>
                <h2 class="text-base font-semibold">{{ __('builder.chart_title') }}</h2>
                <p class="mt-1 text-xs text-ink-500">{{ __('builder.chart_hint') }}</p>
            </div>
            <div class="mt-4 h-56">
                <canvas id="report-chart" aria-hidden="true"></canvas>
            </div>
        </x-ui.card>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const canvas = document.getElementById('report-chart');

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

    @if ($canManage)
        <div class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-danger-100 bg-danger-50/40 px-4 py-3">
            <p class="text-sm text-ink-600">{{ __('reports.delete_confirm', ['title' => $report->title]) }}</p>
            <form method="POST" action="{{ route('reports.destroy', $report) }}" onsubmit="return confirm(@js(__('reports.delete_confirm', ['title' => $report->title])));">
                @csrf
                @method('DELETE')
                <x-ui.button type="submit" variant="danger" size="sm">
                    <x-ui.icon name="trash" class="h-4 w-4" />
                    {{ __('common.delete') }}
                </x-ui.button>
            </form>
        </div>
    @endif

</x-dynamic-component>
