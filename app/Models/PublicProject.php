<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PublicProject extends Model
{
    // MATCH DATABASE: Không có timestamps riêng, dùng created_at/updated_at tự động
    public $timestamps = true; // Laravel sẽ tự động quản lý created_at và updated_at
    
    protected $fillable = [
        'project_id',
        'title',
        'description',
        'student_name',
        'supervisor1_name',
        'supervisor2_name',
        'department',
        'year',
        'final_grade',
        'file_path',
        'views_count',
        'downloads_count',
        'added_at'
    ];

    protected $casts = [
        'final_grade' => 'decimal:2',
        'year' => 'integer',
        'views_count' => 'integer',
        'downloads_count' => 'integer',
        'added_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    // --- RELATIONSHIPS ---

    /**
     * Project nguồn gốc (khi chuyển sang public)
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    // --- ACCESSORS ---

    /**
     * Get grade color for display
     */
    public function getGradeColorAttribute()
    {
        if ($this->final_grade === null) return 'secondary';
        if ($this->final_grade >= 9.0) return 'success';
        if ($this->final_grade >= 8.0) return 'info';
        if ($this->final_grade >= 7.0) return 'primary';
        if ($this->final_grade >= 5.0) return 'warning';
        return 'danger';
    }

    /**
     * Get grade letter (A/B/C/D/F)
     */
    public function getGradeLetterAttribute()
    {
        if ($this->final_grade === null) return '-';
        if ($this->final_grade >= 9.0) return 'A';
        if ($this->final_grade >= 8.0) return 'B';
        if ($this->final_grade >= 7.0) return 'C';
        if ($this->final_grade >= 5.0) return 'D';
        return 'F';
    }

    /**
     * Get grade description (Xuất sắc/Giỏi/...)
     */
    public function getGradeDescriptionAttribute()
    {
        if ($this->final_grade === null) return 'Chưa chấm điểm';
        if ($this->final_grade >= 9.0) return 'Xuất sắc';
        if ($this->final_grade >= 8.0) return 'Giỏi';
        if ($this->final_grade >= 7.0) return 'Khá';
        if ($this->final_grade >= 5.0) return 'Trung bình';
        return 'Yếu';
    }

    /**
     * Get formatted supervisor names (cả 2 GVHD nếu có)
     */
    public function getSupervisorsDisplayAttribute()
    {
        $supervisors = array_filter([
            $this->supervisor1_name,
            $this->supervisor2_name
        ]);
        
        return implode(', ', $supervisors);
    }

    /**
     * Check if project has files
     */
    public function getHasFilesAttribute()
    {
    return !empty($this->file_path) && Storage::disk('local')->exists($this->file_path);
    }

    /**
     * Get file size if exists
     */
    public function getFileSizeAttribute()
    {
        if (!$this->has_files) {
            return 0;
        }
        
        try {
            return Storage::disk('local')->size($this->file_path);
        } catch (\Exception $e) {
            return 0;
        }
    }

    /**
     * Get formatted file size (KB/MB/GB)
     */
    public function getFormattedFileSizeAttribute()
    {
        $bytes = $this->file_size;
        
        if ($bytes >= 1073741824) {
            return number_format($bytes / 1073741824, 2) . ' GB';
        } elseif ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return number_format($bytes / 1024, 2) . ' KB';
        } else {
            return $bytes . ' bytes';
        }
    }

    // --- SCOPES ---

    /**
     * Scope: Filter by year
     */
    public function scopeByYear($query, $year)
    {
        return $query->where('year', $year);
    }

    /**
     * Scope: Filter by grade range
     */
    public function scopeByGradeRange($query, $min, $max = null)
    {
        if ($max) {
            return $query->whereBetween('final_grade', [$min, $max]);
        }
        return $query->where('final_grade', '>=', $min);
    }

    /**
     * Scope: High grade projects (>= 8.0)
     */
    public function scopeHighGrade($query, $threshold = 8.0)
    {
        return $query->where('final_grade', '>=', $threshold);
    }

    /**
     * Scope: Recent projects (added trong X ngày gần đây)
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('added_at', '>=', now()->subDays($days));
    }

    /**
     * Scope: Popular projects (by views)
     */
    public function scopePopular($query, $minViews = 10)
    {
        return $query->where('views_count', '>=', $minViews)
                    ->orderBy('views_count', 'desc');
    }

    /**
     * Scope: Most downloaded
     */
    public function scopeMostDownloaded($query, $limit = 10)
    {
        return $query->orderBy('downloads_count', 'desc')
                    ->limit($limit);
    }

    /**
     * Scope: By department
     */
    public function scopeByDepartment($query, $department)
    {
        return $query->where('department', $department);
    }

    /**
     * Scope: Search by keyword (title, description, student name)
     */
    public function scopeSearch($query, $keyword)
    {
        return $query->where(function($q) use ($keyword) {
            $q->where('title', 'LIKE', "%{$keyword}%")
              ->orWhere('description', 'LIKE', "%{$keyword}%")
              ->orWhere('student_name', 'LIKE', "%{$keyword}%")
              ->orWhere('supervisor1_name', 'LIKE', "%{$keyword}%")
              ->orWhere('supervisor2_name', 'LIKE', "%{$keyword}%");
        });
    }

    // --- HELPER METHODS ---

    /**
     * Increment view count
     */
    public function incrementViews()
    {
        return $this->increment('views_count');
    }

    /**
     * Increment download count
     */
    public function incrementDownloads()
    {
        return $this->increment('downloads_count');
    }

    /**
     * Check if can be downloaded
     */
    public function canBeDownloaded()
    {
        return $this->has_files;
    }
}
