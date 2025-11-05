<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Semester extends Model
{
    // TẮT TIMESTAMPS TỰ ĐỘNG - CHỈ CÓ created_at
    public $timestamps = false;
    
    protected $fillable = [
        'code',
        'name', 
        'semester',
        'academic_year',
        'start_date',
        'end_date'
    ];

    protected $casts = [
        'start_date' => 'date:Y-m-d', // CHỈ DATE, KHÔNG TIME
        'end_date' => 'date:Y-m-d',   // CHỈ DATE, KHÔNG TIME
        'created_at' => 'datetime'
    ];

    /**
     * Quan hệ 1-n với batches
     */
    public function batches()
    {
        return $this->hasMany(Batch::class, 'semester_id');
    }

    /**
     * Check if semester is current (đang diễn ra)
     */
    public function isCurrent(): bool
    {
        $today = Carbon::today();
        return $today->between(
            Carbon::parse($this->start_date)->startOfDay(),
            Carbon::parse($this->end_date)->endOfDay()
        );
    }

    /**
     * Check if semester is upcoming (sắp tới)
     */
    public function isUpcoming(): bool
    {
        return Carbon::today()->lt(Carbon::parse($this->start_date)->startOfDay());
    }

    /**
     * Check if semester is past (đã qua)
     */
    public function isPast(): bool
    {
        return Carbon::today()->gt(Carbon::parse($this->end_date)->endOfDay());
    }

    /**
     * Accessor for semester code generation - DEBUG
     */
    public function getCodeAttribute($value)
    {
        // If code already exists in DB, return it
        if ($value) {
            return $value;
        }
        
        // Generate code if not exists (fallback)
        $generated = $this->semester . '_' . str_replace('-', '_', $this->academic_year);
        
        return $generated;
    }
}

