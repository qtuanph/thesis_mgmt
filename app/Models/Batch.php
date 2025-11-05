<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Batch extends Model
{
    // TẮT TIMESTAMPS TỰ ĐỘNG VÌ DATABASE KHÔNG CÓ updated_at
    public $timestamps = false;
    
    protected $fillable = [
        'semester_id',
        'code', 
        'name',
        'start_date',
        'end_date'
    ];

    protected $casts = [
        'start_date' => 'date:Y-m-d', // CHỈ DATE, KHÔNG TIME
        'end_date' => 'date:Y-m-d',   // CHỈ DATE, KHÔNG TIME
        'created_at' => 'datetime'
    ];

    /**
     * Quan hệ n-1 với semester
     */
    public function semester(): BelongsTo
    {
        return $this->belongsTo(Semester::class);
    }

    /**
     * Quan hệ 1-n với milestones
     */
    public function milestones(): HasMany
    {
        return $this->hasMany(Milestone::class);
    }

    /**
     * Quan hệ 1-n với projects
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }

    /**
     * Quan hệ 1-n với student_batches - THÊM MỚI
     */
    public function studentBatches(): HasMany
    {
        return $this->hasMany(StudentBatch::class);
    }

    /**
     * THÊM METHOD KIỂM TRA BATCH ĐÃ HOÀN THÀNH
     */
    public function isCompleted()
    {
        $today = \Carbon\Carbon::today();
        return $today->gt(\Carbon\Carbon::parse($this->end_date)->endOfDay());
    }

    /**
     * Check if batch is currently active
     */
    public function isCurrent()
    {
        $today = \Carbon\Carbon::today();
        return $today->between(
            \Carbon\Carbon::parse($this->start_date)->startOfDay(),
            \Carbon\Carbon::parse($this->end_date)->endOfDay()
        );
    }

    /**
     * Check if batch is upcoming
     */
    public function isUpcoming()
    {
        $today = \Carbon\Carbon::today();
        return $today->lt(\Carbon\Carbon::parse($this->start_date)->startOfDay());
    }

    /**
     * Get batch status (trạng thái)
     */
    public function getStatusAttribute(): string
    {
        if ($this->isCurrent()) {
            return 'current';
        } elseif ($this->isUpcoming()) {
            return 'upcoming';
        } else {
            return 'completed';
        }
    }

    /**
     * Get batch number from code (for compatibility)
     */
    public function getBatchNumberAttribute()
    {
        // Extract number from code like "HK1_2025_2026_DOT1" -> 1
        if (preg_match('/_DOT(\d+)$/', $this->code, $matches)) {
            return (int) $matches[1];
        }
        return 1; // fallback
    }
}
