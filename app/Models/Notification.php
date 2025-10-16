<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    // TẮT TIMESTAMPS TỰ ĐỘNG
    public $timestamps = false;
    
    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',
        'related_id',
        'related_type',
        'is_read'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'created_at' => 'datetime'
    ];

    /**
     * Quan hệ n-1 với user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Check if notification is read
     */
    public function isRead(): bool
    {
        return $this->is_read;
    }

    /**
     * Mark notification as read
     */
    public function markAsRead(): void
    {
        $this->update(['is_read' => true]);
    }

    /**
     * Get type badge class for UI
     */
    public function getTypeBadgeClass(): string
    {
        return match($this->type) {
            'info' => 'bg-info',
            'warning' => 'bg-warning',
            'success' => 'bg-success',
            'danger' => 'bg-danger',
            default => 'bg-secondary'
        };
    }

    /**
     * Get type icon for UI
     */
    public function getTypeIcon(): string
    {
        return match($this->type) {
            'info' => 'bi-info-circle',
            'warning' => 'bi-exclamation-triangle',
            'success' => 'bi-check-circle',
            'danger' => 'bi-x-circle',
            default => 'bi-bell'
        };
    }

    /**
     * Get related object if exists
     */
    public function getRelatedObject()
    {
        if (!$this->related_id || !$this->related_type) {
            return null;
        }

        return match($this->related_type) {
            'project' => Project::find($this->related_id),
            'submission' => Submission::find($this->related_id),
            'change_request' => ChangeRequest::find($this->related_id),
            'support_request' => SupportRequest::find($this->related_id),
            default => null
        };
    }

    /**
     * Scope for unread notifications
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope for notifications by type
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * CONSTANTS cho notification types - CHUẨN HÓA
     */
    const TYPE_INFO = 'info';
    const TYPE_SUCCESS = 'success';
    const TYPE_WARNING = 'warning';
    const TYPE_ERROR = 'error';
    const TYPE_SYSTEM = 'system';

    /**
     * Get all valid notification types
     */
    public static function getValidTypes()
    {
        return [
            self::TYPE_INFO => 'Thông tin',
            self::TYPE_SUCCESS => 'Thành công',
            self::TYPE_WARNING => 'Cảnh báo',
            self::TYPE_ERROR => 'Lỗi',
            self::TYPE_SYSTEM => 'Hệ thống'
        ];
    }
}