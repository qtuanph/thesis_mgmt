<?php

namespace App\Http\Controllers\Web\Student;

use App\Constants\MilestoneName;
use App\Http\Controllers\Controller;
use App\Models\ChangeRequest;
use App\Models\Milestone;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChangeRequestController extends Controller
{
    /**
     * Hiển thị danh sách yêu cầu đổi GVHD của sinh viên
     */
    public function index()
    {
        $user = Auth::user();

        $changeRequests = $user->changeRequests()
            ->with(['oldSupervisor', 'newSupervisor', 'project'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('student.change-requests.index', compact('user', 'changeRequests'));
    }

    /**
     * Hiển thị form tạo yêu cầu đổi GVHD mới
     */
    public function create()
    {
        $user = Auth::user();

        // Kiểm tra có đồ án không
        if (! $user->projects) {
            return redirect()->route('student.dashboard')
                ->withErrors(['error' => 'Bạn chưa có đồ án nào để đổi giảng viên hướng dẫn.']);
        }

        // Chỉ cho phép đổi GVHD trong giai đoạn "Phân công Giảng viên hướng dẫn"
        $assignmentWindow = Milestone::where('batch_id', $user->projects->batch_id)
            ->where('name', MilestoneName::SUPERVISOR_ASSIGNMENT)
            ->first();
        if ($assignmentWindow && ! $assignmentWindow->isActive()) {
            $start = \Carbon\Carbon::parse($assignmentWindow->start_date)->format('d/m/Y');
            $end = \Carbon\Carbon::parse($assignmentWindow->end_date)->format('d/m/Y');

            return redirect()->route('student.change-requests.index')
                ->withErrors(['error' => "Chỉ được đổi GVHD trong giai đoạn MilestoneName::SUPERVISOR_ASSIGNMENT ({$start} - {$end})."]);
        }

        // Kiểm tra có yêu cầu đang chờ xử lý không
        $pendingRequest = $user->changeRequests()
            ->where('status', 'pending')
            ->first();

        if ($pendingRequest) {
            return redirect()->route('student.change-requests.index')
                ->withErrors(['error' => 'Bạn đã có yêu cầu đang chờ xử lý. Vui lòng đợi kết quả.']);
        }

        // Lấy danh sách giảng viên THUỘC ĐỢT NÀY
        $batch = $user->projects->batch;

        $lecturers = $batch->lecturers()
            ->where('users.id', '!=', $user->projects->supervisor_id1)
            ->where('users.id', '!=', $user->projects->supervisor_id2)
            ->orderBy('display_name', 'asc')
            ->get();

        return view('student.change-requests.create', compact('user', 'lecturers'));
    }

    /**
     * Lưu yêu cầu đổi GVHD mới
     */
    public function store(Request $request)
    {
        $request->validate([
            'request_type' => 'required|in:change_supervisor1,change_supervisor2,add_supervisor2,remove_supervisor2',
            'requested_supervisor_id' => 'nullable|exists:users,id', // Nullable for remove_supervisor2
            'reason' => 'required|string|min:20|max:1000',
        ], [
            'request_type.required' => 'Vui lòng chọn loại yêu cầu',
            'requested_supervisor_id.exists' => 'Giảng viên không tồn tại',
            'reason.required' => 'Vui lòng nhập lý do đổi giảng viên',
            'reason.min' => 'Lý do phải có ít nhất 20 ký tự',
            'reason.max' => 'Lý do không được quá 1000 ký tự',
        ]);
        
        // Validate requested_supervisor_id is required except for remove_supervisor2
        if ($request->request_type !== 'remove_supervisor2' && !$request->requested_supervisor_id) {
            return back()->withErrors(['requested_supervisor_id' => 'Vui lòng chọn giảng viên mong muốn'])->withInput();
        }

        $user = Auth::user();
        $project = $user->projects;

        if (! $project) {
            return back()->withErrors(['error' => 'Bạn chưa có đồ án nào.']);
        }

        // Gate theo milestone
        $assignmentWindow = Milestone::where('batch_id', $project->batch_id)
            ->where('name', MilestoneName::SUPERVISOR_ASSIGNMENT)
            ->first();
        if ($assignmentWindow && ! $assignmentWindow->isActive()) {
            $start = \Carbon\Carbon::parse($assignmentWindow->start_date)->format('d/m/Y');
            $end = \Carbon\Carbon::parse($assignmentWindow->end_date)->format('d/m/Y');

            return back()->withErrors(['error' => "Chỉ được gửi yêu cầu trong giai đoạn MilestoneName::SUPERVISOR_ASSIGNMENT ({$start} - {$end})."]);
        }

        // CUSTOM VALIDATION: Check if requested supervisor is in batch (skip for remove_supervisor2)
        if ($request->request_type !== 'remove_supervisor2') {
            $batchLecturerIds = $project->batch->lecturers()->pluck('users.id')->toArray();
            if (! in_array($request->requested_supervisor_id, $batchLecturerIds)) {
                return back()->withErrors(['requested_supervisor_id' => 'Giảng viên này không thuộc danh sách giảng viên của đợt.']);
            }
        }

        // VALIDATION: Ensure supervisor1 != supervisor2
        if ($request->request_type === 'change_supervisor1' || $request->request_type === 'add_supervisor2') {
            // Đang đổi/thêm GVHD1 hoặc thêm GVHD2 -> không được trùng với GVHD còn lại
            if ($request->request_type === 'change_supervisor1' && $request->requested_supervisor_id == $project->supervisor_id2) {
                return back()->withErrors(['requested_supervisor_id' => 'GVHD chính không được trùng với GVHD phụ hiện tại.'])->withInput();
            }
            if ($request->request_type === 'add_supervisor2' && $request->requested_supervisor_id == $project->supervisor_id1) {
                return back()->withErrors(['requested_supervisor_id' => 'GVHD phụ không được trùng với GVHD chính hiện tại.'])->withInput();
            }
        }
        if ($request->request_type === 'change_supervisor2') {
            // Đang đổi GVHD2 -> không được trùng với GVHD1
            if ($request->requested_supervisor_id == $project->supervisor_id1) {
                return back()->withErrors(['requested_supervisor_id' => 'GVHD phụ không được trùng với GVHD chính hiện tại.'])->withInput();
            }
        }

        // Kiểm tra yêu cầu pending
        if ($user->changeRequests()->where('status', 'pending')->exists()) {
            return back()->withErrors(['error' => 'Bạn đã có yêu cầu đang chờ xử lý.']);
        }

        // Map Request Type to Model Fields
        $supervisorType = null;
        $currentSupervisorId = null;

        if ($request->request_type === 'change_supervisor1') {
            $supervisorType = 'supervisor1';
            $currentSupervisorId = $project->supervisor_id1;
        } elseif ($request->request_type === 'change_supervisor2' || $request->request_type === 'add_supervisor2') {
            $supervisorType = 'supervisor2';
            $currentSupervisorId = $project->supervisor_id2;
        } elseif ($request->request_type === 'remove_supervisor2') {
            $supervisorType = 'supervisor2';
            $currentSupervisorId = $project->supervisor_id2;
            // new_supervisor_id will be null for removal
        }

        try {
            $changeRequest = ChangeRequest::create([
                'student_id' => $user->id,
                'project_id' => $project->id,
                'supervisor_type' => $supervisorType,   // Correct field
                'old_supervisor_id' => $currentSupervisorId, // Correct field
                'new_supervisor_id' => $request->requested_supervisor_id, // Correct field
                'reason' => $request->reason,
                'status' => 'pending',
                'submitted_at' => now(),
            ]);

            // Thông báo cho admin
            $admins = User::whereHas('roles', function ($q) {
                $q->where('name', 'admin');
            })->get();

            foreach ($admins as $admin) {
                Notification::create([
                    'user_id' => $admin->id,
                    'title' => 'Yêu cầu đổi GVHD mới',
                    'message' => "Sinh viên {$user->username} đã gửi yêu cầu đổi giảng viên hướng dẫn. Vui lòng xem xét và phê duyệt.",
                    'type' => 'info',
                    'related_id' => $changeRequest->id,
                    'related_type' => 'change_request',
                    'is_read' => false,
                ]);
            }

            return redirect()->route('student.supervisors.index')
                ->with('success', 'Gửi yêu cầu đổi giảng viên hướng dẫn thành công! Vui lòng đợi admin xem xét.');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi gửi yêu cầu: '.$e->getMessage()])->withInput();
        }
    }

    /**
     * Xem chi tiết yêu cầu đổi GVHD
     */
    public function show($id)
    {
        $user = Auth::user();

        $changeRequest = $user->changeRequests()
            ->with(['currentSupervisor', 'requestedSupervisor', 'project'])
            ->findOrFail($id);

        return view('student.change-requests.show', compact('user', 'changeRequest'));
    }

    /**
     * Hủy yêu cầu đổi GVHD (chỉ khi status = pending)
     */
    public function destroy($id)
    {
        $user = Auth::user();

        $changeRequest = $user->changeRequests()->findOrFail($id);

        if ($changeRequest->status !== 'pending') {
            return back()->withErrors(['error' => 'Không thể hủy yêu cầu đã được xử lý.']);
        }

        try {
            $changeRequest->delete();

            return redirect()->route('student.change-requests.index')
                ->with('success', 'Đã hủy yêu cầu đổi giảng viên hướng dẫn.');

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi hủy yêu cầu: '.$e->getMessage()]);
        }
    }
}
