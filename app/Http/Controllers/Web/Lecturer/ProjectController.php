<?php

namespace App\Http\Controllers\Web\Lecturer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Project;
use App\Models\User;

class ProjectController extends Controller
{
    /**
     * Xem chi tiết đồ án sinh viên được giám sát
     */
    public function show($id)
    {
        $user = Auth::user();
        
        // Load project với tất cả thông tin cần thiết
        $project = Project::with([
            'student.roles',
            'supervisor1',
            'supervisor2', 
            'batch.semester',
            'batch.milestones' => function($query) {
                $query->orderBy('start_date', 'asc');
            },
            'submissions.milestone' => function($query) {
                $query->orderBy('submitted_at', 'desc');
            }
        ])->findOrFail($id);
        
        // Kiểm tra giảng viên có quyền xem project này không
        if ($project->supervisor_id1 !== $user->id && $project->supervisor_id2 !== $user->id) {
            abort(403, 'Bạn không có quyền xem dự án này');
        }
        
        // Tính toán thống kê project
        $projectStats = [
            'total_submissions' => $project->submissions->count(),
            'graded_submissions' => $project->submissions->whereNotNull('grade')->count(),
            'average_grade' => $project->submissions->whereNotNull('grade')->avg('grade'),
            'latest_submission' => $project->submissions->first()?->submitted_at,
            'completion_rate' => $this->calculateCompletionRate($project),
            'missing_submissions' => $this->getMissingSubmissions($project)
        ];
        
        // Lấy timeline milestones với submission status
        $milestones = $project->batch->milestones->map(function($milestone) use ($project) {
            $submission = $project->submissions->where('milestone_id', $milestone->id)->first();
            
            return [
                'milestone' => $milestone,
                'submission' => $submission,
                'status' => $this->getMilestoneStatus($milestone, $submission),
                'is_overdue' => now()->gt($milestone->end_date) && !$submission
            ];
        });
        
        return view('lecturer.projects.show', compact(
            'project', 'projectStats', 'milestones', 'user'
        ));
    }
    
    /**
     * Xem thông tin liên hệ sinh viên
     */
    public function studentContact($studentId)
    {
        $lecturer = Auth::user();
        
        // Tìm sinh viên
        $student = User::with(['roles', 'projects.batch.semester'])
                      ->whereHas('roles', function($q) {
                          $q->where('name', 'student');
                      })
                      ->findOrFail($studentId);
        
        // Kiểm tra giảng viên có đang giám sát sinh viên này không
        $supervisedProject = $student->projects()
                                   ->where(function($q) use ($lecturer) {
                                       $q->where('supervisor_id1', $lecturer->id)
                                         ->orWhere('supervisor_id2', $lecturer->id);
                                   })
                                   ->with(['batch.semester', 'submissions.milestone'])
                                   ->first();
        
        if (!$supervisedProject) {
            abort(403, 'Bạn không giám sát sinh viên này');
        }
        
        // Thống kê về sinh viên
        $studentStats = [
            'project_progress' => $this->calculateCompletionRate($supervisedProject),
            'total_submissions' => $supervisedProject->submissions->count(),
            'on_time_submissions' => $supervisedProject->submissions->filter(function($submission) {
                return $submission->submitted_at <= $submission->milestone->end_date;
            })->count(),
            'late_submissions' => $supervisedProject->submissions->filter(function($submission) {
                return $submission->submitted_at > $submission->milestone->end_date;
            })->count(),
            'average_grade' => $supervisedProject->submissions->whereNotNull('grade')->avg('grade'),
            'last_activity' => $supervisedProject->submissions->max('submitted_at')
        ];
        
        return view('lecturer.students.contact', compact(
            'student', 'supervisedProject', 'studentStats', 'lecturer'
        ));
    }
    
    /**
     * Cập nhật feedback cho submission
     */
    public function updateFeedback(Request $request, $submissionId)
    {
        $request->validate([
            'feedback' => 'required|string|max:1000',
            'grade' => 'nullable|numeric|min:0|max:10'
        ]);
        
        $lecturer = Auth::user();
        
        $submission = \App\Models\Submission::with(['project.supervisor1', 'project.supervisor2'])
                                           ->findOrFail($submissionId);
        
        // Kiểm tra quyền
        if ($submission->project->supervisor_id1 !== $lecturer->id && 
            $submission->project->supervisor_id2 !== $lecturer->id) {
            abort(403, 'Bạn không có quyền cập nhật bài nộp này');
        }
        
        $submission->update([
            'feedback' => $request->feedback,
            'grade' => $request->grade,
            'graded_at' => now(),
            'graded_by' => $lecturer->id
        ]);
        
        // Tạo thông báo cho sinh viên
        \App\Models\Notification::create([
            'user_id' => $submission->project->student_id,
            'title' => 'Giảng viên đã phản hồi bài nộp',
            'message' => "Giảng viên {$lecturer->display_name} đã phản hồi bài nộp '{$submission->milestone->name}' của bạn.",
            'type' => 'success',
            'related_id' => $submission->id,
            'related_type' => 'submission',
            'is_read' => false
        ]);
        
        return back()->with('success', 'Đã cập nhật phản hồi thành công!');
    }
    
    /**
     * Gửi thông báo nhắc nhở sinh viên
     */
    public function sendReminder(Request $request, $projectId)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:500'
        ]);
        
        $lecturer = Auth::user();
        
        $project = Project::with('student')->findOrFail($projectId);
        
        // Kiểm tra quyền
        if ($project->supervisor_id1 !== $lecturer->id && 
            $project->supervisor_id2 !== $lecturer->id) {
            abort(403, 'Bạn không có quyền gửi thông báo cho sinh viên này');
        }
        
        // Tạo thông báo
        \App\Models\Notification::create([
            'user_id' => $project->student_id,
            'title' => $request->title,
            'message' => "Từ GVHD {$lecturer->display_name}: {$request->message}",
            'type' => 'warning',
            'related_id' => $project->id,
            'related_type' => 'project',
            'is_read' => false
        ]);
        
        return back()->with('success', 'Đã gửi thông báo nhắc nhở đến sinh viên!');
    }
    
    /**
     * Gửi thông báo nhanh cho sinh viên từ dashboard
     */
    public function sendQuickMessage(Request $request, $studentId)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string|max:500'
        ]);

        $lecturer = Auth::user();
        
        // Verify lecturer supervises this student
        $student = User::findOrFail($studentId);
        $project = $student->projects()
                          ->where(function($q) use ($lecturer) {
                              $q->where('supervisor_id1', $lecturer->id)
                                ->orWhere('supervisor_id2', $lecturer->id);
                          })
                          ->first();

        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'Bạn không giám sát sinh viên này'
            ]);
        }

        try {
            // Tạo thông báo
            \App\Models\Notification::create([
                'user_id' => $studentId,
                'title' => $request->title,
                'message' => "Từ GVHD {$lecturer->display_name}: {$request->message}",
                'type' => 'info',
                'related_id' => $project->id,
                'related_type' => 'project',
                'is_read' => false
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Đã gửi thông báo đến sinh viên thành công!'
            ]);

        } catch (\Exception $e) {
            \Log::error("Error sending quick message: " . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Lỗi gửi thông báo: ' . $e->getMessage()
            ]);
        }
    }
    
    // Private helper methods
    private function calculateCompletionRate($project)
    {
        $requiredMilestones = $project->batch->milestones()->whereIn('name', [
            'Nộp đề cương',
            'Nộp báo cáo tiến độ', 
            'Nộp đồ án cuối cùng'
        ])->count();
        
        if ($requiredMilestones == 0) return 0;
        
        $completedSubmissions = $project->submissions()->whereHas('milestone', function($q) {
            $q->whereIn('name', [
                'Nộp đề cương',
                'Nộp báo cáo tiến độ',
                'Nộp đồ án cuối cùng'
            ]);
        })->count();
        
        return round(($completedSubmissions / $requiredMilestones) * 100);
    }
    
    private function getMissingSubmissions($project)
    {
        $requiredMilestones = $project->batch->milestones()->whereIn('name', [
            'Nộp đề cương',
            'Nộp báo cáo tiến độ', 
            'Nộp đồ án cuối cùng'
        ])->get();
        
        $submittedMilestoneIds = $project->submissions->pluck('milestone_id')->toArray();
        
        return $requiredMilestones->whereNotIn('id', $submittedMilestoneIds);
    }
    
    private function getMilestoneStatus($milestone, $submission)
    {
        if ($submission) {
            if ($submission->submitted_at <= $milestone->end_date) {
                return 'completed_on_time';
            } else {
                return 'completed_late';
            }
        } else {
            if (now()->gt($milestone->end_date)) {
                return 'overdue';
            } elseif (now()->between($milestone->start_date, $milestone->end_date)) {
                return 'in_progress';
            } else {
                return 'pending';
            }
        }
    }
}
