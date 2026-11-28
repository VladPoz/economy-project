<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportImport extends Model
{
    protected $fillable = ['user_id', 'source_report_id', 'imported_report_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'source_report_id');
    }

    public function imported(): BelongsTo
    {
        return $this->belongsTo(Report::class, 'imported_report_id');
    }
}
