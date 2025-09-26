<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentBatch extends Model
{
    // TẮT TIMESTAMPS TỰ ĐỘNG  
    public $timestamps = false;
    
    protected $fillable = [
        'student_id',
        'batch_id',
        'registered_at'
    ];

    protected $casts = [
        'registered_at' => 'datetime',
        'created_at' => 'datetime'
    ];

    /**
     * Quan hệ n-1 với student
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Quan hệ n-1 với batch
     */
    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }
}

