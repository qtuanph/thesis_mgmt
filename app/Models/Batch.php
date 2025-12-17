<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Batch extends Model
{
    public $timestamps = false;
    
    protected $fillable = [
        'semester_id',
        'code', 
        'name',
        'start_date',
        'end_date'
    ];

    protected $casts = [
        'start_date' => 'date:Y-m-d',
        'end_date' => 'date:Y-m-d',
        'created_at' => 'datetime'
    ];

    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(Milestone::class);
    }

    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    public function studentBatches(): HasMany
    {
        return $this->hasMany(StudentBatch::class);
    }

    public function lecturers(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(User::class, 'lecturer_batches', 'batch_id', 'user_id')
            ->withTimestamps();
    }

    /**
     * Kiểm tra batch đã hoàn thành
     */
    public function isCompleted(): bool
    {
        return Carbon::today()->gt(Carbon::parse($this->end_date));
    }

    /**
     * Kiểm tra batch đang diễn ra
     */
    public function isCurrent(): bool
    {
        return Carbon::today()->between(
            Carbon::parse($this->start_date),
            Carbon::parse($this->end_date)
        );
    }

    /**
     * Kiểm tra batch sắp tới
     */
    public function isUpcoming(): bool
    {
        return Carbon::today()->lt(Carbon::parse($this->start_date));
    }

    /**
     * Lấy trạng thái batch
     */
    public function getStatusAttribute(): string
    {
        return match (true) {
            $this->isCurrent() => 'current',
            $this->isUpcoming() => 'upcoming',
            default => 'completed',
        };
    }

    /**
     * Lấy số đợt từ code (VD: HK1_2025_2026_DOT1 -> 1)
     */
    public function getBatchNumberAttribute(): int
    {
        return preg_match('/_DOT(\d+)$/', $this->code, $matches) 
            ? (int) $matches[1] 
            : 1;
    }
}
