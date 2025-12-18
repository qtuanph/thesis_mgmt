<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    /**
     * Các cột có thể fillable
     */
    protected $fillable = [
        'username',
        'email',
        'display_name',
        'password',
        'phone',
        'major',
        'class',
        'active',
    ];

    public const MAJORS = \App\Constants\Major::ALL;

    public static function getMajorNames()
    {
        return \App\Constants\Major::getNames();
    }

    /**
     * Các trường nhạy cảm sẽ ẩn khi trả về JSON
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Kiểu dữ liệu
     */
    protected $casts = [
        'password' => 'hashed',
        'active' => 'boolean',
    ];

    /**
     * Quan hệ nhiều-nhiều với roles
     */
    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'user_roles');
    }

    /**
     * Quan hệ 1-1 với đồ án (student)
     */
    public function projects(): HasOne
    {
        return $this->hasOne(Project::class, 'student_id');
    }

    /**
     * Quan hệ 1-n với đồ án giám sát 1 (lecturer) - SUPERVISOR 1
     */
    public function superviseProjects1(): HasMany
    {
        return $this->hasMany(Project::class, 'supervisor_id1');
    }

    /**
     * Quan hệ 1-n với đồ án giám sát 2 (lecturer) - SUPERVISOR 2
     */
    public function superviseProjects2(): HasMany
    {
        return $this->hasMany(Project::class, 'supervisor_id2');
    }

    /**
     * THÊM: Quan hệ 1-n với student_batches (student registration)
     */
    public function studentBatches(): HasMany
    {
        return $this->hasMany(StudentBatch::class, 'student_id');
    }

    /**
     * THÊM: Quan hệ nhiều-nhiều với batches (Lecturer)
     */
    public function batches(): BelongsToMany
    {
        return $this->belongsToMany(Batch::class, 'lecturer_batches', 'user_id', 'batch_id')
            ->withTimestamps();
    }

    /**
     * Quan hệ 1-n với thông báo
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * Quan hệ 1-n với nguyện vọng
     */
    public function aspirations(): HasMany
    {
        return $this->hasMany(Aspiration::class);
    }

    /**
     * Quan hệ 1-n với bài nộp (submissions)
     */
    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class, 'student_id');
    }

    // SUPPORT SYSTEM RELATIONSHIPS
    public function supportRequests()
    {
        return $this->hasMany(SupportRequest::class, 'student_id');
    }

    public function assignedSupportRequests()
    {
        return $this->hasMany(SupportRequest::class, 'assigned_to');
    }

    public function targetedSupportRequests()
    {
        return $this->hasMany(SupportRequest::class, 'target_id');
    }

    public function resolvedSupportRequests()
    {
        return $this->hasMany(SupportRequest::class, 'resolved_by');
    }

    public function supportMessages()
    {
        return $this->hasMany(SupportMessage::class, 'sender_id');
    }

    // Change requests relationships
    public function changeRequests()
    {
        return $this->hasMany(ChangeRequest::class, 'student_id');
    }

    public function oldSupervisorRequests()
    {
        return $this->hasMany(ChangeRequest::class, 'old_supervisor_id');
    }

    public function newSupervisorRequests()
    {
        return $this->hasMany(ChangeRequest::class, 'new_supervisor_id');
    }

    /**
     * Lấy role đầu tiên của user
     */
    public function getFirstRole(): ?string
    {
        return $this->roles()->first()?->name;
    }

    /**
     * Helper method để lấy tất cả đồ án giám sát (cả supervisor 1 và 2)
     */
    public function getAllSupervisedProjectsAttribute()
    {
        $projects1 = $this->superviseProjects1 ?? collect();
        $projects2 = $this->superviseProjects2 ?? collect();

        return $projects1->merge($projects2)->unique('id');
    }

    // SAFE accessor cho superviseProjects (backward compatibility)
    public function getSuperviseProjectsAttribute()
    {
        return $this->getAllSupervisedProjectsAttribute();
    }

    /**
     * Helper method kiểm tra role
     */
    public function hasRole(string $role): bool
    {
        return $this->roles()->where('name', $role)->exists();
    }

    /**
     * Kiểm tra xem user có phải là sinh viên không
     */
    public function isStudent(): bool
    {
        return $this->hasRole('student');
    }

    /**
     * Kiểm tra xem user có phải là giảng viên không
     */
    public function isLecturer(): bool
    {
        return $this->hasRole('lecturer');
    }

    /**
     * Kiểm tra xem user có phải là admin không
     */
    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    /**
     * Lấy tên hiển thị (display_name hoặc username)
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->attributes['display_name'] ?? $this->username;
    }

    /**
     * Helper method để format "Lớp - Ngành" từ class và major
     */
    public function getFormattedDepartmentAttribute()
    {
        // Nếu có cả class và major (sinh viên)
        if ($this->class && $this->major) {
            return $this->class.' - '.$this->major;
        }

        // Nếu chỉ có major (giảng viên/admin)
        if ($this->major) {
            return $this->major;
        }

        return 'Chưa cập nhật';
    }

    /**
     * Boot function để cleanup files khi xóa user
     */
    protected static function boot()
    {
        parent::boot();

        // Cleanup tất cả files của user khi xóa
        static::deleting(function ($user) {
            $user->cleanupUserFiles();
        });
    }

    /**
     * Cleanup tất cả files của user (submissions, projects, etc.)
     */
    public function cleanupUserFiles()
    {
        // logging removed: user cleanup started

        // 1. Xóa submissions files của student
        if ($this->projects) {
            $submissions = $this->projects->submissions;
            foreach ($submissions as $submission) {
                $submission->deleteFile();
            }
            // logging removed: deleted student submission files
        }

        // 2. Xóa submissions files của students được giám sát (dual supervision)
        $allSupervisedProjects = $this->getAllSupervisedProjectsAttribute();
        $totalSupervisedSubmissions = 0;
        foreach ($allSupervisedProjects as $project) {
            foreach ($project->submissions as $submission) {
                $submission->deleteFile();
                $totalSupervisedSubmissions++;
            }
        }
        if ($totalSupervisedSubmissions > 0) {
            // logging removed: deleted supervised submission files
        }

        // 3. Xóa thư mục user nếu có
        $this->deleteUserFolder();
    }

    /**
     * Xóa toàn bộ thư mục của user
     */
    public function deleteUserFolder()
    {
        $userFolders = [
            "submissions/*/{$this->username}*",
            "submissions/*/*/{$this->username}*",
        ];

        foreach ($userFolders as $pattern) {
            $folders = Storage::disk('public')->directories(dirname($pattern));
            foreach ($folders as $folder) {
                if (strpos(basename($folder), $this->username) !== false) {
                    Storage::disk('public')->deleteDirectory($folder);
                }
            }
        }

        // Xóa theo project code nếu có
        if ($this->projects) {
            $projectCode = $this->projects->code;
            $projectFolders = Storage::disk('public')->directories('submissions');

            foreach ($projectFolders as $batchFolder) {
                $projectPath = $batchFolder.'/'.$projectCode;
                if (Storage::disk('public')->exists($projectPath)) {
                    Storage::disk('public')->deleteDirectory($projectPath);
                }
            }
        }
    }
}
