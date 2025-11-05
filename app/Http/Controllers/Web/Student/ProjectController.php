<?php

namespace App\Http\Controllers\Web\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Milestone;
use Carbon\Carbon;

class ProjectController extends Controller
{
    /**
     * Display student's project details - ROUTE student.project
     */
    public function index()
    {
        $user = Auth::user();
        
        // Load project with all relationships
        $user->load([
            'projects.supervisor1',
            'projects.supervisor2',
            'projects.batch.semester',
            'projects.batch.milestones',
            'projects.submissions.milestone'
        ]);
        
        $project = $user->projects;
        
        if (!$project) {
            return redirect()->route('student.register.index')
                           ->with('info', 'Bạn chưa có dự án. Hãy đăng ký đợt đồ án để bắt đầu.');
        }
        
        // Get milestones for timeline
        $milestones = $project->batch ? $project->batch->milestones()->orderBy('start_date', 'asc')->get() : collect();
        
        // Calculate project statistics
        $projectStats = [
            'total_submissions' => $project->submissions->count(),
            'graded_submissions' => $project->submissions->whereNotNull('grade')->count(),
            'average_submission_grade' => $project->submissions->whereNotNull('grade')->avg('grade'),
            'completion_rate' => $this->calculateCompletionRate($project),
            'next_deadline' => $this->getNextDeadline($milestones),
            'missing_submissions' => $this->getMissingSubmissions($project, $milestones)
        ];
        
        return view('student.project.index', compact('user', 'project', 'milestones', 'projectStats'));
    }

    /**
     * Show edit form for project
     */
    public function edit()
    {
        $user = Auth::user();
        $project = $user->projects;
        
        if (!$project) {
            return redirect()->route('student.register.index')
                           ->with('error', 'Bạn chưa có dự án để chỉnh sửa.');
        }

        // Cho phép chỉnh sửa nếu còn trong giai đoạn "Nộp đề cương" (để SV có thể đổi tên/mô tả)
        $proposalWindowActive = false;
        if ($project->batch_id) {
            $proposal = Milestone::where('batch_id', $project->batch_id)
                                  ->where('name', 'Nộp đề cương')
                                  ->first();
            $proposalWindowActive = $proposal ? $proposal->isActive() : false;
        }

        if ($project->status !== 'draft' && ! $proposalWindowActive) {
            return redirect()->route('student.project')
                           ->with('error', 'Không thể chỉnh sửa ngoài giai đoạn đăng ký/đề cương.');
        }
        
        return view('student.project.edit', compact('user', 'project'));
    }

    /**
     * Update project information - FIX: ROUTE ĐÃ CHUYỂN SANG /project/update
     */
    public function update(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:500',
            'description' => 'required|string|min:20',
            'is_public' => 'boolean'
        ]);

        $user = Auth::user();
        $project = $user->projects;
        
        if (!$project) {
            return redirect()->route('student.project')
                           ->with('error', 'Không thể cập nhật dự án này.');
        }

        // Chỉ cho phép cập nhật nếu còn ở draft hoặc đang trong giai đoạn "Nộp đề cương"
        $proposalWindowActive = false;
        if ($project->batch_id) {
            $proposal = Milestone::where('batch_id', $project->batch_id)
                                  ->where('name', 'Nộp đề cương')
                                  ->first();
            $proposalWindowActive = $proposal ? $proposal->isActive() : false;
        }

        if ($project->status !== 'draft' && ! $proposalWindowActive) {
            return redirect()->route('student.project')
                           ->with('error', 'Đã khóa chỉnh sửa sau giai đoạn "Nộp đề cương".');
        }

        try {
            $project->update([
                'title' => $request->title,
                'description' => $request->description,
                'is_public' => $request->boolean('is_public', false)
            ]);

            return redirect()->route('student.project')
                           ->with('success', 'Cập nhật thông tin dự án thành công!');
                           
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi cập nhật: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display project details - ROUTE ĐÃ CHUYỂN SANG /project/show
     */
    public function show()
    {
        return $this->index(); // Redirect to main project view
    }

    /**
     * Calculate project completion rate
     */
    private function calculateCompletionRate($project)
    {
        if (!$project->batch) return 0;
        
        $requiredMilestones = $project->batch->milestones()
                                          ->whereIn('name', [
                                              'Nộp đề cương',
                                              'Nộp báo cáo tiến độ', 
                                              'Nộp đồ án cuối cùng'
                                          ])
                                          ->count();
        
        if ($requiredMilestones == 0) return 0;
        
        $completedSubmissions = $project->submissions()
                                      ->whereHas('milestone', function($q) {
                                          $q->whereIn('name', [
                                              'Nộp đề cương',
                                              'Nộp báo cáo tiến độ',
                                              'Nộp đồ án cuối cùng'
                                          ]);
                                      })
                                      ->count();
        
        return round(($completedSubmissions / $requiredMilestones) * 100);
    }

    /**
     * Get next upcoming deadline
     */
    private function getNextDeadline($milestones)
    {
        $today = Carbon::today();
        
        return $milestones->filter(function($milestone) use ($today) {
            return $today->lte($milestone->end_date);
        })->first();
    }

    /**
     * Get missing submissions
     */
    private function getMissingSubmissions($project, $milestones)
    {
        $requiredMilestones = ['Nộp đề cương', 'Nộp báo cáo tiến độ', 'Nộp đồ án cuối cùng'];
        $submittedMilestones = $project->submissions->pluck('milestone.name')->toArray();
        
        return array_diff($requiredMilestones, $submittedMilestones);
    }
}
