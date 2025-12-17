<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class LecturerBatch extends Pivot
{
    protected $table = 'lecturer_batches';

    public $incrementing = true;

    protected $fillable = [
        'batch_id',
        'user_id',
    ];

    /**
     * Get the batch associated with this record.
     */
    public function batch()
    {
        return $this->belongsTo(Batch::class);
    }

    /**
     * Get the lecturer associated with this record.
     */
    public function lecturer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
