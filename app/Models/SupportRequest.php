<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SupportRequest extends Model
{
    use HasFactory;

    // FIX: Bảng không có updated_at - CHỈ CÓ created_at
    public $timestamps = false;

    protected $fillable = [
        'student_id',
        'project_id',
        'title',
        'description',
        'priority',
        'category',
        'status',
        'assigned_to',
        'assigned_by',
        'target_type',
        'target_id',
        'resolved_at',
        'resolved_by',
        'resolution_summary',
        'is_urgent',
        'is_public',
        'last_activity_at',
        'created_at'
    ];

    protected $casts = [
        'is_urgent' => 'boolean',
        'is_public' => 'boolean',
        'resolved_at' => 'datetime',
        'last_activity_at' => 'datetime',
        'created_at' => 'datetime'
    ];

    /**
     * RELATIONSHIP: Support request thuộc về student
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * RELATIONSHIP: Support request liên quan đến project (optional)
     */
    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    /**
     * RELATIONSHIP: Support request được assign cho user
     */
    public function assignedTo()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * RELATIONSHIP: Support request được assign bởi user
     */
    public function assignedBy()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /**
     * Relationship với user đã resolve request - THÊM RELATIONSHIP
     */
    public function resolvedBy()
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    /**
     * RELATIONSHIP: Support request có target user cụ thể
     */
    public function targetUser()
    {
        return $this->belongsTo(User::class, 'target_id');
    }

    /**
     * RELATIONSHIP: Support request có nhiều messages
     */
    public function messages()
    {
        return $this->hasMany(SupportMessage::class, 'support_request_id')
                    ->orderBy('created_at', 'asc');
    }

    /**
     * HELPER: Add message to support request
     */
    public function addMessage($senderId, $senderType, $message, $isInternal = false, $isSolution = false)
    {
        $messageData = [
            'support_request_id' => $this->id,
            'sender_id' => $senderId,
            'sender_type' => $senderType,
            'message' => $message,
            'is_internal' => $isInternal,
            'is_solution' => $isSolution,
            'created_at' => now()
        ];

        $supportMessage = SupportMessage::create($messageData);

        // Update last activity
        $this->update(['last_activity_at' => now()]);

        return $supportMessage;
    }

    /**
     * ACCESSOR: Get status display
     */
    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            'pending' => 'Chờ xử lý',
            'assigned' => 'Đã phân công',
            'in_progress' => 'Đang xử lý',
            'resolved' => 'Đã giải quyết',
            'closed' => 'Đã đóng',
            default => ucfirst($this->status)
        };
    }

    /**
     * ACCESSOR: Get priority display
     */
    public function getPriorityDisplayAttribute()
    {
        return match($this->priority) {
            'low' => 'Thấp',
            'medium' => 'Trung bình',
            'high' => 'Cao',
            'urgent' => 'Khẩn cấp',
            default => ucfirst($this->priority)
        };
    }

    /**
     * ACCESSOR: Get category display
     */
    public function getCategoryDisplayAttribute()
    {
        return match($this->category) {
            'technical' => 'Kỹ thuật',
            'academic' => 'Học tập',
            'project' => 'Dự án',
            'administrative' => 'Hành chính',
            'other' => 'Khác',
            default => ucfirst($this->category)
        };
    }

    /**
     * ACCESSOR: Get priority color
     */
    public function getPriorityColorAttribute()
    {
        return match($this->priority) {
            'low' => 'secondary',
            'medium' => 'info',
            'high' => 'warning',
            'urgent' => 'danger',
            default => 'secondary'
        };
    }

    /**
     * ACCESSOR: Get status color
     */
    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'warning',
            'assigned' => 'info',
            'in_progress' => 'primary',
            'resolved' => 'success',
            'closed' => 'secondary',
            default => 'secondary'
        };
    }

    /**
     * FIX: ACCESSOR FOR UPDATED_AT - SỬ DỤNG last_activity_at THAY THẾ
     */
    public function getUpdatedAtAttribute()
    {
        return $this->last_activity_at ?? $this->created_at;
    }

    /**
     * SCOPE: Filter by status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * SCOPE: Filter by priority
     */
    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    /**
     * SCOPE: Filter by category
     */
    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    /**
     * SCOPE: Urgent requests
     */
    public function scopeUrgent($query)
    {
        return $query->where('is_urgent', true);
    }

    /**
     * SCOPE: Assigned to specific user
     */
    public function scopeAssignedTo($query, $userId)
    {
        return $query->where('assigned_to', $userId);
    }

    /**
     * SCOPE: For specific target type
     */
    public function scopeForTarget($query, $targetType)
    {
        return $query->where('target_type', $targetType);
    }

    /**
     * Check if support request can be closed
     */
    public function canBeClosed()
    {
        return in_array($this->status, ['resolved', 'in_progress']);
    }

    /**
     * Check if support request can be reopened
     */
    public function canBeReopened()
    {
        return $this->status === 'closed';
    }

    /**
     * Get response time in hours
     */
    public function getResponseTimeAttribute()
    {
        if (!$this->assigned_at) {
            return null;
        }
        
        return $this->created_at->diffInHours($this->assigned_at);
    }

    /**
     * Get resolution time in days
     */
    public function getResolutionTimeAttribute()
    {
        if (!$this->resolved_at) {
            return null;
        }
        
        return $this->created_at->diffInDays($this->resolved_at);
    }

    /**
     * BOOT EVENT
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($supportRequest) {
            if (!$supportRequest->created_at) {
                $supportRequest->created_at = now();
            }
            if (!$supportRequest->last_activity_at) {
                $supportRequest->last_activity_at = now();
            }
        });
    }
}