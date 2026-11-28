import { columnLetter, evaluateGrid } from './formula';

const CURRENCY_SYMBOLS = {
    KZT: '₸',
    RUB: '₽',
    USD: '$',
    EUR: '€',
};

function separators(locale) {
    return locale === 'en' ? [',', '.'] : [' ', ','];
}

export function formatNumber(value, locale, decimals = 2, trim = true) {
    if (value === null || value === undefined || Number.isNaN(Number(value))) {
        return '—';
    }

    const [thousands, decimal] = separators(locale);
    const fixed = Number(value).toFixed(decimals);
    let [integer, fraction = ''] = fixed.split('.');

    integer = integer.replace(/\B(?=(\d{3})+(?!\d))/g, thousands);

    if (trim) {
        fraction = fraction.replace(/0+$/, '');
    }

    return fraction ? `${integer}${decimal}${fraction}` : integer;
}

export function formatValue(value, format, currency, locale, decimals = 2) {
    if (value === null || value === undefined || Number.isNaN(Number(value))) {
        return '—';
    }

    if (format === 'percent') {
        return `${formatNumber(value, locale, 1)}%`;
    }

    if (format === 'currency') {
        const symbol = CURRENCY_SYMBOLS[currency] ?? currency;

        return locale === 'en'
            ? `${symbol}${formatNumber(value, locale, decimals)}`
            : `${formatNumber(value, locale, decimals)} ${symbol}`;
    }

    return formatNumber(value, locale, decimals);
}

export function builderApp(config) {
    return {
        columns: [],
        rows: [],
        computed: {},
        settings: {},
        currency: config.currency,
        locale: config.locale,
        decimals: 2,
        saving: false,
        dirty: false,
        savedAt: config.savedAt,
        error: '',
        saveTimer: null,
        chart: null,
        errorLabels: config.errorLabels ?? {},

        init() {
            this.columns = (config.columns ?? []).map((column) => ({ label: column.label ?? '' }));

            this.rows = (config.rows ?? []).map((row) => {
                const cells = {};

                for (let index = 0; index < this.columns.length; index += 1) {
                    const cell = row.cells?.[index];
                    cells[index] = cell && typeof cell === 'object' ? (cell.raw ?? '') : (cell ?? '');
                }

                return {
                    label: row.label ?? '',
                    row_type: row.row_type ?? 'data',
                    indent: Number(row.indent ?? 0),
                    is_bold: Boolean(row.is_bold),
                    value_format: row.value_format ?? 'number',
                    cells,
                };
            });

            this.settings = {
                company: config.settings?.company ?? '',
                show_chart: config.settings?.show_chart ?? true,
                decimals: Number(config.settings?.decimals ?? 2),
            };

            this.decimals = this.settings.decimals;

            this.recalculate();

            this.$nextTick(() => this.renderChart());

            this.$watch('rows', () => {
                this.recalculate();
                this.scheduleSave();
            }, { deep: true });

            this.$watch('columns', () => {
                this.recalculate();
                this.scheduleSave();
            }, { deep: true });

            this.$watch('settings', () => {
                this.decimals = Number(this.settings.decimals ?? 2);
                this.scheduleSave();
            }, { deep: true });

            window.addEventListener('beforeunload', (event) => {
                if (this.dirty) {
                    event.preventDefault();
                    event.returnValue = '';
                }
            });
        },

        recalculate() {
            const grid = this.rows.map((row) => {
                const line = [];

                for (let index = 0; index < this.columns.length; index += 1) {
                    line[index] = row.cells[index] ?? '';
                }

                return line;
            });

            const { values, errors } = evaluateGrid(grid);
            const computed = {};

            this.rows.forEach((row, rowIndex) => {
                for (let columnIndex = 0; columnIndex < this.columns.length; columnIndex += 1) {
                    const reference = columnLetter(columnIndex) + (rowIndex + 1);

                    computed[`${rowIndex}-${columnIndex}`] = {
                        value: values[reference] ?? null,
                        error: errors[reference] ?? null,
                    };
                }
            });

            this.computed = computed;

            this.$nextTick(() => this.updateChart());
        },

        cellComputed(rowIndex, columnIndex) {
            return this.computed[`${rowIndex}-${columnIndex}`] ?? { value: null, error: null };
        },

        cellErrorLabel(rowIndex, columnIndex) {
            const error = this.cellComputed(rowIndex, columnIndex).error;

            return error ? (this.errorLabels[error] ?? error) : '';
        },

        isFormula(rowIndex, columnIndex) {
            return String(this.rows[rowIndex]?.cells[columnIndex] ?? '').trim().startsWith('=');
        },

        display(rowIndex, columnIndex) {
            const row = this.rows[rowIndex];

            return formatValue(
                this.cellComputed(rowIndex, columnIndex).value,
                row?.value_format ?? 'number',
                this.currency,
                this.locale,
                this.decimals,
            );
        },

        addRow() {
            const cells = {};

            for (let index = 0; index < this.columns.length; index += 1) {
                cells[index] = '';
            }

            this.rows.push({
                label: '',
                row_type: 'data',
                indent: 0,
                is_bold: false,
                value_format: 'number',
                cells,
            });
        },

        removeRow(index) {
            if (this.rows.length <= 1) {
                return;
            }

            this.rows.splice(index, 1);
        },

        moveRow(index, direction) {
            const target = index + direction;

            if (target < 0 || target >= this.rows.length) {
                return;
            }

            const [row] = this.rows.splice(index, 1);
            this.rows.splice(target, 0, row);
        },

        addColumn() {
            this.columns.push({ label: '' });

            this.rows.forEach((row) => {
                row.cells[this.columns.length - 1] = '';
            });
        },

        removeColumn(index) {
            if (this.columns.length <= 1) {
                return;
            }

            this.columns.splice(index, 1);

            this.rows.forEach((row) => {
                const cells = {};

                Object.keys(row.cells).forEach((key) => {
                    const position = Number(key);

                    if (position < index) {
                        cells[position] = row.cells[key];
                    } else if (position > index) {
                        cells[position - 1] = row.cells[key];
                    }
                });

                row.cells = cells;
            });
        },

        payload() {
            return {
                columns: this.columns.map((column) => ({ label: column.label })),
                rows: this.rows.map((row) => ({
                    label: row.label,
                    row_type: row.row_type,
                    indent: Number(row.indent) || 0,
                    is_bold: Boolean(row.is_bold),
                    value_format: row.value_format,
                    cells: Object.fromEntries(
                        Object.entries(row.cells).filter(([, value]) => String(value ?? '').trim() !== ''),
                    ),
                })),
                settings: {
                    company: this.settings.company ?? '',
                    show_chart: Boolean(this.settings.show_chart),
                    decimals: Number(this.settings.decimals ?? 2),
                },
            };
        },

        scheduleSave() {
            this.dirty = true;
            this.error = '';

            clearTimeout(this.saveTimer);
            this.saveTimer = setTimeout(() => this.save(), 1500);
        },

        async save() {
            if (this.saving) {
                return;
            }

            clearTimeout(this.saveTimer);
            this.saving = true;
            this.error = '';

            try {
                const response = await fetch(config.saveUrl, {
                    method: 'PUT',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': config.csrf,
                    },
                    body: JSON.stringify(this.payload()),
                });

                if (!response.ok) {
                    throw new Error('save failed');
                }

                const data = await response.json();
                const computed = {};

                data.structure.rows.forEach((row, rowIndex) => {
                    Object.entries(row.cells).forEach(([columnIndex, cell]) => {
                        computed[`${rowIndex}-${columnIndex}`] = {
                            value: cell.value,
                            error: cell.error,
                        };
                    });
                });

                this.computed = computed;
                this.dirty = false;
                this.savedAt = data.saved_at;
                this.updateChart();
            } catch (exception) {
                this.error = config.messages?.saveError ?? 'Save failed';
            } finally {
                this.saving = false;
            }
        },

        chartRows() {
            const totals = this.rows
                .map((row, index) => ({ row, index }))
                .filter(({ row }) => row.row_type === 'total');

            if (totals.length > 0) {
                return totals;
            }

            return this.rows
                .map((row, index) => ({ row, index }))
                .filter(({ row }) => row.row_type === 'data');
        },

        chartSeries() {
            const rows = this.chartRows();

            return this.columns.map((column, columnIndex) => {
                return rows.reduce((sum, { index }) => {
                    const value = this.cellComputed(index, columnIndex).value;

                    return sum + (Number.isFinite(value) ? Number(value) : 0);
                }, 0);
            });
        },

        renderChart() {
            const canvas = this.$refs.chart;

            if (!canvas || !window.Chart) {
                return;
            }

            const theme = window.finChartTheme ? window.finChartTheme() : {};

            this.chart = new window.Chart(canvas, {
                type: 'bar',
                data: {
                    labels: this.columns.map((column) => column.label || '—'),
                    datasets: [{
                        data: this.chartSeries(),
                        backgroundColor: theme.accent,
                        hoverBackgroundColor: theme.accentHover,
                        borderRadius: 4,
                        maxBarThickness: 46,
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
                        y: {
                            beginAtZero: true,
                            grid: { color: theme.grid },
                            ticks: { color: theme.muted, font: { family: theme.font }, callback: (value) => theme.format(value) },
                        },
                        x: {
                            grid: { display: false },
                            ticks: { color: theme.muted, font: { family: theme.font } },
                        },
                    },
                },
            });
        },

        updateChart() {
            if (!this.chart) {
                this.renderChart();

                return;
            }

            this.chart.data.labels = this.columns.map((column) => column.label || '—');
            this.chart.data.datasets[0].data = this.chartSeries();
            this.chart.update('none');
        },
    };
}
