<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Report extends Model
{
    use HasFactory, SoftDeletes;

    public const CATEGORIES = ['pnl', 'balance', 'cashflow', 'budget', 'forecast', 'other'];

    public const CURRENCIES = ['KZT', 'RUB', 'USD', 'EUR'];

    public const STATUSES = ['draft', 'published', 'hidden'];

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'currency',
        'period_start',
        'period_end',
        'status',
        'is_public',
        'share_token',
        'source_report_id',
        'settings',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'is_public' => 'boolean',
            'settings' => 'array',
            'published_at' => 'datetime',
            'likes_count' => 'integer',
            'views_count' => 'integer',
            'imports_count' => 'integer',
            'popularity_score' => 'float',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Report $report) {
            $report->share_token ??= (string) Str::uuid();
        });
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function source(): BelongsTo
    {
        return $this->belongsTo(self::class, 'source_report_id');
    }

    public function columns(): HasMany
    {
        return $this->hasMany(ReportColumn::class)->orderBy('sort_order')->orderBy('id');
    }

    public function rows(): HasMany
    {
        return $this->hasMany(ReportRow::class)->orderBy('sort_order')->orderBy('id');
    }

    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    public function complaints(): HasMany
    {
        return $this->hasMany(Complaint::class);
    }

    public function imports(): HasMany
    {
        return $this->hasMany(ReportImport::class, 'source_report_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_public', true)
            ->where('status', 'published')
            ->whereNotNull('published_at');
    }

    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $query) use ($term) {
            $query->where('title', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%");
        });
    }

    public function isPublished(): bool
    {
        return $this->is_public && $this->status === 'published';
    }

    public function isOwnedBy(?User $user): bool
    {
        return $user !== null && $this->user_id === $user->id;
    }

    public function canBeViewedBy(?User $user): bool
    {
        if ($this->isOwnedBy($user) || $user?->isAdmin()) {
            return true;
        }

        return $this->isPublished();
    }

    public function statusLabel(): string
    {
        return __('reports.status_'.$this->status);
    }

    public function categoryLabel(): string
    {
        return __('categories.'.$this->category);
    }

    public function currencySymbol(): string
    {
        return \App\Support\NumberFormat::CURRENCIES[$this->currency] ?? $this->currency;
    }

    public function periodLabel(): ?string
    {
        if (! $this->period_start && ! $this->period_end) {
            return null;
        }

        $start = $this->period_start?->format('d.m.Y');
        $end = $this->period_end?->format('d.m.Y');

        if ($start && $end) {
            return $start.' / '.$end;
        }

        return $start ?? $end;
    }

    public function settingsValue(string $key, mixed $default = null): mixed
    {
        return data_get($this->settings ?? [], $key, $default);
    }

    public function publicUrl(): ?string
    {
        return $this->isPublished() ? route('workshop.show', $this) : null;
    }

    public function shareUrl(): string
    {
        return route('reports.shared', $this->share_token);
    }

    public function recalculatePopularity(): void
    {
        $ageInDays = $this->published_at?->diffInDays(now()) ?? 365;
        $freshness = max(0, 1 - ($ageInDays / 180));

        $this->popularity_score = round(
            ($this->likes_count * 3) + ($this->imports_count * 2) + log($this->views_count + 1) + $freshness,
            4
        );
    }
}
