<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Submission;
use App\Models\Project;
use App\Models\Batch; // Thêm import cho Batch
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class SubmissionController extends Controller
{
    /**
     * Hiển thị tất cả submissions với filtering và thống kê chính xác
     */
    public function index(Request $request)
    {
        $query = Submission::with(['project.student', 'project.supervisor1', 'milestone']);
        
        // Filter by feedback status
        if ($request->filled('status')) {
            if ($request->status === 'feedback') {
                $query->whereNotNull('feedback');
            } elseif ($request->status === 'no_feedback') {
                $query->whereNull('feedback');
            }
        }
        
        // Filter by batch
        if ($request->filled('batch_id')) {
            $query->whereHas('project', function($q) use ($request) {
                $q->where('batch_id', $request->batch_id);
            });
        }
        
        // Filter by milestone type
        if ($request->filled('milestone_type')) {
            $milestoneNames = $this->getMilestoneNamesByType($request->milestone_type);
            $query->whereHas('milestone', function($q) use ($milestoneNames) {
                $q->whereIn('name', $milestoneNames);
            });
        }
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('project.student', function($q2) use ($search) {
                    $q2->where('username', 'LIKE', "%{$search}%")
                       ->orWhere('display_name', 'LIKE', "%{$search}%");
                });
            });
        }
        
        // Sử dụng một câu truy vấn duy nhất để lấy tất cả các số liệu, giúp tăng hiệu năng.
        $statsQuery = clone $query;
        $statsResult = $statsQuery->selectRaw("
                count(*) as total,
                count(case when feedback is not null then 1 end) as with_feedback,
                count(case when feedback is null then 1 end) as no_feedback
            ")->first();

        $stats = [
            'total'           => $statsResult->total,
            'with_feedback'   => $statsResult->with_feedback,
            'no_feedback'     => $statsResult->no_feedback,
            'graded_projects' => Project::whereNotNull('final_grade')->count(), // Con số này là tổng quan, không phụ thuộc bộ lọc
        ];
        
        // Phân trang kết quả cuối cùng
        $submissions = $query->orderBy('submitted_at', 'desc')->paginate(15);
        
        $batches = Batch::with('semester')
                           ->orderBy('start_date', 'desc')
                           ->get();
        
        $milestoneTypes = [
            'proposal' => 'Đề cương',
            'progress' => 'Báo cáo tiến độ', 
            'final'    => 'Đồ án cuối cùng'
        ];
        
        return view('admin.submissions.index', compact('submissions', 'stats', 'batches', 'milestoneTypes'));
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
     * Download file submission
     */
    public function download($id)
    {
        $submission = Submission::findOrFail($id);
        
        // Bỏ 'private/' prefix vì local disk root = storage/app/private
        $checkPath = str_replace('private/', '', $submission->file_path);
        
        if (!Storage::disk('local')->exists($checkPath)) {
            return back()->with('error', 'File không tồn tại trên server.');
        }
        
        // Sử dụng response()->download() với full path
        $fullPath = storage_path('app/private/' . $checkPath);
        $fileName = basename($submission->file_path);
        
        return response()->download($fullPath, $fileName);
    }

    /**
     * Xem file submission trực tiếp trên trình duyệt (inline)
     */
    public function view($id)
    {
        $submission = Submission::findOrFail($id);

        $checkPath = str_replace('private/', '', $submission->file_path);
        if (!Storage::disk('local')->exists($checkPath)) {
            return back()->with('error', 'File không tồn tại trên server.');
        }

        $fullPath = storage_path('app/private/' . $checkPath);
        $mime = mime_content_type($fullPath) ?: 'application/octet-stream';

        // Trả về inline để trình duyệt hiển thị nếu hỗ trợ
        return response()->file($fullPath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . basename($submission->file_path) . '"'
        ]);
    }

    /**
     * Cập nhật feedback
     */
    public function updateFeedback(Request $request, $id)
    {
        $request->validate([
            'feedback' => 'nullable|string|max:2000'
        ]);

        $submission = Submission::findOrFail($id);
        
        try {
            // Cập nhật feedback text và metadata
            $submission->update([
                'feedback' => $request->input('feedback'),
                'feedback_by' => Auth::id(),
                'feedback_at' => now()
            ]);

            if ($request->filled('feedback')) {
                // Thông báo cho sinh viên
                \App\Models\Notification::create([
                    'user_id' => $submission->project->student_id,
                    'title' => 'Bài nộp đã có phản hồi',
                    'message' => "Bài nộp cho '{$submission->milestone->name}' đã được admin phản hồi. Hãy kiểm tra ngay!",
                    'type' => 'info',
                    'related_id' => $submission->id,
                    'related_type' => 'submission'
                ]);

                // Thông báo cho giảng viên hướng dẫn
                $supervisors = collect([$submission->project->supervisor1, $submission->project->supervisor2])->filter();
                
                // TỐI ƯU HÓA: Tách logic lấy tên sinh viên ra một biến để code an toàn và dễ đọc hơn
                $studentName = $submission->project->student->display_name ?? $submission->project->student->username;

                foreach ($supervisors as $supervisor) {
                    \App\Models\Notification::create([
                        'user_id' => $supervisor->id,
                        'title' => 'Admin đã phản hồi bài nộp',
                        'message' => "Admin đã phản hồi bài nộp '{$submission->milestone->name}' của sinh viên {$studentName}",
                        'type' => 'info',
                        'related_id' => $submission->id,
                        'related_type' => 'submission'
                    ]);
                }
            }

            return redirect()->route('admin.submissions.show', $id)
                           ->with('success', 'Cập nhật feedback thành công!');
                           
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi cập nhật: ' . $e->getMessage());
        }
    }

    /**
     * Xóa submission
     */
    public function destroy($id)
    {
        $submission = Submission::findOrFail($id);
        
        try {
            if (Storage::disk('local')->exists($submission->file_path)) {
                Storage::disk('local')->delete($submission->file_path);
            }
            
            $submission->delete();
            
            return redirect()->route('admin.submissions.index')
                           ->with('success', 'Xóa bài nộp thành công.');
                           
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi xóa: ' . $e->getMessage());
        }
    }

    /**
     * Get milestone names by type
     */
    private function getMilestoneNamesByType($type)
    {
        return match ($type) {
            'proposal' => ['Nộp đề cương'],
            'progress' => ['Nộp báo cáo tiến độ'],
            'final' => ['Nộp đồ án cuối cùng'],
            default => ['Nộp đề cương', 'Nộp báo cáo tiến độ', 'Nộp đồ án cuối cùng'],
        };
    }

    // Standard RESTful methods
    public function create() { abort(403, 'Admin không thể tạo submission.'); }
    public function store(Request $request) { abort(403, 'Admin không thể tạo submission.'); }
    public function edit($id) { return redirect()->route('admin.submissions.show', $id); }
    public function update(Request $request, $id) { return $this->updateFeedback($request, $id); }
}