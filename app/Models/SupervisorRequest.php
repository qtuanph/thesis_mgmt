<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SupervisorRequest extends Model
{
    protected $fillable = [
        'student_id',
        'project_id', 
        'supervisor_id',
        'supervisor_type',
        'message',
        'status',
        'lecturer_response',
        'responded_at'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'responded_at' => 'datetime'
    ];

    // Relationships
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function supervisor()
    {
        return $this->belongsTo(User::class, 'supervisor_id');
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    // Accessors
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'pending' => '<span class="badge bg-warning">Chờ phản hồi</span>',
            'approved' => '<span class="badge bg-success">Đã chấp nhận</span>',
            'rejected' => '<span class="badge bg-danger">Từ chối</span>',
            default => '<span class="badge bg-secondary">Không xác định</span>'
        };
    }

    public function getSupervisorTypeDisplayAttribute()
    {
        return $this->supervisor_type === 'supervisor1' ? 'GVHD chính' : 'GVHD phụ';
    }

    // Methods
    public function approve($lecturerResponse = null)
    {
        $this->update([
            'status' => 'approved',
            'lecturer_response' => $lecturerResponse,
            'responded_at' => now()
        ]);

        // Update project với supervisor được approve
        $field = $this->supervisor_type === 'supervisor1' ? 'supervisor_id1' : 'supervisor_id2';
        $this->project->update([
            $field => $this->supervisor_id
        ]);

        // Create notifications
        $this->createApprovalNotifications();
    }

    public function reject($lecturerResponse)
    {
        $this->update([
            'status' => 'rejected',
            'lecturer_response' => $lecturerResponse,
            'responded_at' => now()
        ]);

        // Create rejection notification
        Notification::create([
            'user_id' => $this->student_id,
            'title' => 'Yêu cầu GVHD bị từ chối',
            'message' => "Yêu cầu {$this->supervisor_type_display} của bạn đã bị từ chối bởi {$this->supervisor->display_name}. Lý do: {$lecturerResponse}",
            'type' => 'warning',
            'related_id' => $this->project_id,
            'related_type' => 'project',
            'is_read' => false
        ]);
    }

    private function createApprovalNotifications()
    {
        // Notification for student
        Notification::create([
            'user_id' => $this->student_id,
            'title' => 'Yêu cầu GVHD được chấp nhận',
            'message' => "{$this->supervisor->display_name} đã chấp nhận làm {$this->supervisor_type_display} cho đồ án {$this->project->title}",
            'type' => 'success',
            'related_id' => $this->project_id,
            'related_type' => 'project',
            'is_read' => false
        ]);
    }
}
