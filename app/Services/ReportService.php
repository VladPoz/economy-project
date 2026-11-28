<?php

namespace App\Services;

use App\Models\Report;
use App\Models\ReportCell;
use App\Models\ReportImport;
use App\Models\User;
use App\Services\Formula\FormulaEngine;
use App\Support\CellReference;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function __construct(private readonly FormulaEngine $engine) {}

    public function create(User $user, array $data): Report
    {
        $report = $user->reports()->create([
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'category' => $data['category'] ?? 'other',
            'currency' => $data['currency'] ?? 'KZT',
            'period_start' => $data['period_start'] ?? null,
            'period_end' => $data['period_end'] ?? null,
            'status' => 'draft',
            'is_public' => false,
            'settings' => ['show_chart' => true, 'decimals' => 2],
        ]);

        $columns = [['label' => 'Q1'], ['label' => 'Q2'], ['label' => 'Q3']];
        $rows = [];

        for ($index = 1; $index <= 4; $index++) {
            $rows[] = [
                'label' => __('builder.row_default', ['n' => $index]),
                'row_type' => 'data',
                'value_format' => 'number',
            ];
        }

        return $this->saveStructure($report, $columns, $rows);
    }

    public function createFromTemplate(User $user, string $key): ?Report
    {
        $template = config("templates.{$key}");

        if (! is_array($template)) {
            return null;
        }

        $report = $user->reports()->create([
            'title' => __('templates.items.'.$key.'.name'),
            'description' => __('templates.items.'.$key.'.description'),
            'category' => $template['category'],
            'currency' => $template['currency'],
            'status' => 'draft',
            'is_public' => false,
            'settings' => array_merge(
                ['show_chart' => true, 'decimals' => 2],
                is_array($template['settings'] ?? null) ? $template['settings'] : []
            ),
        ]);

        $columns = array_map(function (string $label) {
            return ['label' => str_starts_with($label, 'templates.') ? __($label) : $label];
        }, $template['columns']);

        $rowNumbers = [];

        foreach ($template['rows'] as $index => $row) {
            $rowNumbers[$row['key']] = $index + 1;
        }

        $rows = [];

        foreach ($template['rows'] as $row) {
            $cells = [];

            foreach (array_keys($template['columns']) as $columnIndex) {
                $formula = $columnIndex === 0 && ! empty($row['formula_first'])
                    ? $row['formula_first']
                    : ($row['formula'] ?? null);

                if ($formula) {
                    $formula = str_replace(
                        ['{col}', '{prevcol}'],
                        [CellReference::letter($columnIndex), CellReference::letter(max(0, $columnIndex - 1))],
                        $formula
                    );

                    $formula = preg_replace_callback(
                        '/\{row:([a-z0-9_]+)\}/i',
                        fn (array $matches) => (string) ($rowNumbers[$matches[1]] ?? 0),
                        $formula
                    );

                    $cells[$columnIndex] = $formula;
                } elseif (isset($row['seed'][$columnIndex])) {
                    $cells[$columnIndex] = (string) $row['seed'][$columnIndex];
                }
            }

            $rows[] = [
                'label' => $row['label'] === '' ? '' : __($row['label']),
                'row_type' => $row['type'] ?? 'data',
                'indent' => $row['indent'] ?? 0,
                'value_format' => $row['format'] ?? 'number',
                'cells' => $cells,
            ];
        }

        return $this->saveStructure($report, $columns, $rows);
    }

    public function saveStructure(Report $report, array $columns, array $rows, ?array $settings = null): Report
    {
        return DB::transaction(function () use ($report, $columns, $rows, $settings) {
            $report->rows()->delete();
            $report->columns()->delete();

            $columnModels = collect();

            foreach (array_values($columns) as $index => $column) {
                $label = trim((string) ($column['label'] ?? ''));

                $columnModels->push($report->columns()->create([
                    'label' => mb_substr($label !== '' ? $label : __('builder.column_default', ['n' => $index + 1]), 0, 120),
                    'sort_order' => $index,
                ]));
            }

            foreach (array_values($rows) as $index => $rowData) {
                $rowType = in_array($rowData['row_type'] ?? 'data', ['header', 'data', 'total', 'spacer'], true)
                    ? $rowData['row_type']
                    : 'data';

                $label = trim((string) ($rowData['label'] ?? ''));

                if ($label === '' && $rowType !== 'spacer') {
                    $label = __('builder.row_default', ['n' => $index + 1]);
                }

                $row = $report->rows()->create([
                    'label' => mb_substr($label, 0, 120),
                    'row_type' => $rowType,
                    'indent' => max(0, min(3, (int) ($rowData['indent'] ?? 0))),
                    'is_bold' => (bool) ($rowData['is_bold'] ?? false),
                    'value_format' => in_array($rowData['value_format'] ?? 'number', ['number', 'currency', 'percent'], true)
                        ? $rowData['value_format']
                        : 'number',
                    'sort_order' => $index,
                ]);

                $cells = $rowData['cells'] ?? [];

                foreach ($columnModels as $columnIndex => $columnModel) {
                    $raw = $cells[$columnIndex] ?? $cells[(string) $columnIndex] ?? null;

                    if ($raw === null || trim((string) $raw) === '') {
                        continue;
                    }

                    $row->cells()->create([
                        'report_column_id' => $columnModel->id,
                        'raw_value' => mb_substr(trim((string) $raw), 0, 1000),
                    ]);
                }
            }

            if ($settings !== null) {
                $report->update(['settings' => $settings]);
            }

            $this->recalculate($report);

            return $report->fresh(['columns', 'rows.cells']);
        });
    }

    public function recalculate(Report $report): void
    {
        $report->load(['columns', 'rows.cells']);

        $columns = $report->columns->values();
        $grid = [];

        foreach ($report->rows->values() as $rowIndex => $row) {
            foreach ($row->cells as $cell) {
                $columnIndex = $columns->search(fn ($column) => $column->id === $cell->report_column_id);

                if ($columnIndex !== false) {
                    $grid[$rowIndex][$columnIndex] = $cell->raw_value;
                }
            }
        }

        $result = $this->engine->evaluate($grid);

        foreach ($report->rows->values() as $rowIndex => $row) {
            foreach ($row->cells as $cell) {
                $columnIndex = $columns->search(fn ($column) => $column->id === $cell->report_column_id);

                if ($columnIndex === false) {
                    continue;
                }

                $reference = CellReference::letter($columnIndex).($rowIndex + 1);

                $cell->calculated_value = $result['values'][$reference] ?? null;
                $cell->error = $result['errors'][$reference] ?? null;
                $cell->saveQuietly();
            }
        }
    }

    public function duplicate(Report $source, User $user, bool $asImport = false): Report
    {
        $source->load(['columns', 'rows.cells']);

        $copy = $source->replicate([
            'share_token',
            'published_at',
            'views_count',
            'likes_count',
            'imports_count',
            'popularity_score',
        ]);

        $copy->user_id = $user->id;
        $copy->status = 'draft';
        $copy->is_public = false;
        $copy->published_at = null;
        $copy->source_report_id = $source->id;
        $copy->views_count = 0;
        $copy->likes_count = 0;
        $copy->imports_count = 0;
        $copy->popularity_score = 0;
        $copy->save();

        $columnMap = [];

        foreach ($source->columns as $column) {
            $newColumn = $copy->columns()->create([
                'label' => $column->label,
                'sort_order' => $column->sort_order,
            ]);

            $columnMap[$column->id] = $newColumn->id;
        }

        foreach ($source->rows as $row) {
            $newRow = $copy->rows()->create([
                'label' => $row->label,
                'row_type' => $row->row_type,
                'indent' => $row->indent,
                'is_bold' => $row->is_bold,
                'value_format' => $row->value_format,
                'sort_order' => $row->sort_order,
            ]);

            foreach ($row->cells as $cell) {
                if (! isset($columnMap[$cell->report_column_id])) {
                    continue;
                }

                ReportCell::create([
                    'report_row_id' => $newRow->id,
                    'report_column_id' => $columnMap[$cell->report_column_id],
                    'raw_value' => $cell->raw_value,
                ]);
            }
        }

        $this->recalculate($copy);

        if ($asImport) {
            ReportImport::create([
                'user_id' => $user->id,
                'source_report_id' => $source->id,
                'imported_report_id' => $copy->id,
            ]);

            $source->increment('imports_count');
            $source->refresh();
            $source->recalculatePopularity();
            $source->saveQuietly();
        }

        return $copy->fresh(['columns', 'rows.cells']);
    }

    /**
     * @return array{columns: array<int, array{id:int,label:string}>, rows: array<int, array<string, mixed>>}
     */
    public function structurePayload(Report $report): array
    {
        $report->load(['columns', 'rows.cells']);

        $columns = $report->columns->values();

        return [
            'columns' => $columns->map(fn ($column) => [
                'id' => $column->id,
                'label' => $column->label,
            ])->all(),
            'rows' => $report->rows->values()->map(function ($row) use ($columns) {
                $cells = [];

                foreach ($row->cells as $cell) {
                    $index = $columns->search(fn ($column) => $column->id === $cell->report_column_id);

                    if ($index !== false) {
                        $cells[$index] = [
                            'raw' => $cell->raw_value,
                            'value' => $cell->calculated_value,
                            'error' => $cell->error,
                        ];
                    }
                }

                return [
                    'id' => $row->id,
                    'label' => $row->label,
                    'row_type' => $row->row_type,
                    'indent' => $row->indent,
                    'is_bold' => $row->is_bold,
                    'value_format' => $row->value_format,
                    'cells' => $cells,
                ];
            })->all(),
        ];
    }

    public function publish(Report $report): void
    {
        $report->update([
            'status' => 'published',
            'is_public' => true,
            'published_at' => $report->published_at ?? now(),
        ]);

        $report->refresh();
        $report->recalculatePopularity();
        $report->saveQuietly();
    }

    public function unpublish(Report $report): void
    {
        $report->update([
            'status' => 'draft',
            'is_public' => false,
            'published_at' => null,
        ]);
    }

    public function delete(Report $report): void
    {
        $report->delete();
    }
}
