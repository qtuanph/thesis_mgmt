<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Milestone extends Model
{
    // TẮT TIMESTAMPS TỰ ĐỘNG
    public $timestamps = false;
    
    protected $fillable = [
        'batch_id',
        'name',
        'description',
        'start_date',
        'end_date'
    ];

    protected $casts = [
        'start_date' => 'date:Y-m-d', // CHỈ DATE, KHÔNG TIME
        'end_date' => 'date:Y-m-d',   // CHỈ DATE, KHÔNG TIME
        'created_at' => 'datetime'
    ];

    /**
     * Quan hệ n-1 với batch
     */
    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    /**
     * Quan hệ 1-n với submissions
     */
    public function submissions()
    {
        return $this->hasMany(Submission::class, 'milestone_id');
    }

    /**
     * Kiểm tra xem milestone có đang active không (trong khoảng thời gian)
     */
    public function isActive(): bool
    {
        $today = \Carbon\Carbon::today();
        $start = \Carbon\Carbon::parse($this->start_date)->startOfDay();
        $end = \Carbon\Carbon::parse($this->end_date)->endOfDay();
        
        return $today->between($start, $end);
    }

    /**
     * Kiểm tra xem milestone đã kết thúc chưa
     */
    public function hasEnded(): bool
    {
        $today = \Carbon\Carbon::today();
        $end = \Carbon\Carbon::parse($this->end_date)->endOfDay();
        
        return $today->gt($end);
    }

    /**
     * Kiểm tra xem milestone chưa bắt đầu
     */
    public function notStarted(): bool
    {
        $today = \Carbon\Carbon::today();
        $start = \Carbon\Carbon::parse($this->start_date)->startOfDay();
        
        return $today->lt($start);
    }

    /**
     * Lấy số ngày còn lại (hoặc âm nếu đã quá hạn)
     */
    public function daysRemaining(): int
    {
        $today = \Carbon\Carbon::today();
        $end = \Carbon\Carbon::parse($this->end_date)->endOfDay();
        
        return (int) $today->diffInDays($end, false);
    }

    /**
     * Lấy số ngày đến khi bắt đầu
     */
    public function daysUntilStart(): int
    {
        $today = \Carbon\Carbon::today();
        $start = \Carbon\Carbon::parse($this->start_date)->startOfDay();
        
        return (int) $today->diffInDays($start, false);
    }
}