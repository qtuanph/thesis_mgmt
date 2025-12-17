<?php

namespace App\Http\Controllers\Web\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Milestone;
use App\Models\Project;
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
        
        // Get milestones for timeline (Restricted to Submission Types)
        $targetMilestones = ['Nộp đề cương', 'Nộp đồ án', 'Nộp đồ án cuối cùng'];
        $rawMilestones = $project->batch ? $project->batch->milestones()
            ->whereIn('name', $targetMilestones)
            ->orderBy('start_date', 'asc')
            ->get() : collect();
        
        // Available for dropdown (Same filter)
        $availableMilestones = $project->batch ? $project->batch->milestones()
            ->whereIn('name', $targetMilestones)
            ->where('end_date', '>=', Carbon::today())
            ->orderBy('start_date', 'asc')
            ->get() : collect();

        // Prepare Milestones Data for View (Status calc)
        $milestones = $rawMilestones->map(function($milestone) use ($project) {
            $submission = $project->submissions->firstWhere('milestone_id', $milestone->id);
            
            // Check Supervisor
            $hasSupervisor = $project->supervisor1_id !== null || $project->supervisor1 !== null;

            $status = 'not_started';
            if ($submission) {
                $submittedAt = \Carbon\Carbon::parse($submission->submitted_at);
                $endDate = \Carbon\Carbon::parse($milestone->end_date);
                $status = $submittedAt->gt($endDate) ? 'completed_late' : 'completed_on_time';
            } else {
                if ($milestone->isActive()) {
                    $status = 'in_progress';
                } elseif ($milestone->hasEnded()) {
                    $status = 'overdue';
                }
            }

            return [
                'milestone' => $milestone,
                'submission' => $submission,
                'status' => $status,
                'can_submit' => $hasSupervisor && $milestone->isActive() && !$submission
            ];
        });


        // Calculate project statistics
        $projectStats = [
            'total_submissions' => $project->submissions->count(),
            'graded_submissions' => $project->submissions->whereNotNull('grade')->count(),
            'average_grade' => $project->submissions->whereNotNull('grade')->avg('grade'), 
            'completion_rate' => $this->calculateCompletionRate($project),
            'next_deadline' => $this->getNextDeadline($rawMilestones), // Use raw models
            'missing_submissions' => $this->getMissingSubmissions($project, $rawMilestones) // Use raw models
        ];

        // Check if student can edit topic (Before "Submit Outline" deadline)
        $canEditTopic = false;
        if ($project->batch) {
             // Check "Nộp đề cương chi tiết" first, then "Nộp đề cương"
             $outlineMilestone = $project->batch->milestones()->where('name', 'Nộp đề cương chi tiết')->first();
             if (!$outlineMilestone) {
                 $outlineMilestone = $project->batch->milestones()->where('name', 'Nộp đề cương')->first();
             }
             
             if ($outlineMilestone) {
                 $canEditTopic = !$outlineMilestone->hasEnded();
             } else {
                 $canEditTopic = ($project->status === 'draft');
             }
        }
        
        return view('student.project.show', compact('user', 'project', 'milestones', 'projectStats', 'canEditTopic', 'availableMilestones'));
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

    public function updateTitle(Request $request)
    {
        $request->validate([
            'title' => 'required|string|min:10|max:255',
            'description' => 'required|string|min:20'
        ], [
            'title.required' => 'Vui lòng nhập tên đề tài',
            'title.min' => 'Tên đề tài quá ngắn',
            'description.required' => 'Vui lòng nhập mô tả',
            'description.min' => 'Mô tả quá ngắn'
        ]);

        $user = Auth::user();
        $project = $user->projects;

        if (!$project) {
            return back()->with('error', 'Không tìm thấy dự án.');
        }

        // Check Milestone "Nộp đề cương chi tiết" (Preferred) or "Nộp đề cương"
        $outlineMilestone = null;
        if ($project->batch) {
             $outlineMilestone = $project->batch->milestones()->where('name', 'Nộp đề cương chi tiết')->first();
             if (!$outlineMilestone) {
                 $outlineMilestone = $project->batch->milestones()->where('name', 'Nộp đề cương')->first();
             }
        }

        if (!$outlineMilestone) {
             if ($project->status == 'completed' || $project->status == 'graded') {
                 return back()->with('error', 'Dự án đã kết thúc.');
             }
        } elseif ($outlineMilestone->hasEnded()) {
            return back()->with('error', 'Đã hết thời hạn chỉnh sửa đề tài (Hạn nộp đề cương đã qua).');
        }

        $project->update([
            'title' => $request->title,
            'description' => $request->description
        ]);

        return back()->with('success', 'Cập nhật thông tin đề tài thành công.');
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
                                      ->distinct('milestone_id')
                                      ->count();
                                      
        return round(($completedSubmissions / $requiredMilestones) * 100);
    }

    private function getNextDeadline($milestones)
    {
        foreach ($milestones as $milestone) {
            if ($milestone->isActive()) {
                return [
                    'date' => $milestone->end_date,
                    'name' => $milestone->name
                ];
            }
        }
        // Fallback: earliest future start date
        $future = $milestones->where('start_date', '>', now())->first();
        if ($future) {
            return [
                'date' => $future->end_date,
                'name' => $future->name
            ];
        }
        
        return null;
    }

    private function getMissingSubmissions($project, $milestones)
    {
        // This logic is complex, for stats only
        // Identifying milestones that ended but have no submission
        $missing = collect();
        foreach ($milestones as $milestone) {
             // If submission required (e.g. contains "Nộp")
             if (str_contains(strtolower($milestone->name), 'nộp')) {
                 if ($milestone->hasEnded()) {
                     $hasSub = $project->submissions()->where('milestone_id', $milestone->id)->exists();
                     if (!$hasSub) {
                         $missing->push($milestone);
                     }
                 }
             }
        }
        return $missing;
    }

    private function getMilestoneStats($project)
    {
        // Just return milestones for now (with submission info if eagerly loaded)
         return $project->batch ? $project->batch->milestones()->orderBy('start_date', 'asc')->get()->map(function($m) use ($project) {
             // Attach submission info
             $sub = $project->submissions->firstWhere('milestone_id', $m->id);
             
             // Determine status
             $status = 'pending';
             $can_submit = false;
             
             if ($m->hasEnded()) {
                 $status = $sub ? ($sub->created_at->lt($m->end_date) ? 'completed_on_time' : 'completed_late') : 'overdue';
             } elseif ($m->isActive()) {
                 $status = $sub ? 'in_progress' : 'in_progress'; // Or submitted
                 $can_submit = true;
             } else {
                 $status = 'not_started';
             }
             
             return [
                 'milestone' => $m,
                 'submission' => $sub,
                 'status' => $status,
                 'can_submit' => $can_submit
             ];
         }) : collect();
    }
    
    // Placeholder - helper methods
    private function calculateProjectStats($project, $milestones) {
        // Recalculate based on passed milestones
         return [
            'total_submissions' => $milestones->whereNotNull('submission')->count(),
            'graded_submissions' => $milestones->filter(fn($m) => $m['submission'] && $m['submission']->grade !== null)->count(),
            'average_submission_grade' => $milestones->filter(fn($m) => $m['submission'] && $m['submission']->grade !== null)->avg(fn($m) => $m['submission']->grade),
            'completion_rate' => $this->calculateCompletionRate($project),
            'next_deadline' => null, // Simplified
            'missing_submissions' => collect() // Simplified
        ];
    }
}
