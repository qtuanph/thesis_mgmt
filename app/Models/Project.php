<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Project extends Model
{
    // TẮT TIMESTAMPS TỰ ĐỘNG
    public $timestamps = false;
    
    protected $fillable = [
        'batch_id',
        'student_id',
        'supervisor_id1',
        'supervisor_id2', 
        'code',
        'title',
        'description',
        'status',
        'final_grade',
        'is_public'
    ];

    protected $casts = [
        'final_grade' => 'decimal:2',
        'is_public' => 'boolean',
        'created_at' => 'datetime'
    ];

    // Relationships
    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function supervisor1(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id1');
    }

    public function supervisor2(): BelongsTo
    {
        return $this->belongsTo(User::class, 'supervisor_id2');
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(Batch::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    // CHECK IF CAN MOVE TO PUBLIC (using existing fields only)
    public function canMoveToPublic()
    {
        return $this->is_public && 
               $this->status === 'graded' && 
               $this->final_grade !== null &&
               $this->final_grade >= 7.0;
    }

    // LẤY DANH SÁCH BÀI NỘP THIẾU
    public function getMissingSubmissionsAttribute()
    {
        $requiredSubmissions = ['Nộp đề cương', 'Nộp báo cáo tiến độ', 'Nộp đồ án cuối cùng'];
        
        $submittedMilestones = $this->submissions()
                                   ->with('milestone')
                                   ->whereHas('milestone', function($q) use ($requiredSubmissions) {
                                       $q->whereIn('name', $requiredSubmissions);
                                   })
                                   ->get()
                                   ->pluck('milestone.name')
                                   ->toArray();

        return array_diff($requiredSubmissions, $submittedMilestones);
    }

    // CHECK CÓ ĐƯỢC CHẤM ĐIỂM KHÔNG - PHẢI ĐỦ 3 BÀI NỘP
    public function canBeGraded()
    {
        $requiredSubmissions = ['Nộp đề cương', 'Nộp báo cáo tiến độ', 'Nộp đồ án cuối cùng'];
        
        $submittedCount = $this->submissions()
                              ->whereHas('milestone', function($q) use ($requiredSubmissions) {
                                  $q->whereIn('name', $requiredSubmissions);
                              })
                              ->count();

        return $submittedCount >= 3;
    }

    // CHECK XEM CÓ SẮP HẾT HẠN NỘP KHÔNG
    public function hasUpcomingDeadlines()
    {
        $upcomingDeadlines = $this->batch->milestones()
                                ->whereIn('name', $this->missing_submissions)
                                ->where('end_date', '>=', now())
                                ->where('end_date', '<=', now()->addDays(7)) // 7 ngày tới
                                ->get();

        return $upcomingDeadlines->count() > 0;
    }

    // LẤY DEADLINE GẦN NHẤT
    public function getNextDeadlineAttribute()
    {
        $nextDeadline = $this->batch->milestones()
                           ->whereIn('name', $this->missing_submissions)
                           ->where('end_date', '>=', now())
                           ->orderBy('end_date', 'asc')
                           ->first();

        return $nextDeadline;
    }

    // GET SUBMISSION COUNT
    public function getSubmissionCountAttribute()
    {
        $requiredSubmissions = ['Nộp đề cương', 'Nộp báo cáo tiến độ', 'Nộp đồ án cuối cùng'];
        
        return $this->submissions()
                   ->whereHas('milestone', function($q) use ($requiredSubmissions) {
                       $q->whereIn('name', $requiredSubmissions);
                   })
                   ->count();
    }

    // GET GRADE LETTER BASED ON EXISTING final_grade FIELD
    public function getGradeLetterAttribute()
    {
        if (!$this->final_grade) return null;
        
        $score = $this->final_grade;
        
        if ($score >= 8.5) {
            return 'A';
        } elseif ($score >= 7.0) {
            return 'B';
        } elseif ($score >= 5.0) {
            return 'C';
        } elseif ($score > 0) {
            return 'D';
        } else {
            return 'F';
        }
    }

    // CẬP NHẬT HIỂN THỊ STATUS DỰA TRÊN SUBMISSIONS
    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            'draft' => 'Nháp',
            'in_progress' => 'Đang thực hiện',
            'completed' => 'Đã hoàn thành',
            'graded' => 'Đã chấm điểm',
            'archived' => 'Lưu trữ',
            default => ucfirst($this->status)
        };
    }

    // TÍNH TIẾN ĐỘ DỰA TRÊN SUBMISSIONS THỰC TẾ
    public function getProgressPercentageAttribute()
    {
        if ($this->status === 'graded') {
            return 100; // Đã chấm điểm = 100%
        }
        
        $requiredSubmissions = ['Nộp đề cương', 'Nộp báo cáo tiến độ', 'Nộp đồ án cuối cùng'];
        
        $submittedCount = $this->submissions()
                              ->whereHas('milestone', function($q) use ($requiredSubmissions) {
                                  $q->whereIn('name', $requiredSubmissions);
                              })
                              ->count();
        
        return round(($submittedCount / 3) * 100);
    }

    // CHECK MILESTONE STATUS DỰA TRÊN SUBMISSIONS
    public function getMilestoneStatusAttribute()
    {
        $milestoneStatus = [];
        $requiredMilestones = [
            'Chọn đợt làm đồ án' => $this->status !== 'draft',
            'Phân công Giảng viên hướng dẫn' => $this->supervisor1_id !== null,
            'Nộp đề cương' => $this->hasSubmissionFor('Nộp đề cương'),
            'Nộp báo cáo tiến độ' => $this->hasSubmissionFor('Nộp báo cáo tiến độ'),
            'Nộp đồ án cuối cùng' => $this->hasSubmissionFor('Nộp đồ án cuối cùng'),
            'Cập nhật điểm từ Hội đồng' => $this->final_grade !== null
        ];
        
        return $milestoneStatus;
    }

    // HELPER: Check if has submission for milestone
    public function hasSubmissionFor($milestoneName)
    {
        return $this->submissions()
                   ->whereHas('milestone', function($q) use($milestoneName) {
                       $q->where('name', $milestoneName);
                   })
                   ->exists();
    }

    // AUTO UPDATE STATUS DựA TRÊN BÀI NỘP VÀ ĐIỂM - THÊM LOG
    public function updateStatusBasedOnSubmissions()
    {
        $requiredSubmissions = ['Nộp đề cương', 'Nộp báo cáo tiến độ', 'Nộp đồ án cuối cùng'];
        
        $submittedCount = $this->submissions()
                              ->whereHas('milestone', function($q) use ($requiredSubmissions) {
                                  $q->whereIn('name', $requiredSubmissions);
                              })
                              ->count();

        $newStatus = $this->status;

        if ($this->final_grade !== null) {
            // Đã có điểm = đã chấm điểm
            $newStatus = 'graded';
        } elseif ($submittedCount >= 3) {
            // Nộp đủ 3 bài = hoàn thành (chờ chấm điểm)
            $newStatus = 'completed';
        } elseif ($submittedCount > 0) {
            // Có ít nhất 1 bài nộp = đang thực hiện
            $newStatus = 'in_progress';
        } else {
            // Chưa nộp bài gì nhưng đã đăng ký đề tài = đang thực hiện
            if ($this->status === 'in_progress') {
                $newStatus = 'in_progress'; // Giữ nguyên nếu đã in_progress
            } else {
                $newStatus = 'draft'; // Nếu chưa có gì thì vẫn là draft
            }
        }

        if ($this->status !== $newStatus) {
            \Log::info("Project {$this->code} status will update: {$this->status} → {$newStatus}");
            $this->update(['status' => $newStatus]);
            \Log::info("Project {$this->code} status updated successfully");
        }

        return $newStatus;
    }

    // BOOT METHOD để tự động update status
    protected static function boot()
    {
        parent::boot();
        
        // Tự động update status khi submission thay đổi
        static::saved(function ($project) {
            $project->updateStatusBasedOnSubmissions();
        });
    }

    // GET GRADE COLOR FOR DISPLAY
    public function getGradeColorAttribute()
    {
        if (!$this->final_grade) return 'secondary';
        
        return match($this->grade_letter) {
            'A' => 'success',
            'B' => 'primary', 
            'C' => 'warning',
            'D' => 'danger',
            'F' => 'dark',
            default => 'secondary'
        };
    }

    // GET GRADE DESCRIPTION
    public function getGradeDescriptionAttribute()
    {
        return match($this->grade_letter) {
            'A' => 'Xuất sắc (8.5 - 10)',
            'B' => 'Giỏi (7.0 - 8.4)',
            'C' => 'Khá (5.0 - 6.9)',
            'D' => 'Trung bình (0.1 - 4.9)',
            'F' => 'Không đạt (0.0)',
            default => 'Chưa chấm điểm'
        };
    }

    // CHECK IF GRADE IS PASSING (using existing final_grade field)
    public function isPassingGrade()
    {
        return $this->final_grade && $this->final_grade >= 5.0;
    }

    /**
     * CHECK XEM REGISTRATION ĐÃ COMPLETED CHƯA
     */
    public function isRegistrationCompleted()
    {
        // Tất cả status khác 'draft' đều được coi là đã hoàn tất registration
        return $this->status !== 'draft';
    }

    /**
     * GET REGISTRATION STATUS DISPLAY
     */
    public function getRegistrationStatusAttribute()
    {
        if ($this->status === 'draft') {
            return 'Chưa hoàn tất đăng ký';
        }
        
        return 'Đã hoàn tất đăng ký';
    }

    /**
     * Get supervisors display string với NULL SAFETY
     */
    public function getSupervisorsDisplayAttribute()
    {
        $supervisors = [];
        
        if ($this->supervisor1) {
            $supervisors[] = $this->supervisor1->display_name ?? $this->supervisor1->username;
        } elseif ($this->supervisor_id1) {
            // Fallback nếu relationship không load được
            $supervisor1 = User::find($this->supervisor_id1);
            if ($supervisor1) {
                $supervisors[] = $supervisor1->display_name ?? $supervisor1->username;
            } else {
                $supervisors[] = "GVHD không tồn tại (ID: {$this->supervisor_id1})";
            }
        }
        
        if ($this->supervisor2) {
            $supervisors[] = $this->supervisor2->display_name ?? $this->supervisor2->username;
        } elseif ($this->supervisor_id2) {
            // Fallback nếu relationship không load được
            $supervisor2 = User::find($this->supervisor_id2);
            if ($supervisor2) {
                $supervisors[] = $supervisor2->display_name ?? $supervisor2->username;
            } else {
                $supervisors[] = "GVHD phụ không tồn tại (ID: {$this->supervisor_id2})";
            }
        }
        
        return empty($supervisors) ? 'Chưa có GVHD' : implode(', ', $supervisors);
    }
}
