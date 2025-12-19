<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    // KHAI BÁO HẰNG SỐ ĐỂ TRÁNH LẶP LẠI CODE
    // KHAI BÁO HẰNG SỐ ĐỂ TRÁNH LẶP LẠI CODE
    public const REQUIRED_MILESTONE_NAMES = [
        'Nộp đề cương',
        'Nộp đồ án',
    ];

    public $timestamps = false;

    protected $fillable = [
        'batch_id', 'student_id', 'supervisor_id1', 'supervisor_id2',
        'code', 'title', 'description', 'status', 'final_grade', 'is_public',
    ];

    protected $casts = [
        'final_grade' => 'decimal:2',
        'is_public' => 'boolean',
        'created_at' => 'datetime',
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

    // --- LOGIC METHODS ---

    /**
     * SỬA LẠI: Cập nhật status một cách an toàn để tránh vòng lặp vô hạn.
     */
    public function updateStatusBasedOnSubmissions()
    {
        $newStatus = 'in_progress'; // Mặc định
        if ($this->final_grade !== null) {
            $newStatus = 'graded';
        } elseif ($this->canBeGraded()) {
            $newStatus = 'submitted';
        }

        // Chỉ cập nhật và lưu nếu trạng thái thực sự thay đổi
        if ($this->status !== $newStatus) {
            $this->status = $newStatus;
            $this->save();
        }

        return $this;
    }

    /**
     * Kiểm tra xem đồ án đã nộp đủ các bài quan trọng để có thể được chấm điểm chưa.
     */
    public function canBeGraded()
    {
        // 1. Kiểm tra nếu đã nộp đủ các bài required
        $submittedCount = $this->submissions()
            ->whereHas('milestone', function ($q) {
                $q->whereIn('name', self::REQUIRED_MILESTONE_NAMES);
            })
            ->count();

        if ($submittedCount >= count(self::REQUIRED_MILESTONE_NAMES)) {
            return true;
        }

        // 2. Kiểm tra nếu đang trong giai đoạn "Cập nhật điểm từ hội đồng"
        // Dùng full path hoặc import global nếu cần, ở đây dùng string hoặc class const nếu import
        // Vì chưa import class MilestoneName ở file này nên ta check string hoặc dùng helper safe.
        if ($this->batch) {
            $councilMilestone = $this->batch->milestones()
                ->where('name', \App\Constants\MilestoneName::COUNCIL_GRADE_UPDATE)
                ->first();

            if ($councilMilestone && $councilMilestone->isActive()) {
                return true;
            }
        }

        return false;
    }

    /**
     * Kiểm tra xem đồ án có thể được công khai không.
     */
    public function canMoveToPublic()
    {
        return $this->is_public &&
               $this->final_grade !== null &&
               $this->final_grade >= 7.0 &&
               $this->status === 'graded';
    }

    /**
     * Kiểm tra xem đăng ký đã hoàn tất chưa.
     */
    public function isRegistrationCompleted()
    {
        return $this->status !== 'draft';
    }

    /**
     * Kiểm tra xem có deadline sắp tới không.
     */
    public function hasUpcomingDeadlines()
    {
        return $this->next_deadline !== null;
    }

    /**
     * Kiểm tra đồ án đã có bài nộp cho một milestone cụ thể chưa.
     */
    public function hasSubmissionFor($milestoneName)
    {
        return $this->submissions()
            ->whereHas('milestone', function ($q) use ($milestoneName) {
                $q->where('name', $milestoneName);
            })
            ->exists();
    }

    /**
     * Kiểm tra điểm có phải là điểm qua môn không.
     */
    public function isPassingGrade()
    {
        return $this->final_grade !== null && $this->final_grade >= 5.0;
    }

    // --- ACCESSORS (get...Attribute) ---

    /**
     * Lấy danh sách các bài nộp quan trọng còn thiếu.
     */
    public function getMissingSubmissionsAttribute()
    {
        $submittedMilestones = $this->submissions()
            ->whereHas('milestone', function ($query) {
                $query->whereIn('name', self::REQUIRED_MILESTONE_NAMES);
            })
            ->with('milestone:id,name') // Chỉ lấy id và name để tối ưu
            ->get()
            ->pluck('milestone.name')
            ->unique()
            ->toArray();

        return array_diff(self::REQUIRED_MILESTONE_NAMES, $submittedMilestones);
    }

    /**
     * Lấy tên các giảng viên hướng dẫn để hiển thị.
     */
    public function getSupervisorsDisplayAttribute()
    {
        $supervisors = [];
        if ($this->supervisor1) {
            $supervisors[] = $this->supervisor1->display_name ?? $this->supervisor1->username;
        }
        if ($this->supervisor2) {
            $supervisors[] = $this->supervisor2->display_name ?? $this->supervisor2->username;
        }

        return implode(', ', $supervisors);
    }

    /**
     * Lấy deadline tiếp theo của các bài nộp còn thiếu.
     */
    public function getNextDeadlineAttribute()
    {
        if (! $this->batch) {
            return null;
        }

        $missingSubmissions = $this->missing_submissions;

        if (empty($missingSubmissions)) {
            return null; // Đã nộp đủ bài, không còn deadline nào
        }

        return $this->batch->milestones()
            ->whereIn('name', $missingSubmissions)
            ->where('end_date', '>=', \Carbon\Carbon::today())
            ->orderBy('end_date', 'asc')
            ->first();
    }

    /**
     * Lấy tổng số bài nộp quan trọng đã hoàn thành.
     */
    public function getSubmissionCountAttribute()
    {
        return $this->submissions()
            ->whereHas('milestone', function ($q) {
                $q->whereIn('name', self::REQUIRED_MILESTONE_NAMES);
            })
            ->count();
    }

    /**
     * Lấy màu sắc tương ứng với điểm số để hiển thị trên UI.
     */
    public function getGradeColorAttribute()
    {
        if ($this->final_grade === null) {
            return 'secondary';
        }
        if ($this->final_grade >= 9.0) {
            return 'success';
        }
        if ($this->final_grade >= 8.0) {
            return 'info';
        }
        if ($this->final_grade >= 7.0) {
            return 'primary';
        } // Thay warning bằng màu đẹp hơn
        if ($this->final_grade >= 5.0) {
            return 'warning';
        } // Dời warning xuống đây

        return 'danger';
    }

    /**
     * Lấy điểm chữ.
     */
    public function getGradeLetterAttribute()
    {
        if ($this->final_grade === null) {
            return '-';
        }
        if ($this->final_grade >= 9.0) {
            return 'A';
        }
        if ($this->final_grade >= 8.0) {
            return 'B';
        }
        if ($this->final_grade >= 7.0) {
            return 'C';
        }
        if ($this->final_grade >= 5.0) {
            return 'D';
        }

        return 'F';
    }

    /**
     * Lấy mô tả/xếp loại cho điểm số.
     */
    public function getGradeDescriptionAttribute()
    {
        if ($this->final_grade === null) {
            return 'Chưa chấm điểm';
        }
        if ($this->final_grade >= 9.0) {
            return 'Xuất sắc';
        }
        if ($this->final_grade >= 8.0) {
            return 'Giỏi';
        }
        if ($this->final_grade >= 7.0) {
            return 'Khá';
        }
        if ($this->final_grade >= 5.0) {
            return 'Trung bình';
        }

        return 'Yếu';
    }

    /**
     * Lấy trạng thái đăng ký để hiển thị.
     */
    public function getRegistrationStatusAttribute()
    {
        return $this->status === 'draft' ? 'Chưa hoàn tất' : 'Đã hoàn tất';
    }

    /**
     * Lấy tên hiển thị cho status
     */
    public function getStatusDisplayAttribute()
    {
        $statusMap = [
            'pending' => 'Chờ duyệt',
            'approved' => 'Đã duyệt',
            'in_progress' => 'Đang thực hiện',
            'completed' => 'Hoàn thành',
            'archived' => 'Đã lưu trữ',
            'rejected' => 'Từ chối',
            'draft' => 'Nháp',
        ];

        return $statusMap[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Lấy màu cho badge status
     */
    public function getStatusColorAttribute()
    {
        $colorMap = [
            'pending' => 'warning',
            'approved' => 'success',
            'in_progress' => 'primary',
            'completed' => 'info',
            'archived' => 'secondary',
            'rejected' => 'danger',
            'draft' => 'dark',
        ];

        return $colorMap[$this->status] ?? 'secondary';
    }

    /**
     * Helper to generate standardized Project Code
     */
    public static function generateCode($batch, $student)
    {
        $year = now()->year;
        // Use batch code if available, else generic
        $prefix = $batch && $batch->code ? $batch->code : "DATN-{$year}";

        return "{$prefix}_{$student->username}";
    }
}
