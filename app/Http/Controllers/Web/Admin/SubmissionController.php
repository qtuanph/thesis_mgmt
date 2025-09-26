<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Submission;
use App\Models\Project;
use App\Models\Batch;
use App\Models\Milestone;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    /**
     * Hiển thị tất cả submissions với filtering
     */
    public function index(Request $request)
    {
        $query = Submission::with(['project.student', 'project.supervisor1', 'project.supervisor2', 'milestone', 'project.batch']);
        
        // Filter by batch
        if ($request->has('batch_id') && $request->batch_id) {
            $query->whereHas('project', function($q) use ($request) {
                $q->where('batch_id', $request->batch_id);
            });
        }
        
        // Filter by milestone type
        if ($request->has('milestone_type') && $request->milestone_type) {
            $query->whereHas('milestone', function($q) use ($request) {
                $q->where('name', 'LIKE', '%' . $request->milestone_type . '%');
            });
        }
        
        // Filter by status
        if ($request->has('status') && $request->status) {
            if ($request->status === 'graded') {
                // Submissions có feedback (vì grade nằm ở project table)
                $query->whereNotNull('feedback');
            } elseif ($request->status === 'ungraded') {
                // Submissions chưa có feedback
                $query->whereNull('feedback');
            } elseif ($request->status === 'has_feedback') {
                $query->whereNotNull('feedback');
            } elseif ($request->status === 'no_feedback') {
                $query->whereNull('feedback');
            }
        }
        
        // Search by student name or project title
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('project', function($q2) use ($search) {
                    $q2->where('title', 'LIKE', "%{$search}%")
                       ->orWhere('code', 'LIKE', "%{$search}%")
                       ->orWhereHas('student', function($q3) use ($search) {
                           $q3->where('display_name', 'LIKE', "%{$search}%")
                              ->orWhere('username', 'LIKE', "%{$search}%");
                       });
                });
            });
        }
        
        $submissions = $query->orderBy('submitted_at', 'desc')->paginate(15);
        
        // Get filter options
        $batches = Batch::with('semester')->orderBy('start_date', 'desc')->get();
        $milestoneTypes = [
            'đề cương' => 'Đề cương',
            'báo cáo tiến độ' => 'Báo cáo tiến độ', 
            'đồ án cuối cùng' => 'Đồ án cuối cùng'
        ];
        
        // Statistics - SỬA ĐỂ PHẢN ÁNH DATABASE THẬT
        $stats = [
            'total' => Submission::count(),
            'graded' => Submission::whereNotNull('feedback')->count(), // Có feedback thay vì có grade
            'ungraded' => Submission::whereNull('feedback')->count(),
            'has_feedback' => Submission::whereNotNull('feedback')->count(),
            'pending_review' => Submission::whereNull('feedback')->count()
        ];
        
        return view('admin.submissions.index', compact('submissions', 'batches', 'milestoneTypes', 'stats'));
    }

    /**
     * Xem chi tiết submission
     */
    public function show($id)
    {
        $submission = Submission::with([
            'project.student',
            'project.supervisor1', 
            'project.supervisor2',
            'project.batch.semester',
            'milestone'
        ])->findOrFail($id);
        
        return view('admin.submissions.show', compact('submission'));
    }

    /**
     * Cập nhật feedback - BỎ ADMIN_NOTES & GRADE
     */
    public function updateFeedback(Request $request, $id)
    {
        $request->validate([
            'feedback' => 'nullable|string'
        ]);

        $submission = Submission::findOrFail($id);
        
        $submission->update([
            'feedback' => $request->feedback,
            'feedback_by' => auth()->id(),
            'feedback_at' => now()
        ]);

        // Tạo notification cho sinh viên
        if ($request->feedback) {
            \App\Models\Notification::create([
                'user_id' => $submission->project->student_id,
                'title' => 'Có phản hồi mới cho bài nộp',
                'message' => "Admin đã đánh giá bài nộp '{$submission->milestone->name}' của bạn. Vui lòng kiểm tra.",
                'type' => 'info',
                'related_id' => $submission->id,
                'related_type' => 'submission',
                'is_read' => false
            ]);
        }

        return redirect()->route('admin.submissions.show', $id)
                        ->with('success', 'Cập nhật feedback thành công!');
    }

    /**
     * Download file submission - SỬA LẠI ĐỂ LẤY ĐÚNG FILE
     */
    public function download($id)
    {
        $submission = Submission::findOrFail($id);
        
        // Kiểm tra file path tồn tại
        if (!$submission->file_path) {
            return back()->withErrors(['error' => 'File path không tồn tại trong database']);
        }

        // Kiểm tra file tồn tại trong storage/app (KHÔNG PHẢI storage/app/public)
        if (!Storage::disk('local')->exists($submission->file_path)) {
            return back()->withErrors(['error' => "File không tồn tại: {$submission->file_path}"]);
        }

        // Lấy tên file gốc hoặc tạo tên mới
        $originalName = $submission->original_filename ?? basename($submission->file_path);
        

        // DOWNLOAD từ storage/app
        return Storage::disk('local')->download($submission->file_path, $originalName);
    }

    /**
     * Bulk feedback - BỎ GRADE
     */
    public function bulkFeedback(Request $request)
    {
        $request->validate([
            'submission_ids' => 'required|array',
            'submission_ids.*' => 'exists:submissions,id',
            'bulk_feedback' => 'required|string'
        ]);

        $submissions = Submission::whereIn('id', $request->submission_ids)->get();
        
        foreach ($submissions as $submission) {
            $submission->update([
                'feedback' => $request->bulk_feedback,
                'feedback_by' => auth()->id(),
                'feedback_at' => now()
            ]);

            // Notification cho từng sinh viên
            \App\Models\Notification::create([
                'user_id' => $submission->project->student_id,
                'title' => 'Có phản hồi mới cho bài nộp',
                'message' => "Admin đã đánh giá bài nộp '{$submission->milestone->name}' của bạn.",
                'type' => 'info',
                'related_id' => $submission->id,
                'related_type' => 'submission',
                'is_read' => false
            ]);
        }

        return back()->with('success', "Đã cập nhật feedback cho {$submissions->count()} bài nộp!");
    }

    /**
     * Export submissions data
     */
    public function export(Request $request)
    {
        // TODO: Implement Excel export
        return back()->with('info', 'Chức năng export sẽ được triển khai sau.');
    }
}