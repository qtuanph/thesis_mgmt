<?php

namespace App\Http\Controllers\Web\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class UserController extends Controller
{
    /**
     * Student dashboard with timeline và real data - FIX: SỬ DỤNG VIEW ĐÚNG
     */
    public function dashboard()
    {
        $user = Auth::user();

        // Load relationships với submissions
        $user->load([
            'roles',
            'projects.supervisor1',
            'projects.supervisor2', 
            'projects.batch.semester',
            'projects.batch.milestones',
            'projects.submissions.milestone', // FIX: THÊM SUBMISSIONS
            'studentBatches.batch.semester',
            'notifications' => fn($q) => $q->where('is_read', false)->latest()->limit(5),
        ]);

        // Get available batches for registration
        $availableBatches = \App\Models\Batch::with(['semester', 'milestones'])
                                           ->whereHas('semester', function($q) {
                                               $q->where('end_date', '>=', now());
                                           })
                                           ->where('end_date', '>=', now())
                                           ->orderBy('start_date', 'asc')
                                           ->take(3)
                                           ->get();

        // Get upcoming milestones cho student đã có project
        $milestones = collect();
        if ($user->projects && $user->projects->batch) {
            $milestones = $user->projects->batch->milestones()
                                              ->where('end_date', '>=', now())
                                              ->orderBy('start_date', 'asc')
                                              ->take(3)
                                              ->get();
        }

        // FIX: Statistics với methods có sẵn trong Project model
        $stats = [
            'current_project' => $user->projects ? 1 : 0,
            'project_progress' => $user->projects ? $this->calculateProjectProgress($user->projects) : 0,
            'completed_submissions' => $user->projects ? $user->projects->submission_count : 0, // SỬ DỤNG ACCESSOR CÓ SẴN
            'unread_notifications' => $user->notifications->count(),
        ];

        return view('student.dashboard.index', compact('user', 'stats', 'milestones', 'availableBatches'));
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
     * FIX: Calculate project progress dựa trên submissions đã có
     */
    private function calculateProjectProgress($project)
    {
        if (!$project) return 0;
        
        // Tổng số milestone quan trọng cần hoàn thành
        $totalRequiredMilestones = 3; // Đề cương, Báo cáo tiến độ, Đồ án cuối cùng
        
        // Số milestone đã hoàn thành (có submission)
        $completedMilestones = $project->submission_count; // SỬ DỤNG ACCESSOR CÓ SẴN
        
        // Tính phần trăm
        $progressPercent = min(100, ($completedMilestones / $totalRequiredMilestones) * 100);
        
        return round($progressPercent);
    }
}

