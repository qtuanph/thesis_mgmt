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
     * Show submission details
     */
    public function show($id)
    {
        $submission = Submission::with(['project.student', 'project.batch', 'milestone'])->findOrFail($id);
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
            
            return redirect()->route('admin.reports.submissions')
                           ->with('success', 'Xóa bài nộp thành công.');
                           
        } catch (\Exception $e) {
            return back()->with('error', 'Lỗi xóa: ' . $e->getMessage());
        }
    }



    // Standard RESTful methods
    public function create() { abort(403, 'Admin không thể tạo submission.'); }
    public function store(Request $request) { abort(403, 'Admin không thể tạo submission.'); }
    public function edit($id) { return redirect()->route('admin.submissions.show', $id); }
    public function update(Request $request, $id) { return $this->updateFeedback($request, $id); }
}