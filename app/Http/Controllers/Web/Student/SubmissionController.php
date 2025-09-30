<?php

namespace App\Http\Controllers\Web\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\Milestone;
use App\Models\Submission;

class SubmissionController extends Controller
{
    /**
     * Display submissions by type
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $project = $user->projects;
        
        if (!$project) {
            return redirect()->route('student.dashboard')
                            ->with('warning', 'Bạn chưa có dự án nào. Hãy đăng ký đợt đồ án để bắt đầu.');
        }

        $type = $request->get('type');
        
        // Map submission types to milestone names
        $milestoneNames = [
            'proposal' => 'Nộp đề cương',
            'progress' => 'Nộp báo cáo tiến độ',
            'final' => 'Nộp đồ án cuối cùng'
        ];

        $milestoneName = $milestoneNames[$type] ?? null;
        
        if (!$milestoneName) {
            return redirect()->route('student.project')
                            ->with('error', 'Loại bài nộp không hợp lệ.');
        }

        // Find the milestone
        $milestone = $project->batch->milestones()
                           ->where('name', $milestoneName)
                           ->first();

        if (!$milestone) {
            return redirect()->route('student.project')
                            ->with('error', "Không tìm thấy milestone: {$milestoneName}");
        }

        // Check existing submission
        $existingSubmission = $project->submissions()
                                    ->where('milestone_id', $milestone->id)
                                    ->first();

        // Check if can submit
        $canSubmit = now()->between($milestone->start_date, $milestone->end_date);
        $isOverdue = now()->gt($milestone->end_date);

        return view('student.submissions.index', compact(
            'project', 'milestone', 'existingSubmission', 'canSubmit', 'isOverdue', 'type', 'user'
        ));
    }

    /**
     * Show create submission form
     */
    public function create(Request $request)
    {
        $user = Auth::user();
        $project = $user->projects;
        
        if (!$project) {
            return redirect()->route('student.dashboard')
                            ->with('error', 'Bạn chưa có dự án nào.');
        }

        $milestoneId = $request->get('milestone_id');
        $milestone = Milestone::findOrFail($milestoneId);

        // Verify milestone belongs to student's batch
        if ($milestone->batch_id !== $project->batch_id) {
            return redirect()->route('student.project')
                            ->with('error', 'Milestone không thuộc về dự án của bạn.');
        }

        // Check if already submitted
        $existingSubmission = $project->submissions()
                                    ->where('milestone_id', $milestone->id)
                                    ->first();

        if ($existingSubmission) {
            return redirect()->route('student.submissions.show', $existingSubmission->id)
                            ->with('info', 'Bạn đã nộp bài cho milestone này rồi.');
        }

        // Check if can submit (within timeline)
        if (!now()->between($milestone->start_date, $milestone->end_date)) {
            return redirect()->route('student.project')
                            ->with('error', 'Không trong thời gian nộp bài cho milestone này.');
        }

        return view('student.submissions.create', compact('milestone', 'project', 'user'));
    }

    /**
     * Store a newly created submission
     */
    public function store(Request $request)
    {
        $request->validate([
            'milestone_id' => 'required|exists:milestones,id',
            'submission_file' => 'required|file|mimes:pdf,doc,docx,zip|max:10240', // 10MB max
            'notes' => 'nullable|string|max:500'
        ], [
            'submission_file.required' => 'Vui lòng chọn file để nộp',
            'submission_file.mimes' => 'File phải là định dạng: PDF, DOC, DOCX, ZIP',
            'submission_file.max' => 'File không được vượt quá 10MB'
        ]);

        $user = Auth::user();
        $project = $user->projects;
        
        if (!$project) {
            return redirect()->route('student.dashboard')
                            ->with('error', 'Bạn chưa có dự án nào.');
        }
        
        $milestone = Milestone::where('id', $request->milestone_id)
                             ->where('batch_id', $project->batch_id)
                             ->firstOrFail();

        // Check if already submitted
        $existingSubmission = $project->submissions()
                                    ->where('milestone_id', $milestone->id)
                                    ->first();

        if ($existingSubmission) {
            return back()->withErrors(['error' => 'Bạn đã nộp bài cho milestone này rồi.']);
        }

        try {
            // Store file
            $file = $request->file('submission_file');
            $fileName = time() . '_' . $user->username . '_' . $file->getClientOriginalName();
            $filePath = $file->storeAs("submissions/{$project->code}", $fileName, 'local');

            // Create submission
            $submission = Submission::create([
                'project_id' => $project->id,
                'milestone_id' => $milestone->id,
                'file_path' => $filePath,
                'file_name' => $file->getClientOriginalName(),
                'file_size' => $file->getSize(),
                'notes' => $request->notes,
                'submitted_at' => now()
            ]);

            // Create notification for supervisors - FIX SYNTAX ERROR
            $supervisors = collect([$project->supervisor1, $project->supervisor2])->filter();
            
            foreach ($supervisors as $supervisor) {
                if ($supervisor) {
                    \App\Models\Notification::create([
                        'user_id' => $supervisor->id,
                        'title' => 'Sinh viên nộp bài mới',
                        'message' => "Sinh viên " . ($user->display_name ? $user->display_name : $user->username) . " đã nộp bài cho milestone '{$milestone->name}' trong dự án {$project->code}.",
                        'type' => 'info',
                        'related_id' => $submission->id,
                        'related_type' => 'submission',
                        'is_read' => false
                    ]);
                }
            }

            // Update project status if needed
            $this->updateProjectStatus($project);

            return redirect()->route('student.submissions.show', $submission->id)
                            ->with('success', "Nộp bài '{$milestone->name}' thành công!");

        } catch (\Exception $e) {
            Log::error("Error storing submission: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi nộp bài: ' . $e->getMessage()]);
        }
    }

    /**
     * Display the specified submission
     */
    public function show($id)
    {
        $user = Auth::user();
        $submission = Submission::with(['milestone', 'project'])
                               ->where('project_id', $user->projects->id ?? 0)
                               ->findOrFail($id);

        return view('student.submissions.show', compact('submission', 'user'));
    }

    /**
     * Download submission file
     */
    public function download($id)
    {
        $user = Auth::user();
        $submission = Submission::where('project_id', $user->projects->id ?? 0)
                               ->findOrFail($id);

        if (!Storage::disk('local')->exists($submission->file_path)) {
            return back()->with('error', 'File không tồn tại.');
        }

        return response()->download(Storage::path($submission->file_path), $submission->file_name);
    }

    /**
     * Update project status based on submissions
     */
    private function updateProjectStatus($project)
    {
        $requiredMilestones = ['Nộp đề cương', 'Nộp báo cáo tiến độ', 'Nộp đồ án cuối cùng'];
        $completedCount = 0;

        foreach ($requiredMilestones as $milestoneName) {
            if ($project->hasSubmissionFor($milestoneName)) {
                $completedCount++;
            }
        }

        // Update status based on completion
        if ($completedCount === 3 && $project->status !== 'completed') {
            $project->update(['status' => 'completed']);
            
            // Notify student
            \App\Models\Notification::create([
                'user_id' => $project->student_id,
                'title' => 'Hoàn thành tất cả bài nộp',
                'message' => "Chúc mừng! Bạn đã nộp đủ tất cả bài cho dự án {$project->code}. Chờ giảng viên chấm điểm.",
                'type' => 'success',
                'related_id' => $project->id,
                'related_type' => 'project',
                'is_read' => false
            ]);
        }
    }
}
