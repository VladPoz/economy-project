@php
    $decimals = (int) $report->settingsValue('decimals', 2);
    $format = function ($value, $row) use ($report, $decimals) {
        return match ($row->value_format) {
            'currency' => \App\Support\NumberFormat::currency($value, $report->currency, app()->getLocale(), $decimals),
            'percent' => \App\Support\NumberFormat::percent($value, app()->getLocale()),
            default => \App\Support\NumberFormat::number($value, app()->getLocale(), $decimals),
        };
    };
@endphp

<div class="scrollbar-thin overflow-x-auto">
    <table class="min-w-full border-collapse text-sm">
        <caption class="sr-only">{{ $report->title }}</caption>
        <thead>
            <tr class="border-b border-rule">
                <th scope="col" class="sticky left-0 z-10 min-w-52 bg-paper px-4 py-2.5 text-left text-xs font-medium text-ink-500">
                    <span class="sr-only">{{ __('builder.row_label') }}</span>
                </th>
                @foreach ($columns as $column)
                    <th scope="col" class="min-w-32 px-4 py-2.5 text-right text-xs font-medium text-ink-500">
                        {{ $column->label }}
                    </th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @foreach ($rows as $row)
                @if ($row->row_type === 'spacer')
                    <tr class="h-3">
                        <td colspan="{{ $columns->count() + 1 }}"></td>
                    </tr>
                @elseif ($row->row_type === 'header')
                    <tr class="bg-paper-2/60">
                        <th scope="colgroup" colspan="{{ $columns->count() + 1 }}" class="px-4 py-2 text-left text-xs font-semibold text-ink-700">
                            {{ $row->label }}
                        </th>
                    </tr>
                @else
                    @php $isTotal = $row->row_type === 'total'; @endphp
                    <tr class="{{ $isTotal ? 'border-t border-ink-300 bg-accent-50/40 font-semibold' : 'border-b border-rule/60' }}">
                        <th
                            scope="row"
                            class="sticky left-0 z-10 px-4 py-2.5 text-left font-normal text-ink-800 {{ $isTotal ? 'bg-accent-50' : 'bg-paper' }}"
                            style="padding-left: {{ 16 + (int) $row->indent * 16 }}px"
                        >
                            {{ $row->label }}
                        </th>

                        @foreach ($columns as $column)
                            @php
                                $cell = $row->cells->firstWhere('report_column_id', $column->id);
                                $value = $cell?->calculated_value;
                            @endphp
                            <td class="num px-4 py-2.5 text-right {{ $isTotal ? 'text-ink-950' : 'text-ink-700' }}">
                                @if ($cell?->error)
                                    <span class="text-danger-600" title="{{ __('builder.error_'.$cell->error) }}">#{{ __('common.error') }}</span>
                                @else
                                    {{ $format($value, $row) }}
                                @endif
                            </td>
                        @endforeach
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
</div>
