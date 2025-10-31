<?php

namespace App\Http\Controllers\Web\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\Submission;
use App\Models\Milestone;
use App\Models\Notification;
use Carbon\Carbon;

class SubmissionController extends Controller
{
    /**
     * Display student's submissions - FILTERING BY TYPE
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        if (!$user->projects) {
            return redirect()->route('student.register.index')
                           ->with('info', 'Bạn chưa có dự án. Hãy đăng ký để bắt đầu nộp bài.');
        }

        $project = $user->projects;
        
        // Load project with milestones and submissions
        $project->load(['batch.milestones', 'submissions.milestone']);
        
        $query = $project->submissions();
        
        // Filter by submission type if provided
        $submissionType = $request->get('type'); // proposal, progress, final
        if ($submissionType) {
            $milestoneNames = $this->getMilestoneNamesByType($submissionType);
            $query->whereHas('milestone', function($q) use ($milestoneNames) {
                $q->whereIn('name', $milestoneNames);
            });
        }
        
        $submissions = $query->with('milestone')->orderBy('submitted_at', 'desc')->get();
        
        // Get available milestones for new submissions
        $availableMilestones = $project->batch->milestones()
                                            ->whereIn('name', [
                                                'Nộp đề cương',
                                                'Nộp báo cáo tiến độ',
                                                'Nộp đồ án cuối cùng'
                                            ])
                                            ->where('end_date', '>=', now())
                                            ->orderBy('start_date', 'asc')
                                            ->get();
        
        // Calculate stats - SỬA ĐÚNG FIELD THEO DATABASE SCHEMA
        $stats = [
            'total_submissions' => $submissions->count(),
            'with_feedback' => $submissions->whereNotNull('feedback')->count(),
            'no_feedback' => $submissions->whereNull('feedback')->count(),
            'project_grade' => $project->final_grade ?? null,
        ];
        
        return view('student.submissions.index', compact(
            'user', 'project', 'submissions', 'availableMilestones', 'stats', 'submissionType'
        ));
    }

    /**
     * Show form for creating new submission
     */
    public function create($milestoneId)
    {
        $user = Auth::user();
        
        if (!$user->projects) {
            return redirect()->route('student.register.index')
                           ->with('error', 'Bạn chưa có dự án.');
        }

        $project = $user->projects;
        $milestone = Milestone::where('batch_id', $project->batch_id)->findOrFail($milestoneId);
        
        // Kiểm tra thời gian milestone
        if ($milestone->notStarted()) {
            return redirect()->route('student.submissions.index')
                           ->with('error', "⏳ Chưa đến thời gian nộp bài. {$milestone->name} sẽ bắt đầu sau {$milestone->daysUntilStart()} ngày (từ " . Carbon::parse($milestone->start_date)->format('d/m/Y') . ")");
        }
        
        if ($milestone->hasEnded()) {
            return redirect()->route('student.submissions.index')
                           ->with('error', "❌ Đã quá hạn nộp bài cho: {$milestone->name} (hạn chót: " . Carbon::parse($milestone->end_date)->format('d/m/Y') . ")");
        }
        
        // Check if already submitted
        $existingSubmission = $project->submissions()
                                    ->where('milestone_id', $milestone->id)
                                    ->first();
        
        if ($existingSubmission) {
            return redirect()->route('student.submissions.show', $existingSubmission->id)
                           ->with('info', '✅ Bạn đã nộp bài cho milestone này rồi. Có thể xem lại hoặc nộp lại nếu cần.');
        }
        
        $daysRemaining = $milestone->daysRemaining();
        
        return view('student.submissions.create', compact('user', 'project', 'milestone', 'existingSubmission', 'daysRemaining'));
    }

    /**
     * Store new submission
     */
    public function store(Request $request, $milestoneId)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'file' => 'required|file|mimes:pdf,doc,docx,zip,rar|max:10240', // 10MB max
        ], [
            'file.required' => 'Vui lòng chọn file để nộp',
            'file.mimes' => 'File phải có định dạng: PDF, DOC, DOCX, ZIP, RAR',
            'file.max' => 'Kích thước file không được vượt quá 10MB',
        ]);

        $user = Auth::user();
        $project = $user->projects;
        
        if (!$project) {
            return back()->withErrors(['error' => 'Bạn chưa có dự án.']);
        }

        $milestone = Milestone::where('batch_id', $project->batch_id)->findOrFail($milestoneId);
        
        // Kiểm tra thời gian milestone
        if (!$milestone->isActive()) {
            $start = Carbon::parse($milestone->start_date)->format('d/m/Y');
            $end = Carbon::parse($milestone->end_date)->format('d/m/Y');
            return back()->withErrors(['error' => "❌ Không thể nộp bài! Thời gian nộp {$milestone->name} là từ {$start} đến {$end}"]);
        }
        
        // Check existing submission
        if ($project->submissions()->where('milestone_id', $milestone->id)->exists()) {
            return back()->withErrors(['error' => 'Bạn đã nộp bài cho milestone này rồi.']);
        }

        try {
            // Store file với tên chuẩn: username_batchcode_loaitailieu
            $file = $request->file('file');
            $originalExtension = $file->getClientOriginalExtension();
            
            // Xác định loại tài liệu dựa trên milestone name
            $documentType = $this->getDocumentTypeFromMilestone($milestone->name);
            
            // Tạo tên file chuẩn: username_batchcode_loaitailieu.extension
            $standardFileName = "{$user->username}_{$project->batch->code}_{$documentType}.{$originalExtension}";
            
            // Store file với tên chuẩn
            $filePath = $file->storeAs('submissions/' . $project->code, $standardFileName, 'local');
            
            // Create submission - Lưu path đầy đủ bao gồm cả 'private/' prefix
            $submission = Submission::create([
                'project_id' => $project->id,
                'milestone_id' => $milestone->id,
                'file_path' => 'private/' . $filePath, // Thêm 'private/' vì local disk root = storage/app/private
                'submitted_at' => now()
            ]);
            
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
                    'is_read' => false
                ]);
            }
            
            return redirect()->route('student.submissions.index')
                           ->with('success', "Nộp {$documentType} thành công cho: {$milestone->name}!");
                           
        } catch (\Exception $e) {
            Log::error("Error creating submission: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi nộp bài: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display specific submission
     */
    public function show($id)
    {
        $user = Auth::user();

        $submission = Submission::with(['milestone', 'project'])
                               ->whereHas('project', function($q) use ($user) {
                                   $q->where('student_id', $user->id);
                               })
                               ->findOrFail($id);
        
        return view('student.submissions.show', compact('user', 'submission'));
    }

    /**
     * Download submission file
     */
    public function download($id)
    {
        $user = Auth::user();
        
        $submission = Submission::whereHas('project', function($q) use ($user) {
                                    $q->where('student_id', $user->id);
                                })
                                ->findOrFail($id);
        
        if (!Storage::disk('local')->exists($submission->file_path)) {
            return back()->withErrors(['error' => 'File không tồn tại.']);
        }
        
        // Download với tên gốc để user-friendly
        $downloadName = $submission->original_file_name ?? basename($submission->file_path);
        
        return Storage::disk('local')->download($submission->file_path, $downloadName);
    }

    /**
     * Delete submission (if allowed)
     */
    public function destroy($id)
    {
        $user = Auth::user();
        
        $submission = Submission::whereHas('project', function($q) use ($user) {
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
            
            return redirect()->route('student.submissions.index')
                           ->with('success', 'Xóa bài nộp thành công.');
                           
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi xóa bài: ' . $e->getMessage()]);
        }
    }

    /**
     * Get milestone names by submission type
     */
    private function getMilestoneNamesByType($type)
    {
        switch ($type) {
            case 'proposal':
                return ['Nộp đề cương'];
            case 'progress':
                return ['Nộp báo cáo tiến độ'];
            case 'final':
                return ['Nộp đồ án cuối cùng'];
            default:
                return ['Nộp đề cương', 'Nộp báo cáo tiến độ', 'Nộp đồ án cuối cùng'];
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