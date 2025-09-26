<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PublicProject extends Model
{
    protected $table = 'public_projects';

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
        'added_at' => 'datetime'
    ];

    /**
     * Quan hệ n-1 với project
     */
    public function project()
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    /**
     * Increment views count
     */
    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    /**
     * Increment downloads count
     */
    public function incrementDownloads(): void
    {
        $this->increment('downloads_count');
    }

    /**
     * Get grade badge class
     */
    public function getGradeBadgeClass(): string
    {
        if ($this->final_grade >= 9.0) return 'bg-success';
        if ($this->final_grade >= 8.0) return 'bg-info';
        if ($this->final_grade >= 7.0) return 'bg-warning';
        return 'bg-secondary';
    }

    /**
     * Get supervisors display string
     */
    public function getSupervisorsDisplayAttribute(): string
    {
        $supervisors = [$this->supervisor1_name];
        if ($this->supervisor2_name) {
            $supervisors[] = $this->supervisor2_name;
        }
        return implode(', ', $supervisors);
    }

    /**
     * Scope for high grade projects
     */
    public function scopeHighGrade($query, $minGrade = 8.0)
    {
        return $query->where('final_grade', '>=', $minGrade);
    }

    /**
     * Scope for recent projects
     */
    public function scopeRecent($query, $years = 3)
    {
        $fromYear = now()->year - $years;
        return $query->where('year', '>=', $fromYear);
    }
}
