<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportCell extends Model
{
    protected $fillable = [
        'report_row_id',
        'report_column_id',
        'raw_value',
        'calculated_value',
        'error',
    ];

    protected function casts(): array
    {
        return [
            'calculated_value' => 'float',
        ];
    }

    public function row(): BelongsTo
    {
        return $this->belongsTo(ReportRow::class, 'report_row_id');
    }

    public function column(): BelongsTo
    {
        return $this->belongsTo(ReportColumn::class, 'report_column_id');
    }
}
