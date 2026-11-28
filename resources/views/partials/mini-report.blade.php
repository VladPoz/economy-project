@php
    $visibleColumns = $report->columns->take($columns ?? 4);
    $visibleRows = $report->rows
        ->whereNotIn('row_type', ['spacer'])
        ->take($rows ?? 5);

    $format = function ($value, $row) use ($report) {
        if ($value === null) {
            return '';
        }

        return match ($row->value_format) {
            'currency' => \App\Support\NumberFormat::currency($value, $report->currency, app()->getLocale(), 0),
            'percent' => \App\Support\NumberFormat::percent($value, app()->getLocale()),
            default => \App\Support\NumberFormat::number($value, app()->getLocale(), 0),
        };
    };
@endphp

<div class="scrollbar-thin overflow-x-auto">
    <table class="w-full border-collapse text-sm">
        <caption class="sr-only">{{ $report->title }}</caption>
        <thead>
            <tr class="border-b border-rule text-xs text-ink-500">
                <th scope="col" class="py-2 pr-3 text-left font-medium">
                    <span class="sr-only">{{ __('builder.row_label') }}</span>
                </th>
                @foreach ($visibleColumns as $column)
                    <th scope="col" class="whitespace-nowrap px-2 py-2 text-right font-medium">
                        {{ $column->label }}
                    </th>
                @endforeach
            </tr>
        </thead>
        <tbody class="divide-y divide-rule/70">
            @forelse ($visibleRows as $row)
                <tr class="{{ $row->row_type === 'total' ? 'bg-accent-50/50 font-semibold' : '' }}">
                    <th scope="row" class="max-w-44 py-2 pr-3 text-left font-normal leading-snug text-ink-700">
                        {{ $row->label }}
                    </th>
                    @foreach ($visibleColumns as $column)
                        @php $cell = $row->cells->firstWhere('report_column_id', $column->id); @endphp
                        <td class="num whitespace-nowrap px-2 py-2 text-right text-ink-800">
                            {{ $format($cell?->calculated_value, $row) }}
                        </td>
                    @endforeach
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $visibleColumns->count() + 1 }}" class="py-6 text-center text-sm text-ink-500">
                        {{ __('reports.empty_title') }}
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
