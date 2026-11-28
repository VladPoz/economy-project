<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReportColumn extends Model
{
    protected $fillable = ['report_id', 'label', 'sort_order'];

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function cells(): HasMany
    {
        return $this->hasMany(ReportCell::class);
    }
}
