@php
    $decimals = (int) $report->settingsValue('decimals', 2);
    $company = $report->settingsValue('company');
    $currency = $report->currencySymbol();

    $format = function ($value, $row) use ($report, $decimals, $locale) {
        return match ($row->value_format) {
            'currency' => \App\Support\NumberFormat::currency($value, $report->currency, $locale, $decimals),
            'percent' => \App\Support\NumberFormat::percent($value, $locale),
            default => \App\Support\NumberFormat::number($value, $locale, $decimals),
        };
    };

    $compact = fn ($value) => \App\Support\NumberFormat::compact($value, $locale);
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}">
<head>
    <meta charset="utf-8">
    <title>{{ $report->title }}</title>
    <style>
        * { box-sizing: border-box; }

        @page {
            margin: 28px 30px 42px;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10px;
            color: #1f2f3a;
            margin: 0;
        }

        .header {
            border-bottom: 2px solid #1b2a34;
            padding-bottom: 12px;
            margin-bottom: 16px;
        }

        .header-table {
            width: 100%;
<<<<<<< HEAD
            border-collapse: collapse;
=======
            border-collapse: collapse
>>>>>>> 7351841 (03.12.26 fixed UI)
        }

        .header-table td {
            vertical-align: top;
            padding: 0;
        }

        .brand {
<<<<<<< HEAD
            font-size: 16px;
            font-weight: bold;
            color: #1b2a34;
            letter-spacing: -0.2px;
        }

        .brand-mark {
            display: inline-block;
            width: 22px;
            height: 22px;
            line-height: 22px;
            text-align: center;
            border-radius: 6px;
            background: #0f7a58;
            color: #ffffff;
            font-size: 12px;
            font-weight: bold;
            margin-right: 6px;
=======
            display: inline-flex;
            align-items: center;
            gap: 9px;

            font-size: 16px;
            font-weight: 700;
            letter-spacing: -0.3px;
            color: #1b2a34;
        }

        .brand-mark {
            transform: translate(0, 50%);
            display: inline-block;
            box-sizing: border-box;

            padding: 6px 10px;

            border-radius: 7px;
            background: #0f7a58;
            color: #fff;

            font-size: 14px;
            font-weight: 700;
            line-height: 1;
>>>>>>> 7351841 (03.12.26 fixed UI)
        }

        .company {
            font-size: 9px;
            color: #5d6b76;
            margin-top: 2px;
        }

        .meta {
            text-align: right;
            font-size: 9px;
            color: #5d6b76;
            line-height: 1.6;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            color: #1b2a34;
            margin: 0 0 4px;
        }

        .subtitle {
            font-size: 9px;
            color: #4d5c67;
            margin: 0;
        }

        .badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 10px;
            background: #eef6f2;
            color: #047857;
            font-size: 8px;
            font-weight: bold;
            margin-left: 6px;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .summary td {
            width: 25%;
            padding: 8px 10px;
            background: #f6f7f9;
            border: 1px solid #d9dee2;
        }

        .summary .label {
            font-size: 8px;
            color: #5d6b76;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .summary .value {
            font-size: 12px;
            font-weight: bold;
            color: #1b2a34;
            margin-top: 2px;
        }

        table.report {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        table.report th {
            background: #1b2a34;
            color: #ffffff;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            padding: 7px 8px;
            text-align: right;
        }

        table.report th.label {
            text-align: left;
        }

        table.report td {
            padding: 6px 8px;
            border-bottom: 1px solid #d9dee2;
            font-size: 9px;
            vertical-align: middle;
        }

        table.report td.label {
            text-align: left;
            color: #274561;
        }

        table.report td.num {
            text-align: right;
            font-variant-numeric: tabular-nums;
        }

        tr.header-row td {
            background: #f2f4f5;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.4px;
            color: #4d5c67;
            border-bottom: 1px solid #c9d7e4;
        }

        tr.total-row td {
            background: #eef6f2;
            border-top: 1px solid #b9d9cc;
            border-bottom: 1px solid #b9d9cc;
            font-weight: bold;
            color: #0d5f46;
        }

        tr.spacer-row td {
            border: none;
            height: 6px;
            padding: 0;
        }

        .chart-title {
            font-size: 10px;
            font-weight: bold;
            color: #1b2a34;
            margin: 0 0 8px;
        }

        .chart {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
        }

        .chart td {
            vertical-align: bottom;
            padding: 0 5px;
            text-align: center;
        }

        .bar-track {
            height: 90px;
            background: #f2f4f5;
            border-radius: 3px;
            position: relative;
        }

        .bar {
            background: #0f7a58;
            border-radius: 3px;
            position: absolute;
            bottom: 0;
            left: 0;
            width: 100%;
        }

        .bar-value {
            font-size: 7px;
            color: #3a4a55;
            margin-bottom: 2px;
        }

        .bar-label {
            font-size: 7px;
            color: #5d6b76;
            margin-top: 3px;
        }

        .footer {
            position: fixed;
            bottom: -26px;
            left: 0;
            right: 0;
            border-top: 1px solid #d9dee2;
            padding-top: 6px;
            font-size: 7px;
            color: #9aa5ac;
        }

        .footer .right {
            float: right;
        }

        .page-number:after {
            content: counter(page);
        }
    </style>
</head>
<body>
    <div class="header">
        <table class="header-table">
            <tr>
                <td>
                    <div class="brand"><span class="brand-mark">F</span>{{ __('app.app_name') }}</div>
                    @if ($company)
                        <div class="company">{{ $company }}</div>
                    @endif
                </td>
                <td class="meta">
                    {{ __('reports.updated_at') }}: {{ $report->updated_at->format('d.m.Y H:i') }}<br>
                    {{ __('workshop.detail_author') }}: {{ $report->user->name }}
                </td>
            </tr>
        </table>
    </div>

    <h1 class="title">
        {{ $report->title }}
        <span class="badge">{{ $report->categoryLabel() }}</span>
    </h1>
    <p class="subtitle">
        @if ($report->periodLabel())
            {{ __('common.period') }}: {{ $report->periodLabel() }} ·
        @endif
        {{ __('common.currency') }}: {{ $currency }} ({{ $report->currency }})
    </p>

    @if ($report->description)
        <p class="subtitle" style="margin-top: 6px;">{{ $report->description }}</p>
    @endif

    <table class="summary" style="margin-top: 14px;">
        <tr>
            <td>
                <div class="label">{{ __('common.likes') }}</div>
                <div class="value">{{ $report->likes_count }}</div>
            </td>
            <td>
                <div class="label">{{ __('common.imports') }}</div>
                <div class="value">{{ $report->imports_count }}</div>
            </td>
            <td>
                <div class="label">{{ __('common.views') }}</div>
                <div class="value">{{ $report->views_count }}</div>
            </td>
            <td>
                <div class="label">{{ __('reports.card_rows', ['count' => $rows->count()]) }}</div>
                <div class="value">{{ $columns->count() }} {{ __('builder.column_label') }}</div>
            </td>
        </tr>
    </table>

    <table class="report">
        <thead>
            <tr>
                <th class="label">{{ __('builder.row_label') }}</th>
                @foreach ($columns as $column)
                    <th>{{ $column->label }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                @if ($row->row_type === 'spacer')
                    <tr class="spacer-row"><td colspan="{{ $columns->count() + 1 }}"></td></tr>
                @elseif ($row->row_type === 'header')
                    <tr class="header-row">
                        <td class="label" colspan="{{ $columns->count() + 1 }}">{{ $row->label }}</td>
                    </tr>
                @else
                    <tr class="{{ $row->row_type === 'total' ? 'total-row' : '' }}">
                        <td class="label" style="padding-left: {{ 8 + (int) $row->indent * 12 }}px;">{{ $row->label }}</td>
                        @foreach ($columns as $column)
                            @php
                                $cell = $row->cells->firstWhere('report_column_id', $column->id);
                            @endphp
                            <td class="num">
                                @if ($cell?->error)
                                    #
                                @else
                                    {{ $format($cell?->calculated_value, $row) }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>

    @if ($balanceEnabled && $balanceHasInputs)
        @php
            $ratioGroups = \App\Support\BalanceRatios::RATIO_GROUPS;
            $ratioValues = $balanceResults['values'] ?? [];
            $riskZone = $balanceResults['zone'] ?? null;
        @endphp

        <p class="chart-title">{{ __('balance.results_title') }}</p>
        <table class="report ratios">
            <thead>
                <tr>
                    <th class="label">{{ __('balance.ratio_column') }}</th>
                    <th>{{ __('balance.value_column') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($ratioGroups as $group => $keys)
                    <tr class="header-row">
                        <td class="label" colspan="2">{{ __('balance.groups.'.$group) }}</td>
                    </tr>

                    @foreach ($keys as $key)
                        <tr>
                            <td class="label">{{ __('balance.ratios.'.$key) }}</td>
                            <td class="num">
                                {{ \App\Support\BalanceRatios::format($ratioValues[$key] ?? null, $key, $report->currency, $locale) }}
                                @if ($key === 'bankruptcy_risk_score' && $riskZone)
                                    · {{ __('balance.zones.'.$riskZone) }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>
    @endif

    @if ($report->settingsValue('show_chart', true) && $chart['data'] && max(array_map(fn ($value) => abs($value), $chart['data'])) > 0)
        <p class="chart-title">{{ __('builder.chart_title') }}</p>
        <table class="chart">
            <tr>
                @foreach ($chart['labels'] as $index => $label)
                    @php
                        $value = (float) ($chart['data'][$index] ?? 0);
                        $height = max(2, min(90, (int) round(abs($value) / max(1, $chart['max']) * 90)));
                    @endphp
                    <td>
                        <div class="bar-value">{{ $compact($value) }}</div>
                        <div class="bar-track">
                            <div class="bar" style="height: {{ $height }}px;"></div>
                        </div>
                        <div class="bar-label">{{ $label }}</div>
                    </td>
                @endforeach
            </tr>
        </table>
    @endif

    <div class="footer">
        {{ __('app.app_name') }} · {{ __('app.tagline') }}
        <span class="right">{{ $report->shareUrl() }} · {{ __('common.total') }} <span class="page-number"></span></span>
    </div>
</body>
</html>
