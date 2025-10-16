<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class PublicProject extends Model
{
    public $timestamps = false;
    
    protected $fillable = [
        'project_id', 'title', 'description', 'student_name', 'student_code',
        'supervisor_name', 'final_grade', 'academic_year', 'semester', 'published_at'
    ];

    protected $casts = [
        'final_grade' => 'decimal:2', // FIX: SỬ DỤNG final_grade THAY VÌ grade
        'published_at' => 'datetime'
    ];

    // Relationships
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    // --- ACCESSORS ---

    /**
     * Get grade color for display - FIX: SỬ DỤNG final_grade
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
     * Get grade letter - FIX: SỬ DỤNG final_grade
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
     * Get grade description - FIX: SỬ DỤNG final_grade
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
     * Get formatted academic info
     */
    public function getAcademicInfoAttribute()
    {
        return "{$this->semester} {$this->academic_year}";
    }

    /**
     * Check if project has files
     */
    public function getHasFilesAttribute()
    {
        $projectPath = "public_projects/{$this->id}";
        return Storage::disk('local')->exists($projectPath) && 
               count(Storage::disk('local')->allFiles($projectPath)) > 0;
    }

    /**
     * Get project file count
     */
    public function getFileCountAttribute()
    {
        $projectPath = "public_projects/{$this->id}";
        if (!Storage::disk('local')->exists($projectPath)) {
            return 0;
        }
        return count(Storage::disk('local')->allFiles($projectPath));
    }

    // --- SCOPES ---

    /**
     * Scope by academic year
     */
    public function scopeByAcademicYear($query, $year)
    {
        return $query->where('academic_year', $year);
    }

    /**
     * Scope by semester
     */
    public function scopeBySemester($query, $semester)
    {
        return $query->where('semester', $semester);
    }

    /**
     * Scope by grade range - FIX: SỬ DỤNG final_grade
     */
    public function scopeByGradeRange($query, $min, $max)
    {
        return $query->whereBetween('final_grade', [$min, $max]);
    }

    /**
     * Scope high grade projects - FIX: SỬ DỤNG final_grade
     */
    public function scopeHighGrade($query, $threshold = 8.0)
    {
        return $query->where('final_grade', '>=', $threshold);
    }
}
