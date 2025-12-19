<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentBatch extends Model
{
    // TẮT TIMESTAMPS TỰ ĐỘNG
    public $timestamps = false;

    protected $fillable = [
        'student_id',
        'batch_id',
        'registered_at',
    ];

    protected $casts = [
        'registered_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    /**
     * Quan hệ n-1 với student
     */
    public function student()
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    /**
     * Quan hệ n-1 với batch
     */
    public function batch()
    {
        return $this->belongsTo(Batch::class, 'batch_id');
    }

    /**
     * Bootstrap the model and its traits.
     */
    protected static function booted()
    {
        // 1. AFTER CREATED: Create Aspiration & Project for this batch
        static::created(function ($studentBatch) {
            $user = $studentBatch->student;
            $batch = $studentBatch->batch;

            if (! $user || ! $batch) {
                return;
            }

            // Ensure Aspiration exists (Draft)
            \App\Models\Aspiration::firstOrCreate(
                ['user_id' => $user->id, 'batch_id' => $batch->id],
                [
                    'lecturer_id_1' => null,
                    'lecturer_id_2' => null,
                    'note' => null,
                    'status' => 'draft',
                ]
            );

            // Ensure Project exists (Draft)
            \App\Models\Project::firstOrCreate(
                ['student_id' => $user->id, 'batch_id' => $batch->id],
                [
                    'supervisor_id1' => null,
                    'supervisor_id2' => null,
                    'title' => 'Chưa đặt tên đề tài',
                    'description' => 'Chưa có mô tả',
                    'status' => 'draft',
                    'code' => \App\Models\Project::generateCode($batch, $user),
                    'is_public' => false,
                ]
            );
        });

        // 2. AFTER DELETED: Cleanup this batch's data
        static::deleted(function ($studentBatch) {
            // Delete Aspiration for this batch
            \App\Models\Aspiration::where('user_id', $studentBatch->student_id)
                ->where('batch_id', $studentBatch->batch_id)
                ->delete();

            // Delete Project for this batch
            \App\Models\Project::where('student_id', $studentBatch->student_id)
                ->where('batch_id', $studentBatch->batch_id)
                ->delete();
        });
    }
}
