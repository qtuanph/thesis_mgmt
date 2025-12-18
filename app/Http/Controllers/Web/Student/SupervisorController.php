<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web\Student;

use App\Constants\MilestoneName;
use App\Http\Controllers\Controller;
use App\Models\{User, ChangeRequest, Notification, Project};
use Illuminate\Http\{Request, RedirectResponse};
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
        
        if (!$project) {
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

        return view('student.supervisors.index', compact(
            'user', 
            'project', 
            'canRequestChange',
            'canAddSupervisor2',
            'existingRequest'
        ));
    }

    /**
     * Hiển thị form yêu cầu thay đổi GVHD
     */
    public function showChangeRequest(): View|RedirectResponse
    {
        $user = Auth::user();
        $project = $user->projects;
        
        if (!$project) {
            return redirect()->route('student.register.index')
                            ->with('warning', 'Bạn chưa có đồ án.');
        }

        if (!$this->canRequestSupervisorChange($project)) {
            return back()->with('error', 'Không thể yêu cầu thay đổi GVHD vào thời điểm này.');
        }

        // Check existing pending request
        $existingRequest = ChangeRequest::where('project_id', $project->id)
                                                   ->where('status', 'pending')
                                                   ->first();

        if ($existingRequest) {
            return back()->with('warning', 'Bạn đã có yêu cầu thay đổi GVHD đang chờ xử lý.');
        }

        // Get available lecturers
        $lecturers = User::whereHas('roles', function($q) {
                                       $q->where('name', 'lecturer');
                                   })
                                   ->where('id', '!=', $project->supervisor_id1)
                                   ->when($project->supervisor_id2, function($q) use ($project) {
                                       $q->where('id', '!=', $project->supervisor_id2);
                                   })
                                   ->orderBy('display_name', 'asc')
                                   ->get();

        return view('student.supervisors.change-request', compact('user', 'project', 'lecturers'));
    }

    /**
     * Xử lý yêu cầu thay đổi GVHD với FIXED FIELD NAMES
     */
    public function submitChangeRequest(Request $request): RedirectResponse
    {

        $request->validate([
            'new_supervisor_id' => 'required|exists:users,id',
            'reason' => 'required|string|min:20|max:500',
            'supervisor_type' => 'required|in:supervisor1,supervisor2'
        ], [
            'new_supervisor_id.required' => 'Vui lòng chọn giảng viên mới',
            'reason.required' => 'Vui lòng nhập lý do thay đổi',
            'reason.min' => 'Lý do phải có ít nhất 20 ký tự',
            'supervisor_type.required' => 'Vui lòng chọn loại GVHD cần thay đổi'
        ]);

        $user = Auth::user();
        $project = $user->projects;

        if (!$project || !$this->canRequestSupervisorChange($project)) {
            return back()->with('error', 'Không thể thực hiện yêu cầu này.');
        }

        // Check existing pending request
        $existingRequest = ChangeRequest::where('project_id', $project->id)
                                                   ->where('status', 'pending')
                                                   ->first();

        if ($existingRequest) {
            return back()->with('warning', 'Bạn đã có yêu cầu thay đổi GVHD đang chờ xử lý.');
        }

        // Verify new supervisor is lecturer
        $newSupervisor = User::whereHas('roles', function($q) {
                                           $q->where('name', 'lecturer');
                                       })->findOrFail($request->new_supervisor_id);

        // Get current supervisor ID - FIX FIELD NAMES
        $currentSupervisorId = $request->supervisor_type === 'supervisor1' 
                             ? $project->supervisor_id1 
                             : $project->supervisor_id2;

        try {
            // Create change request with FIXED FIELD NAMES
            $changeRequestData = [
                'student_id' => $user->id,
                'project_id' => $project->id,
                'supervisor_type' => $request->supervisor_type,
                'old_supervisor_id' => $currentSupervisorId,
                'new_supervisor_id' => $newSupervisor->id,
                'reason' => $request->reason,
                'status' => 'pending'
            ];

            $changeRequest = ChangeRequest::create($changeRequestData);

            // Create notification for admin
            Notification::create([
                'user_id' => 1, // Admin user ID
                'title' => 'Yêu cầu thay đổi GVHD mới',
                'message' => "Sinh viên {$user->display_name} ({$user->username}) yêu cầu thay đổi GVHD cho đồ án {$project->code}",
                'type' => 'warning',
                'related_id' => $changeRequest->id,
                'related_type' => 'change_request',
                'is_read' => false
            ]);

            
            return redirect()->route('student.supervisors.index')
                            ->with('success', 'Đã gửi yêu cầu thay đổi GVHD thành công! Vui lòng chờ phản hồi từ admin.');

        } catch (\Exception $e) {
            return back()->with('error', 'Có lỗi xảy ra khi gửi yêu cầu: ' . $e->getMessage());
        }
    }

    /**
     * Check if student can request supervisor change
     */
    private function canRequestSupervisorChange($project)
    {
        if (!$project || !$project->batch) return false;

        // Get supervisor assignment milestone
        $supervisorMilestone = $project->batch->milestones()
                                            ->where('name', MilestoneName::SUPERVISOR_ASSIGNMENT)
                                            ->first();

        if (!$supervisorMilestone) return false;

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
        
        if (!$project) {
            return redirect()->route('student.register.index')
                            ->with('warning', 'Bạn chưa có đồ án.');
        }

        if (!$this->canAddSupervisor2($project)) {
            return back()->with('error', 'Không thể thêm GVHD 2 vào thời điểm này.');
        }

        if ($project->supervisor2) {
            return back()->with('warning', 'Đồ án đã có GVHD 2 rồi.');
        }

        // Get available lecturers (exclude supervisor1)
        $lecturers = User::whereHas('roles', function($q) {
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
            'supervisor_id2' => 'required|exists:users,id'
        ], [
            'supervisor_id2.required' => 'Vui lòng chọn giảng viên hướng dẫn 2'
        ]);

        $user = Auth::user();
        $project = $user->projects;

        if (!$project || !$this->canAddSupervisor2($project)) {
            return back()->with('error', 'Không thể thêm GVHD 2 vào thời điểm này.');
        }

        if ($project->supervisor2) {
            return back()->with('warning', 'Đồ án đã có GVHD 2 rồi.');
        }

        // Verify supervisor 2 is lecturer and different from supervisor 1
        $supervisor2 = User::whereHas('roles', function($q) {
                                         $q->where('name', 'lecturer');
                                       })
                                       ->where('id', '!=', $project->supervisor_id1)
                                       ->findOrFail($request->supervisor_id2);

        try {
            // Update project với supervisor 2
            $project->update([
                'supervisor_id2' => $supervisor2->id
            ]);

            // Create notification for student
            Notification::create([
                'user_id' => $user->id,
                'title' => 'Đã thêm GVHD 2 thành công',
                'message' => "Bạn đã thêm thành công GVHD 2: {$supervisor2->display_name} cho đồ án {$project->title}",
                'type' => 'success',
                'related_id' => $project->id,
                'related_type' => 'project',
                'is_read' => false
            ]);

            // Create notification for new supervisor 2
            Notification::create([
                'user_id' => $supervisor2->id,
                'title' => 'Được phân công làm GVHD 2',
                'message' => "Bạn được phân công làm GVHD 2 cho sinh viên {$user->display_name} - Đồ án: {$project->title}",
                'type' => 'info',
                'related_id' => $project->id,
                'related_type' => 'project',
                'is_read' => false
            ]);

            
            return redirect()->route('student.supervisors.index')
                            ->with('success', 'Đã thêm GVHD 2 thành công! GVHD 2: ' . $supervisor2->display_name);

        } catch (\Exception $e) {
            return back()->with('error', 'Có lỗi xảy ra: ' . $e->getMessage());
        }
    }

    /**
     * Check if student can add supervisor 2
     */
    private function canAddSupervisor2($project)
    {
        if (!$project || !$project->batch || !$project->supervisor1 || $project->supervisor2) {
            return false;
        }

        // Get supervisor assignment milestone
        $supervisorMilestone = $project->batch->milestones()
                                            ->where('name', MilestoneName::SUPERVISOR_ASSIGNMENT)
                                            ->first();

        if (!$supervisorMilestone) return false;

        // Can add supervisor 2 during supervisor assignment period
        return $supervisorMilestone->isActive();
    }
}
