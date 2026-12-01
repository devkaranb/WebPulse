<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Scan extends Model
{
    protected $fillable = [
        'user_id',
        'website_id',
        'status',
        'progress',
        'current_step',
        'overall_score',
        'category_scores',
        'error',
        'ai_status',
        'ai_summary',
        'ai_recommendations',
        'ai_retry_count',
        'started_at',
        'finished_at',
    ];

    protected function casts(): array
    {
        return [
            'category_scores' => 'array',
            'ai_recommendations' => 'array',
            'started_at' => 'immutable_datetime',
            'finished_at' => 'immutable_datetime',
        ];
    }

    public function getOverallScoreAttribute(): ?int
    {
        return $this->attributes['overall_score'] ?? null;
    }

    public function getFinishedAtAttribute()
    {
        $finishedAt = $this->attributes['finished_at'] ?? null;

        return $finishedAt === null ? null : $this->asDateTime($finishedAt);
    }

    public function getScoreAttribute(): ?int
    {
        return $this->overall_score;
    }

    public function getCompletedAtAttribute()
    {
        return $this->finished_at;
    }

    public function getGradeAttribute(): ?string
    {
        $score = $this->overall_score;
        if ($score === null) {
            return null;
        }

        foreach ((array) config('webpulse.scan.grade_boundaries', []) as $grade => $threshold) {
            if ($score >= (int) $threshold) {
                return (string) $grade;
            }
        }

        return 'F';
    }

    public function getFailureReasonAttribute(): ?string
    {
        return $this->attributes['error'] ?? null;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function website(): BelongsTo
    {
        return $this->belongsTo(Website::class);
    }

    public function findings(): HasMany
    {
        return $this->hasMany(Finding::class);
    }
}
