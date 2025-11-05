<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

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
        'department',
        'active',
    ];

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
     * Quan hệ 1-1 với dự án (student)
     */
    public function projects(): HasOne
    {
        return $this->hasOne(Project::class, 'student_id');
    }

    /**
     * Quan hệ 1-n với dự án giám sát 1 (lecturer) - SUPERVISOR 1
     */
    public function superviseProjects1(): HasMany
    {
        return $this->hasMany(Project::class, 'supervisor_id1');
    }

    /**
     * Quan hệ 1-n với dự án giám sát 2 (lecturer) - SUPERVISOR 2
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
     * Quan hệ 1-n với thông báo
     */
    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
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
     * Helper method để lấy tất cả dự án giám sát (cả supervisor 1 và 2)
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
     * Helper method để format department thành "Lớp - Ngành"
     */
    public function getFormattedDepartmentAttribute()
    {
        if (!$this->department) {
            return 'Chưa cập nhật';
        }
        
        // Nếu đã có format "Lớp - Ngành" thì return luôn
        if (strpos($this->department, ' - ') !== false) {
            return $this->department;
        }
        
        // Nếu chỉ có 1 chuỗi, coi như là tên lớp
        return $this->department . ' - Công nghệ thông tin';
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
        Log::info("Starting cleanup for user: {$this->username} (ID: {$this->id})");

        // 1. Xóa submissions files của student
        if ($this->projects) {
            $submissions = $this->projects->submissions;
            foreach ($submissions as $submission) {
                $submission->deleteFile();
            }
            Log::info("Deleted {$submissions->count()} submission files for student {$this->username}");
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
            Log::info("Deleted {$totalSupervisedSubmissions} supervised submission files for lecturer {$this->username}");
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
                    Log::info("Deleted user folder: {$folder}");
                }
            }
        }

        // Xóa theo project code nếu có
        if ($this->projects) {
            $projectCode = $this->projects->code;
            $projectFolders = Storage::disk('public')->directories('submissions');
            
            foreach ($projectFolders as $batchFolder) {
                $projectPath = $batchFolder . '/' . $projectCode;
                if (Storage::disk('public')->exists($projectPath)) {
                    Storage::disk('public')->deleteDirectory($projectPath);
                    Log::info("Deleted project folder: {$projectPath}");
                }
            }
        }
    }
}

