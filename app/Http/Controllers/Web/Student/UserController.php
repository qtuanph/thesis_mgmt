<?php

namespace App\Http\Controllers\Web\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserController extends Controller
{
    /**
     * Dashboard sinh viên
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Load relationships cần thiết với defensive loading
        $user->load([
            'roles',
            'projects.batch.milestones',
            'projects.supervisor1',
            'projects.supervisor2',
            'projects.submissions.milestone',
            'notifications' => function($query) {
                $query->where('is_read', false)->latest()->limit(5);
            }
        ]);

        // Lấy milestones từ batch của project với null safety
        $milestones = collect();
        if ($user->projects && $user->projects->batch) {
            $milestones = $user->projects->batch->milestones()->orderBy('start_date', 'asc')->get();
        }

        // Thống kê cơ bản với null safety
        $stats = [
            'current_project' => $user->projects ? 1 : 0,
            'completed_submissions' => $user->projects ? $user->projects->submissions()->count() : 0,
            'unread_notifications' => $user->notifications ? $user->notifications->count() : 0,
            'project_progress' => $this->calculateProjectProgress($user->projects, $milestones)
        ];

        // THÊM: Lấy thông tin tất cả batches để hiển thị trên dashboard
        $availableBatches = \App\Models\Batch::with(['semester', 'milestones'])
                                           ->whereHas('semester', function($q) {
                                               $q->where('end_date', '>=', now());
                                           })
                                           ->orderBy('start_date', 'asc')
                                           ->get();

        return view('student.dashboard', compact('user', 'stats', 'milestones', 'availableBatches'));
    }

    /**
     * Hiển thị profile sinh viên
     */
    public function profile()
    {
        $user = Auth::user();
        
        $user->load([
            'roles',
            'projects.supervisor1',
            'projects.supervisor2',
            'projects.batch.semester',
            'notifications' => function($query) {
                $query->latest()->limit(10);
            }
        ]);

        $profileData = [
            'role_name' => $user->roles()->first()?->name ?? 'student',
            'project_info' => $user->projects ?? null,
            'supervisor1_info' => $user->projects?->supervisor1 ?? null,
            'supervisor2_info' => $user->projects?->supervisor2 ?? null,
            'batch_info' => $user->projects?->batch ?? null,
            'semester_info' => $user->projects?->batch?->semester ?? null,
        ];

        return view('student.profile', compact('user', 'profileData'));
    }

    /**
     * Student KHÔNG thể cập nhật thông tin cá nhân
     */
    public function updateProfile(Request $request)
    {
        abort(403, 'Chỉ quản trị viên mới có quyền cập nhật thông tin người dùng.');
    }

    /**
     * Calculate project progress percentage - FIXED NULL SAFETY
     */
    private function calculateProjectProgress($project, $milestones)
    {
        if (!$project) return 0;
        
        // Nếu đã chấm điểm = 100%
        if (isset($project->final_grade) && $project->final_grade !== null) {
            return 100;
        }
        
        // Đếm submissions thực tế đã nộp
        $requiredSubmissions = ['Nộp đề cương', 'Nộp báo cáo tiến độ', 'Nộp đồ án cuối cùng'];
        
        $submittedCount = $project->submissions()
                                 ->whereHas('milestone', function($q) use ($requiredSubmissions) {
                                     $q->whereIn('name', $requiredSubmissions);
                                 })
                                 ->count();
        
        // Tính % dựa trên 3 bài nộp chính
        $baseProgress = ($submittedCount / 3) * 80; // 80% cho việc nộp bài
        
        // Thêm % cho việc có GVHD và đăng ký đề tài
        $extraProgress = 0;
        if (isset($project->supervisor_id1) && $project->supervisor_id1) {
            $extraProgress += 10;
        }
        if ($project->status !== 'draft') {
            $extraProgress += 10;
        }
        
        return min(100, round($baseProgress + $extraProgress));
    }
}

