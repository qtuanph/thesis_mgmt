<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SupportAssignment extends Model
{
    use HasFactory;

    public $timestamps = false;
    
    protected $fillable = [
        'support_request_id',
        'assigned_from',
        'assigned_to',
        'assignment_reason'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // Relationships
    public function supportRequest()
    {
        return $this->belongsTo(SupportRequest::class);
    }

    public function assignedFrom()
    {
        return $this->belongsTo(User::class, 'assigned_from');
    }

    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
