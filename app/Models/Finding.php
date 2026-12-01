<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Finding extends Model
{
    protected $fillable = [
        'category',
        'check_key',
        'severity',
        'status',
        'title',
        'detail',
        'evidence',
        'weight',
    ];

    protected function casts(): array
    {
        return [
            'evidence' => 'array',
        ];
    }

    public function getSeverityAttribute(): string
    {
        return match ((int) ($this->attributes['weight'] ?? 1)) {
            3 => 'high',
            2 => 'medium',
            0 => 'info',
            default => 'low',
        };
    }

    public function setSeverityAttribute(string $severity): void
    {
        $this->attributes['weight'] = match ($severity) {
            'critical', 'high' => 3,
            'medium' => 2,
            'info' => 0,
            default => 1,
        };
    }

    public function scan(): BelongsTo
    {
        return $this->belongsTo(Scan::class);
    }
}
