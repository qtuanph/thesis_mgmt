<?php

namespace App\Http\Controllers\Web\Student;

use App\Constants\MilestoneName;
use App\Http\Controllers\Controller;
use App\Models\Milestone;
use App\Models\Notification;
use App\Models\Submission;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class SubmissionController extends Controller
{
    /**
     * Display student's submissions - FILTERING BY TYPE
     */
    public function index(Request $request)
    {
        return redirect()->route('student.project');
    }

    /**
     * Show form for creating new submission
     */
    public function create($milestoneId)
    {
        return redirect()->route('student.project');
    }

    /**
     * Store new submission
     */
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:pdf,doc,docx|max:10240', // 10MB
            'milestone_id' => 'required|exists:milestones,id',
        ], [
            'file.required' => 'Vui lòng chọn file để nộp',
            'file.mimes' => 'File phải có định dạng: PDF, DOC, DOCX',
            'file.max' => 'Kích thước file không được vượt quá 10MB',
            'milestone_id.required' => 'Vui lòng chọn giai đoạn',
            'milestone_id.exists' => 'Giai đoạn không hợp lệ',
        ]);

        $user = Auth::user();
        $project = $user->projects;

        if (! $project) {
            return back()->with('error', 'Bạn chưa có đồ án.');
        }

        // Check if supervisor is assigned
        if (! $project->supervisor1) {
            return back()->with('error', 'Chưa có giảng viên hướng dẫn. Bạn không thể nộp bài.');
        }

        $milestone = Milestone::findOrFail($request->milestone_id);

        if ($milestone->batch_id !== $project->batch_id) {
            return back()->withErrors(['error' => 'Giai đoạn không hợp lệ.']);
        }

        // Check timeline access
        if (! $milestone->isActive()) {
            $start = Carbon::parse($milestone->start_date)->format('d/m/Y');
            $end = Carbon::parse($milestone->end_date)->format('d/m/Y');

            return back()->withErrors(['error' => "❌ Không thể nộp bài! Thời gian nộp {$milestone->name} là từ {$start} đến {$end}"]);
        }

        // Check existing submission
        if ($project->submissions()->where('milestone_id', $milestone->id)->exists()) {
            return back()->withErrors(['error' => 'Bạn đã nộp bài cho giai đoạn này. Vui lòng xóa bài cũ nếu muốn nộp lại.']);
        }

        try {
            // Processing File
            $file = $request->file('file');
            $originalExtension = $file->getClientOriginalExtension();

            $documentType = 'tài liệu'; // Default

            // Standardize Filename: [StudentCode]_[Milestone]_[Timestamp]
            $safeMilestoneName = \Illuminate\Support\Str::slug($milestone->name);
            $standardFileName = "{$user->username}_{$safeMilestoneName}.".$originalExtension;

            $filePath = $file->storeAs('submissions/'.$project->code, $standardFileName);

            // Create submission
            $submission = Submission::create([
                'project_id' => $project->id,
                'milestone_id' => $milestone->id,
                'file_path' => $filePath,
                'submitted_at' => now(),
            ]);

            // Notify supervisors... (Remaining code)

            // Create notification for supervisors
            $supervisors = collect([$project->supervisor1, $project->supervisor2])->filter();
            foreach ($supervisors as $supervisor) {
                Notification::create([
                    'user_id' => $supervisor->id,
                    'title' => 'Sinh viên vừa nộp bài mới',
                    'message' => "Sinh viên {$user->username} đã nộp {$documentType} cho milestone: {$milestone->name}. Hãy kiểm tra và phản hồi kịp thời.",
                    'type' => 'info',
                    'related_id' => $submission->id,
                    'related_type' => 'submission',
                    'is_read' => false,
                ]);
            }

            return redirect()->route('student.project')
                ->with('success', "Nộp {$documentType} thành công cho: {$milestone->name}!");

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi nộp bài: '.$e->getMessage()])->withInput();
        }
    }

    /**
     * Display specific submission
     */
    public function show($id)
    {
        $user = Auth::user();

        $submission = Submission::with(['milestone', 'project'])
            ->whereHas('project', function ($q) use ($user) {
                $q->where('student_id', $user->id);
            })
            ->findOrFail($id);

        return redirect()->route('student.project')
            ->with('open_feedback', $submission->id);
    }

    /**
     * Download submission file
     */
    public function download($id)
    {
        $user = Auth::user();

        $submission = Submission::whereHas('project', function ($q) use ($user) {
            $q->where('student_id', $user->id);
        })
            ->findOrFail($id);

        if (! Storage::disk('local')->exists($submission->file_path)) {
            return back()->withErrors(['error' => 'File không tồn tại.']);
        }

        // Download với tên gốc để user-friendly
        $downloadName = $submission->original_file_name ?? basename($submission->file_path);

        $fullPath = Storage::disk('local')->path($submission->file_path);

        return response()->download($fullPath, $downloadName);
    }

    /**
     * Delete submission (if allowed)
     */
    public function destroy($id)
    {
        $user = Auth::user();

        $submission = Submission::whereHas('project', function ($q) use ($user) {
            $q->where('student_id', $user->id);
        })
            ->findOrFail($id);

        // Check if submission can be deleted (before grading)
        if ($submission->feedback !== null) {
            return back()->withErrors(['error' => 'Không thể xóa bài đã có feedback.']);
        }

        // Check if still within deadline
        if ($submission->milestone->hasEnded()) {
            return back()->withErrors(['error' => 'Không thể xóa bài sau deadline.']);
        }

        try {
            // Delete file
            if (Storage::disk('local')->exists($submission->file_path)) {
                Storage::disk('local')->delete($submission->file_path);
            }

            $submission->delete();

            return redirect()->route('student.project')
                ->with('success', 'Xóa bài nộp thành công.');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi xóa bài: '.$e->getMessage()]);
        }
    }

    /**
     * Get milestone names by submission type
     */
    private function getMilestoneNamesByType($type)
    {
        switch ($type) {
            case 'proposal':
                return [MilestoneName::PROPOSAL_SUBMISSION];
            case 'progress':
                return ['Nộp báo cáo tiến độ'];
            case 'final':
                return [MilestoneName::THESIS_SUBMISSION];
            default:
                return [MilestoneName::PROPOSAL_SUBMISSION, 'Nộp báo cáo tiến độ', MilestoneName::THESIS_SUBMISSION];
        }
    }

    /**
     * Xác định loại tài liệu từ tên milestone
     */
    private function getDocumentTypeFromMilestone($milestoneName)
    {
        $milestoneName = strtolower($milestoneName);

        if (strpos($milestoneName, 'đề cương') !== false) {
            return 'De_Cuong';
        } elseif (strpos($milestoneName, 'báo cáo tiến độ') !== false) {
            return 'Bao_Cao_Tien_Do';
        } elseif (strpos($milestoneName, 'đồ án cuối cùng') !== false) {
            return 'Do_An_Cuoi_Cung';
        } else {
            // Fallback cho các milestone khác
            return 'Tai_Lieu_Khac';
        }
    }
}
