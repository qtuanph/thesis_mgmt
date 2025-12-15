<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\{Project, User, Submission, Notification};
use Illuminate\Http\{Request, RedirectResponse};
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Hiển thị chi tiết một đồ án mà giảng viên đang giám sát.
     */
    public function show(int $id): View|RedirectResponse
    {
        $user = Auth::user();

        $project = Project::with([
            'student.roles',
            'supervisor1',
            'supervisor2',
            'batch.semester',
            'batch.milestones' => fn($q) => $q->orderBy('start_date', 'asc'),
            'submissions' => fn($q) => $q->orderBy('submitted_at', 'desc'),
            'submissions.milestone'
        ])->findOrFail($id);

        // Kiểm tra quyền truy cập
        if ($project->supervisor_id1 !== $user->id && $project->supervisor_id2 !== $user->id) {
            abort(403, 'Bạn không có quyền xem dự án này');
        }

        // Thống kê dự án
        $projectStats = [
            'total_submissions' => $project->submissions->count(),
            'graded_submissions' => $project->submissions->whereNotNull('grade')->count(),
            'average_grade' => $project->submissions->whereNotNull('grade')->avg('grade'),
            'latest_submission' => $project->submissions->first()?->submitted_at,
            'completion_rate' => $this->calculateCompletionRate($project),
            'missing_submissions' => $this->getMissingSubmissions($project),
        ];

        // Milestone + trạng thái nộp bài - CHỈ HIỂN THỊ MILESTONE CÓ NỘP BÀI
        $submissionMilestones = ['Nộp đề cương', 'Nộp báo cáo tiến độ', 'Nộp đồ án cuối cùng'];
        $milestones = $project->batch->milestones
            ->whereIn('name', $submissionMilestones)
            ->map(function ($milestone) use ($project) {
            $submission = $project->submissions->where('milestone_id', $milestone->id)->first();

            return [
                'milestone' => $milestone,
                'submission' => $submission,
                'status' => $this->getMilestoneStatus($milestone, $submission),
                'is_overdue' => $milestone->hasEnded() && !$submission,
            ];
        });

        return view('lecturer.projects.show', compact('project', 'projectStats', 'milestones', 'user'));
    }

    /**
     * Hiển thị thông tin liên hệ sinh viên được giám sát.
     */
    public function studentContact(int $studentId): View
    {
        $lecturer = Auth::user();

        $student = User::with(['roles', 'projects.batch.semester'])
            ->whereHas('roles', fn($q) => $q->where('name', 'student'))
            ->findOrFail($studentId);

        $supervisedProject = $student->projects()
            ->where(fn($q) => $q->where('supervisor_id1', $lecturer->id)->orWhere('supervisor_id2', $lecturer->id))
            ->with(['batch.semester', 'submissions.milestone'])
            ->first();

        if (!$supervisedProject) {
            abort(403, 'Bạn không giám sát sinh viên này');
        }

        $studentStats = [
            'project_progress' => $this->calculateCompletionRate($supervisedProject),
            'total_submissions' => $supervisedProject->submissions->count(),
            'on_time_submissions' => $supervisedProject->submissions->filter(fn($s) => $s->submitted_at <= $s->milestone->end_date)->count(),
            'late_submissions' => $supervisedProject->submissions->filter(fn($s) => $s->submitted_at > $s->milestone->end_date)->count(),
            'average_grade' => $supervisedProject->submissions->whereNotNull('grade')->avg('grade'),
            'last_activity' => $supervisedProject->submissions->max('submitted_at'),
        ];

        return view('lecturer.students.contact', compact('student', 'supervisedProject', 'studentStats', 'lecturer'));
    }

    /**
     * Cập nhật phản hồi và điểm số cho một submission.
     */
    public function updateFeedback(Request $request, int $submissionId): RedirectResponse
    {
        $request->validate([
            'feedback' => 'required|string|max:1000',
            'grade' => 'nullable|numeric|min:0|max:10',
        ]);

        $lecturer = Auth::user();

        $submission = Submission::with(['project.supervisor1', 'project.supervisor2'])->findOrFail($submissionId);

        if ($submission->project->supervisor_id1 !== $lecturer->id && $submission->project->supervisor_id2 !== $lecturer->id) {
            abort(403, 'Bạn không có quyền cập nhật bài nộp này');
        }

        $submission->update([
            'feedback' => $request->feedback,
            'grade' => $request->grade,
            'graded_at' => now(),
            'graded_by' => $lecturer->id,
        ]);

        Notification::create([
            'user_id' => $submission->project->student_id,
            'title' => 'Giảng viên đã phản hồi bài nộp',
            'message' => "Giảng viên {$lecturer->display_name} đã phản hồi bài nộp '{$submission->milestone->name}' của bạn.",
            'type' => 'success',
            'related_id' => $submission->id,
            'related_type' => 'submission',
            'is_read' => false,
        ]);

        return back()->with('success', 'Đã cập nhật phản hồi thành công!');
    }

    /**
     * Gữi thông báo nhắc nhở cho sinh viên.
     */
    public function sendReminder(Request $request, int $projectId): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:500',
        ]);

        $lecturer = Auth::user();
        $project = Project::with('student')->findOrFail($projectId);

        if ($project->supervisor_id1 !== $lecturer->id && $project->supervisor_id2 !== $lecturer->id) {
            abort(403, 'Bạn không có quyền gửi thông báo cho sinh viên này');
        }

        Notification::create([
            'user_id' => $project->student_id,
            'title' => $request->title,
            'message' => "Từ GVHD {$lecturer->display_name}: {$request->message}",
            'type' => 'warning',
            'related_id' => $project->id,
            'related_type' => 'project',
            'is_read' => false,
        ]);

        return back()->with('success', 'Đã gửi thông báo nhắc nhở đến sinh viên!');
    }

    /**
     * Gửi thông báo nhanh cho sinh viên từ dashboard (AJAX).
     */
    public function sendQuickMessage(Request $request, $studentId)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:500',
        ]);

        $lecturer = Auth::user();
        $student = User::findOrFail($studentId);

        $project = $student->projects()
            ->where(fn($q) => $q->where('supervisor_id1', $lecturer->id)->orWhere('supervisor_id2', $lecturer->id))
            ->first();

        if (!$project) {
            return response()->json(['success' => false, 'message' => 'Bạn không giám sát sinh viên này']);
        }

        Notification::create([
            'user_id' => $studentId,
            'title' => $request->title,
            'message' => "Từ GVHD {$lecturer->display_name}: {$request->message}",
            'type' => 'info',
            'related_id' => $project->id,
            'related_type' => 'project',
            'is_read' => false,
        ]);

        return response()->json(['success' => true, 'message' => 'Đã gửi thông báo đến sinh viên thành công!']);
    }

    /**
     * Tính % hoàn thành dự án dựa trên các mốc bắt buộc.
     */
    private function calculateCompletionRate($project)
    {
        $requiredMilestones = $project->batch->milestones()
            ->whereIn('name', ['Nộp đề cương', 'Nộp báo cáo tiến độ', 'Nộp đồ án cuối cùng'])
            ->count();

        if ($requiredMilestones == 0) {
            return 0;
        }

        $completed = $project->submissions()->whereHas('milestone', fn($q) =>
            $q->whereIn('name', ['Nộp đề cương', 'Nộp báo cáo tiến độ', 'Nộp đồ án cuối cùng'])
        )->count();

        return round(($completed / $requiredMilestones) * 100);
    }

    /**
     * Lấy danh sách các mốc bắt buộc chưa được nộp.
     */
    private function getMissingSubmissions($project)
    {
        $required = $project->batch->milestones()
            ->whereIn('name', ['Nộp đề cương', 'Nộp báo cáo tiến độ', 'Nộp đồ án cuối cùng'])
            ->get();

        $submittedIds = $project->submissions->pluck('milestone_id')->toArray();

        return $required->whereNotIn('id', $submittedIds);
    }

        /**
     * Xác định trạng thái của một milestone.
     */
    private function getMilestoneStatus($milestone, $submission)
    {
        if ($submission) {
            return $submission->submitted_at <= $milestone->end_date
                ? 'completed_on_time'
                : 'completed_late';
        }

        if ($milestone->hasEnded()) {
            return 'overdue';
        }

        if ($milestone->isActive()) {
            return 'in_progress';
        }

        return 'not_started';
    }
}
