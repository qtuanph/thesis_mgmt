<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class SupportMessage extends Model
{
    use HasFactory;

    // Bảng không có updated_at
    public $timestamps = false;

    protected $fillable = [
        'support_request_id',
        'sender_id',
        'sender_type',
        'message',
        'is_internal',
        'is_solution',
        'attachment_path',
        'attachment_name',
        'attachment_size',
        'created_at'
    ];

    protected $casts = [
        'is_internal'    => 'boolean',
        'is_solution'    => 'boolean',
        'attachment_size'=> 'integer',
        'created_at'     => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | Relationships
    |--------------------------------------------------------------------------
    */
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function supportRequest()
    {
        return $this->belongsTo(SupportRequest::class, 'support_request_id');
    }

    /*
    |--------------------------------------------------------------------------
    | Accessors
    |--------------------------------------------------------------------------
    */
    public function getSenderTypeDisplayAttribute()
    {
        return match($this->sender_type) {
            'student'  => 'Sinh viên',
            'lecturer' => 'Giảng viên',
            'admin'    => 'Quản trị viên',
            default    => ucfirst($this->sender_type),
        };
    }

    public function getHasAttachmentAttribute()
    {
        return !empty($this->attachment_path);
    }

    public function getFormattedFileSizeAttribute()
    {
        if (!$this->attachment_size) return '';

        $bytes = $this->attachment_size;
        $units = ['B', 'KB', 'MB', 'GB'];

        for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
            $bytes /= 1024;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }

    /*
    |--------------------------------------------------------------------------
    | Scopes
    |--------------------------------------------------------------------------
    */
    public function scopePublic($query)
    {
        return $query->where('is_internal', false);
    }

    public function scopeInternal($query)
    {
        return $query->where('is_internal', true);
    }

    public function scopeSolutions($query)
    {
        return $query->where('is_solution', true);
    }

    public function scopeBySenderType($query, $type)
    {
        return $query->where('sender_type', $type);
    }

    /*
    |--------------------------------------------------------------------------
    | Boot events
    |--------------------------------------------------------------------------
    */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($message) {
            // Auto set created_at nếu chưa có
            if (!$message->created_at) {
                $message->created_at = now();
            }

            // Auto detect sender_type nếu chưa set
            if (!$message->sender_type && $message->sender_id) {
                $user = User::find($message->sender_id);
                if ($user) {
                    $message->sender_type = $user->roles()->first()?->name ?? 'student';
                }
            }

            Log::info('Creating SupportMessage:', [
                'support_request_id' => $message->support_request_id,
                'sender_id'          => $message->sender_id,
                'sender_type'        => $message->sender_type,
                'is_internal'        => $message->is_internal,
                'is_solution'        => $message->is_solution,
            ]);
        });
    }
}
