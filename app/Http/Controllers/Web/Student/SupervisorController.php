<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web\Student;

use App\Constants\MilestoneName;
use App\Http\Controllers\Controller;
use App\Models\ChangeRequest;
use App\Models\Notification;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SupervisorController extends Controller
{
    /**
     * Hiển thị thông tin giảng viên hướng dẫn hiện tại với ADD SUPERVISOR 2
     */
    public function index(): View|RedirectResponse
    {
        $user = Auth::user();

        // Load project với supervisors
        $user->load(['projects.supervisor1', 'projects.supervisor2', 'projects.batch']);

        $project = $user->projects;

        if (! $project) {
            return redirect()->route('student.register.index')
                ->with('warning', 'Bạn chưa có đồ án. Vui lòng đăng ký đợt đồ án trước.');
        }

        // Check if can request supervisor change
        $canRequestChange = $this->canRequestSupervisorChange($project);

        // Check if can add supervisor 2 - MỚI THÊM
        $canAddSupervisor2 = $this->canAddSupervisor2($project);

        // Get existing change request if any
        $existingRequest = ChangeRequest::where('project_id', $project->id)
            ->where('status', 'pending')
            ->first();

        // Get available lecturers for change request modal
        $lecturers = collect();
        if ($project->batch) {
            $lecturers = $project->batch->lecturers()
                ->where('users.id', '!=', $project->supervisor_id1)
                ->when($project->supervisor_id2, function ($q) use ($project) {
                    $q->where('users.id', '!=', $project->supervisor_id2);
                })
                ->orderBy('display_name', 'asc')
                ->get();
        }

        return view('student.supervisors.index', compact(
            'user',
            'project',
            'canRequestChange',
            'canAddSupervisor2',
            'existingRequest',
            'lecturers'
        ));
    }

    /**
     * Check if student can request supervisor change
     */
    private function canRequestSupervisorChange($project)
    {
        if (! $project || ! $project->batch) {
            return false;
        }

        // Student must have at least one supervisor assigned
        if (! $project->supervisor_id1 && ! $project->supervisor_id2) {
            return false;
        }

        // Get supervisor assignment milestone
        $supervisorMilestone = $project->batch->milestones()
            ->where('name', MilestoneName::SUPERVISOR_ASSIGNMENT)
            ->first();

        if (! $supervisorMilestone) {
            return false;
        }

        // Can only request change during supervisor assignment period
        return $supervisorMilestone->isActive();
    }

    /**
     * Show form thêm GVHD 2
     */
    public function showAddSupervisor2()
    {
        $user = Auth::user();
        $project = $user->projects;

        if (! $project) {
            return redirect()->route('student.register.index')
                ->with('warning', 'Bạn chưa có đồ án.');
        }

        if (! $this->canAddSupervisor2($project)) {
            return back()->with('error', 'Không thể thêm GVHD 2 vào thời điểm này.');
        }

        if ($project->supervisor2) {
            return back()->with('warning', 'Đồ án đã có GVHD 2 rồi.');
        }

        // Get available lecturers (exclude supervisor1)
        $lecturers = User::whereHas('roles', function ($q) {
            $q->where('name', 'lecturer');
        })
            ->where('id', '!=', $project->supervisor_id1)
            ->orderBy('display_name', 'asc')
            ->get();

        return view('student.supervisors.add-supervisor2', compact('user', 'project', 'lecturers'));
    }

    /**
     * Xử lý thêm GVHD 2 trực tiếp
     */
    public function addSupervisor2(Request $request): RedirectResponse
    {
        $request->validate([
            'supervisor_id2' => 'required|exists:users,id',
        ], [
            'supervisor_id2.required' => 'Vui lòng chọn giảng viên hướng dẫn 2',
        ]);

        $user = Auth::user();
        $project = $user->projects;

        if (! $project || ! $this->canAddSupervisor2($project)) {
            return back()->with('error', 'Không thể thêm GVHD 2 vào thời điểm này.');
        }

        if ($project->supervisor2) {
            return back()->with('warning', 'Đồ án đã có GVHD 2 rồi.');
        }

        // Verify supervisor 2 is lecturer and different from supervisor 1
        $supervisor2 = User::whereHas('roles', function ($q) {
            $q->where('name', 'lecturer');
        })
            ->where('id', '!=', $project->supervisor_id1)
            ->findOrFail($request->supervisor_id2);

        try {
            // Update project với supervisor 2
            $project->update([
                'supervisor_id2' => $supervisor2->id,
            ]);

            // Create notification for student
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Đã thêm GVHD 2 thành công',
                'message' => "Bạn đã thêm thành công GVHD 2: {$supervisor2->display_name} cho đồ án {$project->title}",
                'type' => 'success',
                'related_id' => $project->id,
                'related_type' => 'project',
                'is_read' => false,
            ]);

            // Create notification for new supervisor 2
            Notification::create([
                'user_id' => $supervisor2->id,
                'title' => 'Được phân công làm GVHD 2',
                'message' => "Bạn được phân công làm GVHD 2 cho sinh viên {$user->display_name} - Đồ án: {$project->title}",
                'type' => 'info',
                'related_id' => $project->id,
                'related_type' => 'project',
                'is_read' => false,
            ]);

            return redirect()->route('student.supervisors.index')
                ->with('success', 'Đã thêm GVHD 2 thành công! GVHD 2: '.$supervisor2->display_name);

        } catch (\Exception $e) {
            return back()->with('error', 'Có lỗi xảy ra: '.$e->getMessage());
        }
    }

    /**
     * Check if student can add supervisor 2
     */
    private function canAddSupervisor2($project)
    {
        if (! $project || ! $project->batch || ! $project->supervisor1 || $project->supervisor2) {
            return false;
        }

        // Get supervisor assignment milestone
        $supervisorMilestone = $project->batch->milestones()
            ->where('name', MilestoneName::SUPERVISOR_ASSIGNMENT)
            ->first();

        if (! $supervisorMilestone) {
            return false;
        }

        // Can add supervisor 2 during supervisor assignment period
        return $supervisorMilestone->isActive();
    }
}
