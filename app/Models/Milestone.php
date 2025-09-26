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
}