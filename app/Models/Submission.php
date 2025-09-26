<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Submission extends Model
{
    // TẮT TIMESTAMPS TỰ ĐỘNG
    public $timestamps = false;
    
    protected $fillable = [
        'project_id',
        'milestone_id',
        'file_path',
        'feedback',
        'grade',
        'submitted_at'
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'grade' => 'decimal:2',
        'created_at' => 'datetime'
    ];

    /**
     * Boot function để auto delete files khi xóa submission
     */
    protected static function boot()
    {
        parent::boot();
        
        // Tự động update project status khi có submission mới
        static::created(function ($submission) {
            if ($submission->project) {
                $submission->project->updateStatusBasedOnSubmissions();
            }
        });
        
        static::updated(function ($submission) {
            if ($submission->project) {
                $submission->project->updateStatusBasedOnSubmissions();
            }
        });
        
        static::deleted(function ($submission) {
            if ($submission->project) {
                $submission->project->updateStatusBasedOnSubmissions();
            }
        });
    }

    /**
     * Delete physical file from storage
     */
    public function deleteFile()
    {
        if ($this->file_path && Storage::disk('public')->exists($this->file_path)) {
            Storage::disk('public')->delete($this->file_path);
            \Log::info("Deleted submission file: {$this->file_path}");
        }
    }

    /**
     * Quan hệ n-1 với project
     */
    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    /**
     * Quan hệ n-1 với milestone
     */
    public function milestone()
    {
        return $this->belongsTo(Milestone::class, 'milestone_id');
    }

    /**
     * Quan hệ n-1 với feedback_by user
     */
    public function feedbackBy()
    {
        return $this->belongsTo(User::class, 'feedback_by');
    }

    /**
     * Check if submission is proposal (đề cương)
     */
    public function isProposal()
    {
        return $this->milestone && stripos($this->milestone->name, 'đề cương') !== false;
    }

    /**
     * Check if submission is final project
     */
    public function isFinalProject()
    {
        return $this->milestone && stripos($this->milestone->name, 'đồ án cuối cùng') !== false;
    }

    // Helper methods
    public function getFileSizeMB()
    {
        if (!$this->file_path || !\Storage::disk('local')->exists($this->file_path)) {
            return '0';
        }
        
        $sizeInBytes = \Storage::disk('local')->size($this->file_path);
        return number_format($sizeInBytes / 1024 / 1024, 2);
    }
    
    public function hasValidFile()
    {
        return $this->file_path && \Storage::disk('local')->exists($this->file_path);
    }
    
    public function getFileExtension()
    {
        if (!$this->file_path) return '';
        
        $pathInfo = pathinfo($this->file_path);
        return strtolower($pathInfo['extension'] ?? '');
    }
    
    public function getFileIcon()
    {
        $extension = $this->getFileExtension();
        
        return match($extension) {
            'pdf' => 'bi-file-earmark-pdf text-danger',
            'doc', 'docx' => 'bi-file-earmark-word text-primary',
            'xls', 'xlsx' => 'bi-file-earmark-excel text-success',
            'ppt', 'pptx' => 'bi-file-earmark-ppt text-warning',
            'zip', 'rar', '7z' => 'bi-file-earmark-zip text-secondary',
            default => 'bi-file-earmark text-muted'
        };
    }

    // Lấy tên file gốc từ file_path
    public function getOriginalFileName()
    {
        if (!$this->file_path) return 'Unknown';
        
        return basename($this->file_path);
    }
}
