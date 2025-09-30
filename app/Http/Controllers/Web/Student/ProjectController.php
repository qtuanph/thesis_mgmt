<?php

namespace App\Http\Controllers\Web\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    /**
     * Hiển thị chi tiết dự án của sinh viên
     */
    public function show()
    {
        $user = Auth::user();
        
        // Load project với tất cả relationships cần thiết
        $user->load([
            'projects.supervisor1',
            'projects.supervisor2',
            'projects.batch.semester',
            'projects.batch.milestones',
            'projects.submissions.milestone'
        ]);

        $project = $user->projects;
        
        if (!$project) {
            return redirect()->route('student.dashboard')
                            ->with('warning', 'Bạn chưa có dự án nào. Hãy đăng ký đợt đồ án để bắt đầu.');
        }

        // Tính toán thống kê project
        $projectStats = [
            'total_submissions' => $project->submissions->count(),
            'graded_submissions' => $project->submissions->whereNotNull('grade')->count(),
            'average_grade' => $project->submissions->whereNotNull('grade')->avg('grade'),
            'latest_submission' => $project->submissions->sortByDesc('submitted_at')->first(),
            'completion_rate' => $this->calculateCompletionRate($project),
            'missing_submissions' => $this->getMissingSubmissions($project)
        ];

        // Lấy milestones với submission status
        $milestones = $project->batch->milestones->map(function($milestone) use ($project) {
            $submission = $project->submissions->where('milestone_id', $milestone->id)->first();
            
            return [
                'milestone' => $milestone,
                'submission' => $submission,
                'status' => $this->getMilestoneStatus($milestone, $submission),
                'can_submit' => $this->canSubmitForMilestone($milestone, $submission)
            ];
        });

        return view('student.project.show', compact('project', 'projectStats', 'milestones', 'user'));
    }

    /**
     * Tính tỷ lệ hoàn thành dựa trên submissions
     */
    private function calculateCompletionRate($project)
    {
        $requiredMilestones = ['Nộp đề cương', 'Nộp báo cáo tiến độ', 'Nộp đồ án cuối cùng'];
        $totalRequired = count($requiredMilestones);
        
        $completedCount = 0;
        foreach ($requiredMilestones as $milestoneName) {
            if ($project->hasSubmissionFor($milestoneName)) {
                $completedCount++;
            }
        }
        
        return $totalRequired > 0 ? round(($completedCount / $totalRequired) * 100) : 0;
    }

    /**
     * Lấy danh sách submissions còn thiếu
     */
    private function getMissingSubmissions($project)
    {
        $requiredMilestones = $project->batch->milestones()
                                   ->whereIn('name', ['Nộp đề cương', 'Nộp báo cáo tiến độ', 'Nộp đồ án cuối cùng'])
                                   ->get();
        
        $submittedMilestoneIds = $project->submissions->pluck('milestone_id')->toArray();
        
        return $requiredMilestones->whereNotIn('id', $submittedMilestoneIds);
    }

    /**
     * Xác định trạng thái của milestone
     */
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

    /**
     * Kiểm tra có thể nộp bài cho milestone không
     */
    private function canSubmitForMilestone($milestone, $submission)
    {
        // Không thể nộp lại nếu đã nộp rồi
        if ($submission) {
            return false;
        }
        
        // Chỉ có thể nộp trong thời gian milestone
        return now()->between($milestone->start_date, $milestone->end_date);
    }

    /**
     * Tìm kiếm đề tài công khai - FIX DATABASE SCHEMA
     */
    public function searchTopics(Request $request)
    {
        $user = Auth::user();
        
        $query = \App\Models\PublicProject::query();
        
        // Search by title or description
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('student_name', 'LIKE', "%{$search}%")
                  ->orWhere('supervisor1_name', 'LIKE', "%{$search}%");
            });
        }
        
        // Filter by year - SỬA DỤNG FIELD 'year' THAY VÌ 'academic_year'
        if ($request->has('year') && $request->year) {
            $query->where('year', $request->year);
        }
        
        // Filter by department
        if ($request->has('department') && $request->department) {
            $query->where('department', 'LIKE', "%{$request->department}%");
        }
        
        // Filter by grade range
        if ($request->has('min_grade') && $request->min_grade) {
            $query->where('final_grade', '>=', $request->min_grade);
        }
        
        $publicProjects = $query->orderBy('added_at', 'desc')->paginate(12);
        
        // Get filter options - SỬA FIELD NAMES
        $years = \App\Models\PublicProject::select('year')
                                         ->distinct()
                                         ->whereNotNull('year')
                                         ->orderBy('year', 'desc')
                                         ->pluck('year');
        
        $departments = \App\Models\PublicProject::select('department')
                                               ->distinct()
                                               ->whereNotNull('department')
                                               ->orderBy('department', 'asc')
                                               ->pluck('department');
        
        return view('student.search.topics', compact(
            'publicProjects', 'years', 'departments', 'user'
        ));
    }

    /**
     * Get project detail for modal (AJAX endpoint)
     */
    public function getProjectDetail($id)
    {
        try {
            $project = \App\Models\PublicProject::findOrFail($id);
            
            // Tăng view count
            $project->increment('views_count');
            
            return response()->json([
                'success' => true,
                'project' => [
                    'id' => $project->id,
                    'title' => $project->title,
                    'description' => $project->description,
                    'student_name' => $project->student_name,
                    'supervisor1_name' => $project->supervisor1_name,
                    'supervisor2_name' => $project->supervisor2_name,
                    'department' => $project->department,
                    'grade' => number_format((float) $project->final_grade, 1),
                    'year' => $project->year,
                    'added_at' => $project->added_at,
                    'views_count' => $project->views_count,
                    'downloads_count' => $project->downloads_count
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đề tài hoặc có lỗi xảy ra'
            ], 404);
        }
    }
}
