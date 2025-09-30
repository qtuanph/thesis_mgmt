<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class Submission extends Model
{
    public $timestamps = false;

    // Constants
    const PROPOSAL_KEYWORDS = ['đề cương', 'proposal'];
    const FINAL_PROJECT_KEYWORDS = ['đồ án cuối cùng', 'final project'];
    const FILE_ICONS = [
        'pdf' => 'bi-file-earmark-pdf text-danger',
        'doc' => 'bi-file-earmark-word text-primary',
        'docx' => 'bi-file-earmark-word text-primary',
        'xls' => 'bi-file-earmark-excel text-success',
        'xlsx' => 'bi-file-earmark-excel text-success',
        'ppt' => 'bi-file-earmark-ppt text-warning',
        'pptx' => 'bi-file-earmark-ppt text-warning',
        'zip' => 'bi-file-earmark-zip text-secondary',
        'rar' => 'bi-file-earmark-zip text-secondary',
        '7z' => 'bi-file-earmark-zip text-secondary',
    ];
    const DEFAULT_FILE_ICON = 'bi-file-earmark text-muted';
    const CACHE_TTL = 300; // 5 minutes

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

    protected $cachedAttributes = [];

    protected static function boot()
    {
        parent::boot();
        
        static::created(fn($submission) => $submission->updateProjectStatusSafely());
        static::updated(fn($submission) => $submission->updateProjectStatusSafely());
        static::deleting(fn($submission) => $submission->deleteFile());
        static::deleted(fn($submission) => $submission->updateProjectStatusSafely());
    }

    public function deleteFile(): bool
    {
        if (!$this->file_path) {
            return true;
        }

        try {
            if (Storage::disk('public')->exists($this->file_path)) {
                $deleted = Storage::disk('public')->delete($this->file_path);
                if ($deleted) {
                    Log::info("Deleted submission file: {$this->file_path}");
                    $this->clearFileCache();
                }
                return $deleted;
            }
            return true;
        } catch (\Exception $e) {
            Log::error("Failed to delete submission file: {$e->getMessage()}");
            return false;
        }
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    public function milestone(): BelongsTo
    {
        return $this->belongsTo(Milestone::class, 'milestone_id');
    }

    public function feedbackBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'feedback_by');
    }

    public function isProposal(): bool
    {
        return $this->checkMilestoneKeywords(self::PROPOSAL_KEYWORDS);
    }

    public function isFinalProject(): bool
    {
        return $this->checkMilestoneKeywords(self::FINAL_PROJECT_KEYWORDS);
    }

    public function getFileSizeMB(): string
    {
        if (!$this->file_path) {
            return '0.00';
        }

        $cacheKey = "file_size_{$this->id}";
        
        return $this->cachedAttributes[$cacheKey] ??= Cache::remember($cacheKey, self::CACHE_TTL, function () {
            try {
                foreach (['public', 'local'] as $disk) {
                    if (Storage::disk($disk)->exists($this->file_path)) {
                        $sizeInBytes = Storage::disk($disk)->size($this->file_path);
                        return number_format($sizeInBytes / 1024 / 1024, 2);
                    }
                }
                return '0.00';
            } catch (\Exception $e) {
                Log::warning("Cannot get file size for submission {$this->id}: {$e->getMessage()}");
                return '0.00';
            }
        });
    }
    
    public function hasValidFile(): bool
    {
        if (!$this->file_path) {
            return false;
        }

        $cacheKey = "file_exists_{$this->id}";
        
        return $this->cachedAttributes[$cacheKey] ??= Cache::remember($cacheKey, self::CACHE_TTL, function () {
            return Storage::disk('public')->exists($this->file_path) || 
                   Storage::disk('local')->exists($this->file_path);
        });
    }
    
    public function getFileExtension(): string
    {
        if (!$this->file_path) {
            return '';
        }
        
        $cacheKey = "file_extension_{$this->id}";
        
        return $this->cachedAttributes[$cacheKey] ??= strtolower(
            pathinfo($this->file_path, PATHINFO_EXTENSION)
        );
    }
    
    public function getFileIcon(): string
    {
        $extension = $this->getFileExtension();
        return self::FILE_ICONS[$extension] ?? self::DEFAULT_FILE_ICON;
    }

    public function getOriginalFileName(): string
    {
        return $this->file_path ? basename($this->file_path) : 'Unknown';
    }

    // Helper methods
    protected function checkMilestoneKeywords(array $keywords): bool
    {
        if (!$this->milestone) {
            return false;
        }

        $milestoneName = strtolower($this->milestone->name);
        
        foreach ($keywords as $keyword) {
            if (str_contains($milestoneName, strtolower($keyword))) {
                return true;
            }
        }
        
        return false;
    }

    protected function updateProjectStatusSafely(): void
    {
        try {
            $this->project?->updateStatusBasedOnSubmissions();
        } catch (\Exception $e) {
            Log::error("Failed to update project status for submission {$this->id}: {$e->getMessage()}");
        }
    }

    protected function clearFileCache(): void
    {
        $this->cachedAttributes = [];
        
        $cacheKeys = [
            "file_size_{$this->id}",
            "file_exists_{$this->id}",
            "file_extension_{$this->id}",
        ];
        
        foreach ($cacheKeys as $key) {
            Cache::forget($key);
        }
    }

    // Scopes
    public function scopeWithValidFile($query)
    {
        return $query->whereNotNull('file_path');
    }
    
    public function scopeGraded($query)
    {
        return $query->whereNotNull('grade');
    }
    
    public function scopeForMilestone($query, $milestoneName)
    {
        return $query->whereHas('milestone', fn($q) => $q->where('name', $milestoneName));
    }
    
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('submitted_at', '>=', now()->subDays($days));
    }
}