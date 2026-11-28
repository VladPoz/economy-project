<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Complaint extends Model
{
    public const REASONS = ['spam', 'offensive', 'inaccurate', 'copyright', 'other'];

    public const STATUSES = ['pending', 'resolved', 'dismissed'];

    protected $fillable = [
        'report_id',
        'user_id',
        'reason',
        'comment',
        'status',
        'resolved_by',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
        ];
    }

    public function report(): BelongsTo
    {
        return $this->belongsTo(Report::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    public function reasonLabel(): string
    {
        return __('complaints.'.$this->reason);
    }

    public function statusLabel(): string
    {
        return __('admin.status_'.$this->status);
    }
}
