<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class ChangeRequest extends Model
{
    protected $table = 'change_requests';

    protected $fillable = [
        'student_id',
        'project_id',           // THÊM: liên kết trực tiếp với project
        'supervisor_type',      // THÊM: supervisor1 hoặc supervisor2
        'old_supervisor_id',
        'new_supervisor_id',
        'reason',
        'status',
        'admin_response'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    /**
     * Quan hệ n-1 với student
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Quan hệ n-1 với project - THÊM MỚI
     */
    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    /**
     * Quan hệ n-1 với old supervisor
     */
    public function oldSupervisor()
    {
        return $this->belongsTo(User::class, 'old_supervisor_id');
    }

    /**
     * Quan hệ n-1 với new supervisor
     */
    public function newSupervisor()
    {
        return $this->belongsTo(User::class, 'new_supervisor_id');
    }

    /**
     * Check if request is pending
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Check if request is approved
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if request is rejected
     */
    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    /**
     * Get supervisor type label
     */
    public function getSupervisorTypeLabel(): string
    {
        return $this->supervisor_type === 'supervisor1' ? 'GVHD Chính' : 'GVHD Phụ';
    }

    /**
     * Get status label in Vietnamese
     */
    public function getStatusLabel(): string
    {
        return match($this->status) {
            'pending' => 'Chờ duyệt',
            'approved' => 'Đã duyệt',
            'rejected' => 'Từ chối',
            default => 'Không rõ'
        };
    }

    /**
     * Get status badge class for UI
     */
    public function getStatusBadgeClass(): string
    {
        return match($this->status) {
            'pending' => 'bg-warning',
            'approved' => 'bg-success',
            'rejected' => 'bg-danger',
            default => 'bg-secondary'
        };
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
            'pending' => '<span class="badge bg-warning">Chờ xét duyệt</span>',
            'approved' => '<span class="badge bg-success">Đã phê duyệt</span>',
            'rejected' => '<span class="badge bg-danger">Từ chối</span>',
            default => '<span class="badge bg-secondary">Không xác định</span>'
        };
    }

    public function getSupervisorTypeDisplayAttribute()
    {
        return $this->supervisor_type === 'supervisor1' ? 'GVHD chính' : 'GVHD phụ';
    }

    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at->format('d/m/Y H:i');
    }

    // Methods
    public function approve($adminResponse = null)
    {
        DB::beginTransaction();
        
        try {
            $this->update([
                'status' => 'approved',
                'admin_response' => $adminResponse ?? 'Yêu cầu được phê duyệt'
            ]);

            // Automatically update project supervisor
            $this->updateProjectSupervisor();
            
            DB::commit();
            
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function reject($adminResponse)
    {
        $this->update([
            'status' => 'rejected',
            'admin_response' => $adminResponse
        ]);

        // Create rejection notification
        Notification::create([
            'user_id' => $this->student_id,
            'title' => 'Yêu cầu đổi GVHD bị từ chối',
            'message' => "Yêu cầu đổi {$this->supervisor_type_display} của bạn đã bị từ chối. Lý do: {$adminResponse}",
            'type' => 'danger',
            'related_id' => $this->project_id,
            'related_type' => 'project',
            'is_read' => false
        ]);
    }

    private function updateProjectSupervisor()
    {
        $field = $this->supervisor_type === 'supervisor1' ? 'supervisor_id1' : 'supervisor_id2';
        
        $this->project->update([
            $field => $this->new_supervisor_id
        ]);

        // Create success notification for student
        Notification::create([
            'user_id' => $this->student_id,
            'title' => 'Yêu cầu đổi GVHD được phê duyệt',
            'message' => "Yêu cầu đổi {$this->supervisor_type_display} của bạn đã được phê duyệt. GVHD mới: {$this->newSupervisor->display_name}",
            'type' => 'success',
            'related_id' => $this->project_id,
            'related_type' => 'project',
            'is_read' => false
        ]);

        // Notify new supervisor
        Notification::create([
            'user_id' => $this->new_supervisor_id,
            'title' => 'Được phân công làm GVHD',
            'message' => "Bạn được phân công làm {$this->supervisor_type_display} cho sinh viên {$this->student->display_name} - Đồ án: {$this->project->title}",
            'type' => 'info',
            'related_id' => $this->project_id,
            'related_type' => 'project',
            'is_read' => false
        ]);

        // Notify old supervisor if exists
        if ($this->old_supervisor_id) {
            Notification::create([
                'user_id' => $this->old_supervisor_id,
                'title' => 'Thay đổi phân công GVHD',
                'message' => "Bạn đã được thay thế khỏi vị trí {$this->supervisor_type_display} cho đồ án {$this->project->title}",
                'type' => 'warning',
                'related_id' => $this->project_id,
                'related_type' => 'project',
                'is_read' => false
            ]);
        }
    }

    // Check if can be modified
    public function canBeModified()
    {
        return $this->status === 'pending';
    }
}
