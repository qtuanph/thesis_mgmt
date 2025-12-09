<?php

declare(strict_types=1);

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\{BelongsTo, HasMany};

class Milestone extends Model
{
    public $timestamps = false;
    
    protected $fillable = [
        'batch_id',
        'name',
        'description',
        'start_date',
        'end_date'
    ];

    protected $casts = [
        'start_date' => 'date:Y-m-d',
        'end_date' => 'date:Y-m-d',
        'created_at' => 'datetime'
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    /**
     * Kiểm tra milestone có đang active không (trong khoảng thời gian)
     */
    public function isActive(): bool
    {
        return Carbon::today()->between(
            Carbon::parse($this->start_date),
            Carbon::parse($this->end_date)
        );
    }

    /**
     * Kiểm tra milestone đã kết thúc chưa
     */
    public function hasEnded(): bool
    {
        return Carbon::today()->gt(Carbon::parse($this->end_date));
    }

    /**
     * Kiểm tra milestone chưa bắt đầu
     */
    public function notStarted(): bool
    {
        return Carbon::today()->lt(Carbon::parse($this->start_date));
    }

    /**
     * Lấy số ngày còn lại (âm nếu quá hạn)
     */
    public function daysRemaining(): int
    {
        return (int) Carbon::today()->diffInDays(
            Carbon::parse($this->end_date),
            absolute: false
        );
    }

    /**
     * Lấy số ngày đến khi bắt đầu
     */
    public function daysUntilStart(): int
    {
        return (int) Carbon::today()->diffInDays(
            Carbon::parse($this->start_date),
            absolute: false
        );
    }
}