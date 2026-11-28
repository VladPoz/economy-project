@php
    $ratioGroups = \App\Support\BalanceRatios::RATIO_GROUPS;
    $values = $balanceResults['values'] ?? [];
    $zone = $balanceResults['zone'] ?? null;
    $locale = app()->getLocale();
    $zoneColor = match ($zone) {
        'high' => 'red',
        'grey' => 'amber',
        'low' => 'green',
        default => 'gray',
    };
@endphp

<section class="mt-4" aria-labelledby="balance-results-title">
    <x-ui.card padding="p-0">
        <div class="border-b border-rule px-4 py-3">
            <h2 id="balance-results-title" class="text-base font-semibold">{{ __('balance.results_title') }}</h2>
            <p class="mt-1 text-xs text-ink-500">{{ __('balance.results_hint') }}</p>
        </div>

        <div class="scrollbar-thin overflow-x-auto">
            <table class="min-w-full border-collapse text-sm">
                <caption class="sr-only">{{ __('balance.results_title') }}</caption>
                <thead>
                    <tr class="border-b border-rule">
                        <th scope="col" class="min-w-56 px-4 py-2.5 text-left text-xs font-medium text-ink-500">{{ __('balance.ratio_column') }}</th>
                        <th scope="col" class="min-w-64 px-4 py-2.5 text-left text-xs font-medium text-ink-500">{{ __('balance.formula_column') }}</th>
                        <th scope="col" class="min-w-32 px-4 py-2.5 text-right text-xs font-medium text-ink-500">{{ __('balance.value_column') }}</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($ratioGroups as $group => $keys)
                        <tr class="bg-paper-2/60">
                            <th scope="colgroup" colspan="3" class="px-4 py-2 text-left text-xs font-semibold text-ink-700">
                                {{ __('balance.groups.'.$group) }}
                            </th>
                        </tr>

                        @foreach ($keys as $key)
                            <tr class="border-b border-rule/60">
                                <th scope="row" class="px-4 py-2.5 text-left font-normal text-ink-800">
                                    {{ __('balance.ratios.'.$key) }}
                                </th>
                                <td class="px-4 py-2.5 text-xs leading-relaxed text-ink-500">
                                    {{ __('balance.formulas.'.$key) }}
                                </td>
                                <td class="num px-4 py-2.5 text-right font-medium text-ink-950">
                                    <span class="inline-flex flex-wrap items-center justify-end gap-2">
                                        {{ \App\Support\BalanceRatios::format($values[$key] ?? null, $key, $report->currency, $locale) }}

                                        @if ($key === 'bankruptcy_risk_score' && $zone)
                                            <x-ui.badge :color="$zoneColor">{{ __('balance.zones.'.$zone) }}</x-ui.badge>
                                        @endif
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </x-ui.card>
</section>
