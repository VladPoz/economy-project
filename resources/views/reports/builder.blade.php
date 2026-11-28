@php
    $builderConfig = [
        'columns' => $structure['columns'],
        'rows' => $structure['rows'],
        'settings' => $report->settings ?? [],
        'currency' => $report->currency,
        'locale' => app()->getLocale(),
        'saveUrl' => route('reports.structure', $report),
        'csrf' => csrf_token(),
        'savedAt' => $report->updated_at->toIso8601String(),
        'errorLabels' => collect(['circular', 'div0', 'syntax', 'ref', 'unknown_function', 'invalid'])
            ->mapWithKeys(fn ($error) => [$error => __('builder.error_'.$error)])
            ->all(),
        'messages' => ['saveError' => __('common.error')],
    ];
@endphp

<x-layouts.app :title="__('builder.title')">
    <script type="application/json" id="builder-config">@json($builderConfig, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT)</script>

    <div x-data="builder(JSON.parse(document.getElementById('builder-config').textContent))">
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div class="min-w-0">
                <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-ink-500 hover:text-ink-800">
                    <x-ui.icon name="chevron-left" class="h-4 w-4" />
                    {{ __('builder.back') }}
                </a>

                <div class="mt-2 flex flex-wrap items-center gap-2">
                    <h1 class="truncate text-2xl font-semibold tracking-[-0.02em]">{{ $report->title }}</h1>
                    <x-ui.badge :color="$report->status === 'published' ? 'green' : ($report->status === 'hidden' ? 'amber' : 'gray')">
                        {{ $report->statusLabel() }}
                    </x-ui.badge>
                </div>

                <p class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-sm text-ink-600">
                    <span>{{ $report->categoryLabel() }}</span>
                    @if ($report->periodLabel())
                        <span aria-hidden="true">/</span>
                        <span>{{ $report->periodLabel() }}</span>
                    @endif
                    <span aria-hidden="true">/</span>
                    <span class="num">{{ $report->currency }}</span>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <x-ui.button type="button" variant="secondary" @click="save()" x-bind:disabled="saving">
                    <x-ui.icon name="check" class="h-4 w-4" />
                    {{ __('builder.save') }}
                </x-ui.button>

                <x-ui.button href="{{ route('reports.pdf', $report) }}" variant="secondary">
                    <x-ui.icon name="pdf" class="h-4 w-4" />
                    {{ __('reports.pdf') }}
                </x-ui.button>

                @if ($report->isPublished())
                    <form method="POST" action="{{ route('reports.unpublish', $report) }}">
                        @csrf
                        <x-ui.button type="submit" variant="ghost">{{ __('common.unpublish') }}</x-ui.button>
                    </form>
                @else
                    <form method="POST" action="{{ route('reports.publish', $report) }}">
                        @csrf
                        <x-ui.button type="submit">{{ __('common.publish') }}</x-ui.button>
                    </form>
                @endif
            </div>
        </div>

        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 border-y border-rule py-2 text-xs">
            <span x-show="saving" class="inline-flex items-center gap-1.5 text-ink-600">
                <x-ui.icon name="refresh" class="h-3.5 w-3.5 animate-spin motion-reduce:animate-none" />
                {{ __('builder.saving') }}
            </span>
            <span x-show="!saving && dirty" class="inline-flex items-center gap-1.5 text-warning-700">
                <x-ui.icon name="clock" class="h-3.5 w-3.5" />
                {{ __('builder.unsaved') }}
            </span>
            <span x-show="!saving && !dirty" class="inline-flex items-center gap-1.5 text-accent-700">
                <x-ui.icon name="check" class="h-3.5 w-3.5" />
                {{ __('builder.saved') }}
            </span>
            <span x-show="error" x-text="error" class="text-danger-700"></span>

            <span class="ml-auto text-ink-500">{{ __('builder.autosave') }}</span>
        </div>

        <p class="mt-3 text-xs leading-relaxed {{ $report->isPublished() ? 'text-accent-800' : 'text-warning-700' }}">
            {{ $report->isPublished() ? __('builder.published_hint') : __('builder.draft_hint') }}
        </p>

        <div class="mt-4" x-data="{ settingsOpen: false }">
            <x-ui.button type="button" variant="secondary" size="sm" @click="settingsOpen = !settingsOpen">
                <x-ui.icon name="settings" class="h-4 w-4" />
                {{ __('builder.settings') }}
            </x-ui.button>

            <div x-show="settingsOpen" x-cloak x-transition.opacity class="mt-3">
                <x-ui.card>
                    <form method="POST" action="{{ route('reports.update', $report) }}" class="grid gap-4 sm:grid-cols-2">
                        @csrf
                        @method('PUT')

                        <x-ui.input :label="__('reports.form_title')" name="title" :value="$report->title" required />
                        <x-ui.select :label="__('reports.form_category')" name="category">
                            @foreach (['pnl', 'balance', 'cashflow', 'budget', 'forecast', 'other'] as $category)
                                <option value="{{ $category }}" @selected($report->category === $category)>{{ __('categories.'.$category) }}</option>
                            @endforeach
                        </x-ui.select>

                        <div class="sm:col-span-2">
                            <x-ui.textarea :label="__('reports.form_description')" name="description" :value="$report->description" :rows="2" />
                        </div>

                        <x-ui.select :label="__('reports.form_currency')" name="currency">
                            @foreach (['KZT', 'RUB', 'USD', 'EUR'] as $currency)
                                <option value="{{ $currency }}" @selected($report->currency === $currency)>{{ $currency }}</option>
                            @endforeach
                        </x-ui.select>

                        <div class="grid grid-cols-2 gap-3">
                            <x-ui.input :label="__('reports.form_period_start')" name="period_start" type="date" :value="$report->period_start?->format('Y-m-d')" />
                            <x-ui.input :label="__('reports.form_period_end')" name="period_end" type="date" :value="$report->period_end?->format('Y-m-d')" />
                        </div>

                        <div class="flex justify-end border-t border-rule pt-4 sm:col-span-2">
                            <x-ui.button type="submit" size="sm">{{ __('common.save') }}</x-ui.button>
                        </div>
                    </form>

                    <div class="mt-4 grid gap-4 border-t border-rule pt-4 sm:grid-cols-3">
                        <label class="block">
                            <span class="mb-1.5 block text-sm font-medium text-ink-800">{{ __('builder.company') }}</span>
                            <input
                                type="text"
                                x-model="settings.company"
                                placeholder="{{ __('builder.company_placeholder') }}"
                                class="block min-h-10 w-full rounded-lg border border-ink-300 bg-paper px-3.5 py-2.5 text-sm transition-colors placeholder:text-ink-500 focus:outline-2 focus:outline-offset-2 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60"
                            >
                        </label>

                        <label class="block">
                            <span class="mb-1.5 block text-sm font-medium text-ink-800">{{ __('builder.decimals') }}</span>
                            <input
                                type="number"
                                min="0"
                                max="4"
                                x-model.number="settings.decimals"
                                class="num block min-h-10 w-full rounded-lg border border-ink-300 bg-paper px-3.5 py-2.5 text-sm transition-colors focus:outline-2 focus:outline-offset-2 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60"
                            >
                        </label>

                        <label class="flex items-end gap-2 pb-2.5 text-sm text-ink-700">
                            <input type="checkbox" x-model="settings.show_chart" class="h-4 w-4 rounded border-ink-300 text-accent-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">
                            {{ __('builder.show_chart') }}
                        </label>
                    </div>
                </x-ui.card>
            </div>
        </div>

        <div class="mt-4 overflow-hidden border border-rule bg-paper">
            <div class="flex flex-wrap items-center gap-2 border-b border-rule px-3 py-2">
                <button type="button" @click="addRow()" class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1.5 text-xs font-semibold text-ink-700 transition-colors hover:bg-paper-2 hover:text-ink-950">
                    <x-ui.icon name="plus" class="h-3.5 w-3.5" />
                    {{ __('builder.add_row') }}
                </button>
                <button type="button" @click="addColumn()" class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1.5 text-xs font-semibold text-ink-700 transition-colors hover:bg-paper-2 hover:text-ink-950">
                    <x-ui.icon name="plus" class="h-3.5 w-3.5" />
                    {{ __('builder.add_column') }}
                </button>
                <span class="ml-auto num text-xs text-ink-500">
                    <span x-text="columns.length"></span>&nbsp;×&nbsp;<span x-text="rows.length"></span>
                </span>
            </div>

            <div class="scrollbar-thin overflow-x-auto">
                <table class="min-w-full border-collapse text-sm">
                    <thead>
                        <tr class="bg-paper-2">
                            <th scope="col" class="sticky left-0 z-10 min-w-56 border-b border-rule bg-paper-2 px-3 py-2 text-left text-xs font-medium text-ink-500">
                                {{ __('builder.row_label') }}
                            </th>

                            <template x-for="(column, columnIndex) in columns" :key="'head-'+columnIndex">
                                <th scope="col" class="min-w-40 border-b border-l border-rule bg-paper-2 px-2 py-2">
                                    <div class="flex items-center gap-1">
                                        <input
                                            type="text"
                                            x-model="column.label"
                                            :placeholder="'{{ __('builder.column_default', ['n' => '__N__']) }}'.replace('__N__', columnIndex + 1)"
                                            class="w-full rounded-md border border-transparent bg-transparent px-1.5 py-1 text-center text-xs font-semibold text-ink-800 transition-colors placeholder:text-ink-500 focus:border-ink-300 focus:bg-paper focus:outline-2 focus:outline-offset-1 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60"
                                        >
                                        <button
                                            type="button"
                                            @click="removeColumn(columnIndex)"
                                            x-show="columns.length > 1"
                                            class="grid h-6 w-6 shrink-0 place-items-center rounded-md text-ink-400 transition-colors hover:bg-danger-50 hover:text-danger-600"
                                            :title="'{{ __('builder.delete_column') }}'"
                                        >
                                            <x-ui.icon name="x" class="h-3.5 w-3.5" />
                                        </button>
                                    </div>
                                </th>
                            </template>

                            <th scope="col" class="w-10 border-b border-l border-rule bg-paper-2"></th>
                        </tr>
                    </thead>

                    <tbody>
                        <template x-for="(row, rowIndex) in rows" :key="'row-'+rowIndex">
                            <tr :class="row.row_type === 'header' ? 'bg-paper-2/70' : (row.row_type === 'total' ? 'bg-accent-50/50' : '')">
                                <td
                                    class="sticky left-0 z-10 border-b border-rule px-2 py-1.5"
                                    :class="row.row_type === 'header' ? 'bg-paper-2' : (row.row_type === 'total' ? 'bg-accent-50' : 'bg-paper')"
                                >
                                    <div class="group flex items-center gap-1">
                                        <input
                                            type="text"
                                            x-model="row.label"
                                            :style="'padding-left: ' + (8 + Number(row.indent) * 14) + 'px'"
                                            class="w-full rounded-md border border-transparent bg-transparent px-2 py-1.5 text-sm transition-colors focus:border-ink-300 focus:bg-paper focus:outline-2 focus:outline-offset-1 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60"
                                            :class="row.row_type === 'header' || row.row_type === 'total' || row.is_bold ? 'font-semibold' : ''"
                                        >

                                        <div x-data="{ menu: false, top: 0, left: 0 }" class="relative shrink-0">
                                            <button
                                                type="button"
                                                @click.stop="
                                                    menu = !menu;
                                                    if (menu) {
                                                        const rect = $el.getBoundingClientRect();
                                                        top = rect.bottom + 6;
                                                        left = Math.max(8, rect.left - 230);
                                                    }
                                                "
                                                class="grid h-7 w-7 place-items-center rounded-md text-ink-400 transition-colors hover:bg-paper-2 hover:text-ink-800"
                                                :title="'{{ __('builder.row_actions') }}'"
                                                :aria-expanded="menu"
                                            >
                                                <x-ui.icon name="settings" class="h-3.5 w-3.5" />
                                            </button>

                                            <template x-teleport="body">
                                                <div
                                                    x-show="menu"
                                                    x-cloak
                                                    @click.outside="menu = false"
                                                    :style="'position: fixed; top: ' + top + 'px; left: ' + left + 'px;'"
                                                    class="z-50 w-64 space-y-2.5 rounded-lg border border-rule bg-paper p-3"
                                                >
                                                    <label class="block text-xs font-medium text-ink-600">
                                                        {{ __('builder.row_label') }}
                                                        <select x-model="row.row_type" class="mt-1 block w-full rounded-md border border-ink-300 bg-paper px-2 py-1.5 text-xs focus:outline-2 focus:outline-offset-2 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60">
                                                            <option value="header">{{ __('builder.type_header') }}</option>
                                                            <option value="data">{{ __('builder.type_data') }}</option>
                                                            <option value="total">{{ __('builder.type_total') }}</option>
                                                            <option value="spacer">{{ __('builder.type_spacer') }}</option>
                                                        </select>
                                                    </label>

                                                    <label class="block text-xs font-medium text-ink-600">
                                                        {{ __('builder.format_number') }}
                                                        <select x-model="row.value_format" class="mt-1 block w-full rounded-md border border-ink-300 bg-paper px-2 py-1.5 text-xs focus:outline-2 focus:outline-offset-2 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60">
                                                            <option value="number">{{ __('builder.format_number') }}</option>
                                                            <option value="currency">{{ __('builder.format_currency') }}</option>
                                                            <option value="percent">{{ __('builder.format_percent') }}</option>
                                                        </select>
                                                    </label>

                                                    <div class="grid grid-cols-2 gap-2">
                                                        <label class="block text-xs font-medium text-ink-600">
                                                            {{ __('builder.row_label') }}
                                                            <select x-model.number="row.indent" class="mt-1 block w-full rounded-md border border-ink-300 bg-paper px-2 py-1.5 text-xs focus:outline-2 focus:outline-offset-2 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60">
                                                                <option value="0">0</option>
                                                                <option value="1">1</option>
                                                                <option value="2">2</option>
                                                                <option value="3">3</option>
                                                            </select>
                                                        </label>

                                                        <label class="flex items-end gap-1.5 pb-1.5 text-xs text-ink-600">
                                                            <input type="checkbox" x-model="row.is_bold" class="h-3.5 w-3.5 rounded border-ink-300 text-accent-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-focus">
                                                            Bold
                                                        </label>
                                                    </div>

                                                    <div class="flex items-center gap-1 border-t border-rule pt-2">
                                                        <button type="button" @click="moveRow(rowIndex, -1)" class="grid h-7 w-7 place-items-center rounded-md text-ink-500 transition-colors hover:bg-paper-2 hover:text-ink-900" :title="'{{ __('builder.move_up') }}'">
                                                            <x-ui.icon name="arrow-up" class="h-3.5 w-3.5" />
                                                        </button>
                                                        <button type="button" @click="moveRow(rowIndex, 1)" class="grid h-7 w-7 place-items-center rounded-md text-ink-500 transition-colors hover:bg-paper-2 hover:text-ink-900" :title="'{{ __('builder.move_down') }}'">
                                                            <x-ui.icon name="arrow-down" class="h-3.5 w-3.5" />
                                                        </button>
                                                        <button
                                                            type="button"
                                                            @click="if (confirm('{{ __('builder.confirm_delete_row') }}')) { removeRow(rowIndex); menu = false; }"
                                                            class="ml-auto grid h-7 w-7 place-items-center rounded-md text-danger-600 transition-colors hover:bg-danger-50 hover:text-danger-700"
                                                            :title="'{{ __('builder.delete_row') }}'"
                                                        >
                                                            <x-ui.icon name="trash" class="h-3.5 w-3.5" />
                                                        </button>
                                                    </div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </td>

                                <template x-for="(column, columnIndex) in columns" :key="'cell-'+rowIndex+'-'+columnIndex">
                                    <td class="border-b border-l border-rule p-1 align-top">
                                        <input
                                            type="text"
                                            x-model="row.cells[columnIndex]"
                                            class="num w-full rounded-md border border-transparent bg-transparent px-2 py-1.5 text-right text-sm transition-colors focus:border-ink-300 focus:bg-paper focus:outline-2 focus:outline-offset-1 focus:outline-focus disabled:cursor-not-allowed disabled:opacity-60"
                                            :class="row.row_type === 'total' || row.is_bold ? 'font-semibold' : ''"
                                            :placeholder="row.row_type === 'spacer' ? '' : '0'"
                                        >

                                        <template x-if="isFormula(rowIndex, columnIndex)">
                                            <div class="num px-2 pb-1 text-right text-xs text-ink-500" x-text="display(rowIndex, columnIndex)"></div>
                                        </template>

                                        <template x-if="cellErrorLabel(rowIndex, columnIndex)">
                                            <div class="px-2 pb-1 text-right text-xs font-medium text-danger-700" x-text="cellErrorLabel(rowIndex, columnIndex)"></div>
                                        </template>
                                    </td>
                                </template>

                                <td class="border-b border-l border-rule"></td>
                            </tr>
                        </template>
                    </tbody>
                </table>
            </div>

            <div class="flex items-center justify-between gap-2 border-t border-rule px-3 py-2">
                <button type="button" @click="addRow()" class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1.5 text-xs font-semibold text-ink-700 transition-colors hover:bg-paper-2 hover:text-ink-950">
                    <x-ui.icon name="plus" class="h-3.5 w-3.5" />
                    {{ __('builder.add_row') }}
                </button>
                <button type="button" @click="addColumn()" class="inline-flex items-center gap-1.5 rounded-md px-2.5 py-1.5 text-xs font-semibold text-ink-700 transition-colors hover:bg-paper-2 hover:text-ink-950">
                    <x-ui.icon name="plus" class="h-3.5 w-3.5" />
                    {{ __('builder.add_column') }}
                </button>
            </div>
        </div>

        @if ($balanceEnabled)
            @include('reports.partials.balance-inputs')
        @endif

        <div class="mt-8 grid gap-8 border-t border-rule pt-6 lg:grid-cols-3">
            <div class="lg:col-span-2">
                <h2 class="text-base font-semibold">{{ __('builder.chart_title') }}</h2>
                <p class="mt-1 text-xs text-ink-500">{{ __('builder.chart_hint') }}</p>

                <div class="mt-4 h-56">
                    <canvas x-ref="chart" aria-hidden="true"></canvas>
                </div>
            </div>

            <div>
                <h2 class="text-base font-semibold">{{ __('builder.help_title') }}</h2>
                <p class="mt-2 text-xs leading-relaxed text-ink-600">{{ __('builder.help_text') }}</p>

                <dl class="mt-4 divide-y divide-rule border-y border-rule text-xs">
                    @foreach (['circular', 'div0', 'syntax', 'ref', 'unknown_function'] as $error)
                        <div class="flex items-center gap-2 py-2 text-ink-600">
                            <span class="num text-danger-600" aria-hidden="true">#</span>
                            <dd>{{ __('builder.error_'.$error) }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </div>
    </div>
</x-layouts.app>
