@php
    $inputGroups = \App\Support\BalanceRatios::INPUT_GROUPS;
    $currencySymbol = $report->currencySymbol();
@endphp

<details class="mt-6 border border-rule bg-paper" @if ($balanceHasInputs) open @endif>
    <summary class="flex cursor-pointer list-none items-center justify-between gap-3 px-4 py-3 [&::-webkit-details-marker]:hidden">
        <span class="text-sm font-semibold text-ink-900">{{ __('balance.inputs_title') }}</span>
        <span class="inline-flex items-center gap-2 text-xs text-ink-500">
            {{ __('balance.inputs_summary') }}
            <x-ui.icon name="chevron-down" class="h-4 w-4" />
        </span>
    </summary>

    <form method="POST" action="{{ route('reports.balance-inputs', $report) }}" class="border-t border-rule">
        @csrf
        @method('PUT')

        <div class="grid gap-6 p-4 lg:grid-cols-2">
            @foreach ($inputGroups as $group => $keys)
                <fieldset class="min-w-0">
                    <legend class="text-xs font-semibold text-ink-500">{{ __('balance.groups.'.$group) }}</legend>

                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        @foreach ($keys as $key)
                            <label class="block min-w-0">
                                <span class="mb-1 block text-xs font-medium text-ink-700">{{ __('balance.inputs.'.$key) }}</span>

                                <span class="relative block">
                                    <input
                                        type="number"
                                        name="{{ $key }}"
                                        value="{{ old($key, $balanceInputs[$key] ?? '') }}"
                                        min="0"
                                        step="0.01"
                                        inputmode="decimal"
                                        class="num block min-h-10 w-full rounded-lg border border-ink-300 bg-paper py-2 pl-3 pr-10 text-right text-sm transition-colors placeholder:text-ink-500 focus:outline-2 focus:outline-offset-2 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60"
                                    >
                                    <span class="pointer-events-none absolute inset-y-0 right-3 flex items-center text-xs text-ink-500">{{ $currencySymbol }}</span>
                                </span>

                                @error($key)
                                    <span class="mt-1 block text-xs text-danger-700">{{ $message }}</span>
                                @enderror
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            @endforeach
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3 border-t border-rule px-4 py-3">
            <p class="max-w-prose text-xs leading-relaxed text-ink-500">{{ __('balance.inputs_hint') }}</p>
            <x-ui.button type="submit" size="sm">{{ __('balance.save') }}</x-ui.button>
        </div>
    </form>
</details>
