<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportRow extends Model
{
    protected $fillable = [
        'report_id',
        'label',
        'row_type',
        'indent',
        'is_bold',
        'value_format',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'indent' => 'integer',
            'is_bold' => 'boolean',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function cells(): HasMany
    {
        return $this->hasMany(ReportCell::class);
    }
}
