<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Batch;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use App\Models\Notification;

class ProjectController extends Controller
{
    /**
     * Display listing of all projects với enhanced filtering
     */
    public function index(Request $request)
    {
        $query = Project::with(['student', 'supervisor1', 'supervisor2', 'batch.semester', 'submissions.milestone']);
        
        // Filter by batch if specified
        if ($request->has('batch_id') && $request->batch_id) {
            $query->where('batch_id', $request->batch_id);
        }
        
        // Filter by status if specified
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        // Filter by supervisor
        if ($request->has('supervisor_id') && $request->supervisor_id) {
            $query->where(function($q) use ($request) {
                $q->where('supervisor_id1', $request->supervisor_id)
                  ->orWhere('supervisor_id2', $request->supervisor_id);
            });
        }
        
        // Search by student name or project title
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('code', 'LIKE', "%{$search}%")
                  ->orWhereHas('student', function($q2) use ($search) {
                      $q2->where('display_name', 'LIKE', "%{$search}%")
                         ->orWhere('username', 'LIKE', "%{$search}%");
                  });
            });
        }
        
        $projects = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Get filter options
        $batches = Batch::with('semester')->orderBy('start_date', 'desc')->get();
        $supervisors = User::whereHas('roles', function($q) {
            $q->where('name', 'lecturer');
        })->orderBy('display_name', 'asc')->get();
        
        $statuses = [
            'draft' => 'Nháp',
            'in_progress' => 'Đang thực hiện',
            'submitted' => 'Đã nộp',
            'graded' => 'Đã chấm điểm',
            'completed' => 'Hoàn thành',
            'archived' => 'Lưu trữ'
        ];
        
        // Enhanced statistics
        $stats = [
            'total' => Project::count(),
            'in_progress' => Project::where('status', 'in_progress')->count(),
            'completed' => Project::where('status', 'completed')->count(),
            'graded' => Project::whereNotNull('final_grade')->count(),
            'with_submissions' => Project::whereHas('submissions')->count()
        ];
        
        return view('admin.projects.index', compact('projects', 'batches', 'supervisors', 'statuses', 'stats'));
    }

    /**
     * Show detailed view of a project với submissions
     */
    public function show($id)
    {
        $project = Project::with([
            'student',
            'supervisor1', 
            'supervisor2',
            'batch.semester',
            'submissions.milestone',
            'submissions' => function($query) {
                $query->orderBy('submitted_at', 'desc');
            }
        ])->findOrFail($id);
        
        // Calculate project statistics
        $projectStats = [
            'total_submissions' => $project->submissions->count(),
            'graded_submissions' => $project->submissions->whereNotNull('grade')->count(),
            'average_grade' => $project->submissions->whereNotNull('grade')->avg('grade'),
            'latest_submission' => $project->submissions->first()?->submitted_at,
            'completion_rate' => $this->calculateCompletionRate($project)
        ];
        
        return view('admin.projects.show', compact('project', 'projectStats'));
    }

    /**
     * Update project grade - CẬP NHẬT VALIDATION 2 CHỮ SỐ THẬP PHÂN
     */
    public function updateGrade(Request $request, $id)
    {
        $request->validate([
            'final_grade' => 'required|numeric|min:0|max:10|regex:/^\d{1,2}(\.\d{1,2})?$/',
        ], [
            'final_grade.regex' => 'Điểm số chỉ được phép tối đa 2 chữ số thập phân (VD: 9.65)',
        ]);

        $project = Project::findOrFail($id);
        
        // KIỂM TRA ĐỦ 3 BÀI NỘP TRƯỚC KHI CHẤM ĐIỂM
        if (!$project->canBeGraded()) {
            $missingSubmissions = $project->missing_submissions;
            $missingText = implode(', ', $missingSubmissions);
            
            return back()->withErrors([
                'final_grade' => "❌ Không thể chấm điểm! Sinh viên chưa nộp đủ bài. Còn thiếu: {$missingText}. Vui lòng thông báo sinh viên nộp đầy đủ trước khi chấm điểm."
            ])->withInput();
        }
        
        // ROUND ĐẾN 2 CHỮ SỐ THẬP PHÂN
        $finalGrade = round(floatval($request->final_grade), 2);
        
        $project->update([
            'final_grade' => $finalGrade,
        ]);

        // FIX: TỰ ĐỘNG CẬP NHẬT STATUS = 'graded' khi có điểm
        $project->updateStatusBasedOnSubmissions();

        // FIX: CHỈ THÔNG BÁO CHO SINH VIÊN, KHÔNG CHO ADMIN
        Notification::create([
            'user_id' => $project->student_id,
            'title' => 'Điểm đồ án đã được cập nhật',
            'message' => "Chúc mừng! Điểm cuối cùng cho đồ án '{$project->title}' là: {$finalGrade}/10. Bạn có thể xem chi tiết trong mục 'Đồ án của tôi'.",
            'type' => 'success',
            'related_id' => $project->id,
            'related_type' => 'project',
            'is_read' => false
        ]);

        // THÔNG BÁO CHO GIẢNG VIÊN HƯỚNG DẪN
        $supervisors = collect([$project->supervisor1, $project->supervisor2])->filter();
        foreach ($supervisors as $supervisor) {
            Notification::create([
                'user_id' => $supervisor->id,
                'title' => 'Sinh viên đã được chấm điểm',
                'message' => "Sinh viên {$project->student->username} đã được chấm điểm {$finalGrade}/10 cho đồ án '{$project->title}'",
                'type' => 'info',
                'related_id' => $project->id,
                'related_type' => 'project',
                'is_read' => false
            ]);
        }

        return redirect()->route('admin.projects.show', $id)
                        ->with('success', 'Cập nhật điểm thành công! Điểm: ' . $finalGrade . '/10. Đã thông báo cho sinh viên và giảng viên hướng dẫn.');
    }

    /**
     * Update project supervisor
     */
    public function updateSupervisor(Request $request, $id)
    {
        $request->validate([
            'supervisor_id1' => 'nullable|exists:users,id',
            'supervisor_id2' => 'nullable|exists:users,id|different:supervisor_id1'
        ]);

        $project = Project::findOrFail($id);
        
        // Verify supervisors are lecturers
        if ($request->supervisor_id1) {
            $supervisor1 = User::whereHas('roles', function($q) {
                $q->where('name', 'lecturer');
            })->findOrFail($request->supervisor_id1);
        }
        
        if ($request->supervisor_id2) {
            $supervisor2 = User::whereHas('roles', function($q) {
                $q->where('name', 'lecturer');
            })->findOrFail($request->supervisor_id2);
        }
        
        $project->update([
            'supervisor_id1' => $request->supervisor_id1,
            'supervisor_id2' => $request->supervisor_id2
        ]);

        return redirect()->route('admin.projects.show', $id)
                        ->with('success', 'Cập nhật giảng viên hướng dẫn thành công!');
    }

    /**
     * CHUYỂN DỰ ÁN SANG PUBLIC LIBRARY
     */
    public function moveToPublic(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        
        // Validation
        if (!$project->canMoveToPublic()) {
            return back()->withErrors([
                'error' => 'Không thể chuyển sang public. Yêu cầu: is_public = true, đã chấm điểm, điểm >= 7.0'
            ]);
        }

        // Kiểm tra đã tồn tại trong public chưa
        $existingPublic = \App\Models\PublicProject::where('project_id', $project->id)->first();
        if ($existingPublic) {
            return back()->withErrors(['error' => 'Dự án này đã có trong thư viện công khai rồi!']);
        }

        try {
            // Tạo public project
            $publicProject = \App\Models\PublicProject::create([
                'project_id' => $project->id,
                'title' => $project->title,
                'description' => $project->description,
                'student_name' => $project->student->display_name ?? $project->student->username,
                'student_code' => $project->student->username,
                'supervisor_name' => $project->supervisors_display,
                'grade' => $project->final_grade,
                'academic_year' => $project->batch->semester->academic_year,
                'semester' => $project->batch->semester->semester,
                'published_at' => now()
            ]);

            // Copy files từ submissions sang public folder
            $this->copyProjectFilesToPublic($project, $publicProject);

            // Update project status
            $project->update(['status' => 'archived']);

            // Notification cho sinh viên
            Notification::create([
                'user_id' => $project->student_id,
                'title' => 'Đồ án được chuyển sang thư viện công khai',
                'message' => "Chúc mừng! Đồ án '{$project->title}' của bạn đã được chuyển sang thư viện công khai để các sinh viên khác tham khảo.",
                'type' => 'success',
                'related_id' => $publicProject->id,
                'related_type' => 'public_project',
                'is_read' => false
            ]);

            return redirect()->route('admin.projects.show', $id)
                            ->with('success', 'Đã chuyển dự án sang thư viện công khai thành công!');
                            
        } catch (\Exception $e) {
            Log::error("Error moving project to public: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi chuyển sang public: ' . $e->getMessage()]);
        }
    }

    /**
     * Copy project files to public storage
     */
    private function copyProjectFilesToPublic($project, $publicProject)
    {
        foreach ($project->submissions as $submission) {
            if ($submission->file_path && Storage::disk('local')->exists($submission->file_path)) {
                try {
                    $originalPath = $submission->file_path;
                    $fileName = basename($originalPath);
                    $publicPath = "public_projects/{$publicProject->id}/{$fileName}";
                    
                    // Copy file
                    Storage::disk('local')->copy($originalPath, $publicPath);

                    Log::info("Copied file to public: {$originalPath} → {$publicPath}");

                } catch (\Exception $e) {
                    Log::error("Error copying file to public: " . $e->getMessage());
                }
            }
        }
    }

    /**
     * Export projects data
     */
    public function export(Request $request)
    {
        // TODO: Implement Excel export
        return back()->with('info', 'Chức năng export sẽ được triển khai sau.');
    }

    /**
     * Calculate project completion rate based on submissions
     */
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

    /**
     * SEND WARNING NOTIFICATIONS - Gửi cảnh báo cho sinh viên chưa nộp đủ
     */
    public function sendWarningNotifications(Request $request, $id)
    {
        $project = Project::findOrFail($id);
        
        if ($project->canBeGraded()) {
            return back()->withErrors(['error' => 'Sinh viên đã nộp đủ bài, không cần cảnh báo']);
        }

        $missingSubmissions = $project->missing_submissions;
        $nextDeadline = $project->next_deadline;
        
        if (!$nextDeadline) {
            return back()->withErrors(['error' => 'Không có deadline sắp tới để gửi cảnh báo']);
        }

        // Tạo thông báo cảnh báo - FIX TYPE
        Notification::create([
            'user_id' => $project->student_id,
            'title' => '⚠️ CẢNH BÁO: Chưa nộp đủ bài đồ án',
            'message' => "Bạn chưa nộp đủ bài để được chấm điểm! Còn thiếu: " . implode(', ', $missingSubmissions) . 
                        ". Hạn nộp gần nhất: {$nextDeadline->name} - {$nextDeadline->end_date->format('d/m/Y')}. " .
                        "Vui lòng nộp bài đầy đủ để tránh ảnh hưởng đến kết quả học tập.",
            'type' => 'warning', // ĐÚNG TYPE - không dùng 'danger'
            'related_id' => $project->id,
            'related_type' => 'project',
            'is_read' => false
        ]);
        return back()->with('success', 'Đã gửi thông báo cảnh báo đến sinh viên về các bài nộp còn thiếu!');
    }

    /**
     * BULK SEND WARNINGS - Gửi cảnh báo hàng loạt
     */
    public function bulkSendWarnings(Request $request)
    {
        $request->validate([
            'batch_id' => 'nullable|exists:batches,id',
            'days_before_deadline' => 'required|integer|min:1|max:30'
        ]);

        $query = Project::with(['student', 'submissions.milestone', 'batch.milestones'])
                       ->where('status', '!=', 'graded');

        if ($request->batch_id) {
            $query->where('batch_id', $request->batch_id);
        }

        $projects = $query->get();
        $warningsSent = 0;

        foreach ($projects as $project) {
            // Chỉ gửi cảnh báo cho những project chưa nộp đủ và có deadline sắp tới
            if (!$project->canBeGraded() && $project->hasUpcomingDeadlines()) {
                $missingSubmissions = $project->missing_submissions;
                $nextDeadline = $project->next_deadline;

                if ($nextDeadline && now()->diffInDays($nextDeadline->end_date, false) <= $request->days_before_deadline) {
                    Notification::create([
                        'user_id' => $project->student_id,
                        'title' => '📢 NHẮC NHỞ: Sắp hết hạn nộp bài đồ án',
                        'message' => "Chú ý! Bạn chưa nộp: " . implode(', ', $missingSubmissions) . 
                                    ". Hạn nộp: {$nextDeadline->name} - {$nextDeadline->end_date->format('d/m/Y')} " .
                                    "(còn " . now()->diffInDays($nextDeadline->end_date, false) . " ngày). " .
                                    "Hãy nộp bài ngay để không bị trễ hạn!",
                        'type' => 'warning', // ĐÚNG TYPE - không dùng 'danger'
                        'related_id' => $project->id,
                        'related_type' => 'project',
                        'is_read' => false
                    ]);

                    $warningsSent++;
                }
            }
        }

        return back()->with('success', "Đã gửi {$warningsSent} thông báo nhắc nhở đến sinh viên chưa nộp đủ bài!");
    }
}
