<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web\Student;

use App\Http\Controllers\Controller;
use App\Models\{Batch, StudentBatch, Project, User, Notification, Milestone};
use Carbon\Carbon;
use Illuminate\Http\{Request, RedirectResponse};
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    /**
     * Hiển thị trang đăng ký đồ án.
     * Quy trình:
     *  - Nếu project đã ở trạng thái khác 'draft' → hiển thị trang hoàn tất
     *  - Nếu project ở trạng thái 'draft' → chuyển sang đăng ký đề tài
     *  - Nếu đã đăng ký batch nhưng chưa có project → chọn giảng viên
     *  - Nếu chưa đăng ký gì → chọn batch
     */
    public function showRegistration(): View|RedirectResponse
    {
        $user = Auth::user();

        $user->load([
            'studentBatches.batch.milestones',
            'projects.supervisor1',
            'projects.supervisor2',
            'projects.batch'
        ]);

        // Trường hợp đã có project và không phải draft
        if ($user->projects && $user->projects->status !== 'draft') {
            $completedStatuses = ['in_progress', 'completed', 'graded', 'archived'];

            if (in_array($user->projects->status, $completedStatuses)) {
                return $this->showCompletedRegistration($user);
            }
        }

        // Trường hợp có project nhưng vẫn ở draft
        if ($user->projects && $user->projects->status === 'draft') {
            return redirect()->route('student.register.topic', $user->projects->id)
                            ->with('warning', 'Bạn đã chọn GVHD nhưng chưa hoàn tất đăng ký đề tài. Vui lòng hoàn thành bước này.');
        }

        // Trường hợp đã đăng ký batch nhưng chưa có project
        $studentBatch = $user->studentBatches()->with('batch.milestones')->first();
        if ($studentBatch && !$user->projects) {
            return $this->showSupervisorSelection($user, $studentBatch);
        }

        // Chưa đăng ký gì
        return $this->showBatchSelection($user);
    }

    /**
     * Xử lý đăng ký đợt đồ án.
     */
    public function registerBatch(Request $request): RedirectResponse
    {
        $request->validate([
            'batch_id' => 'required|exists:batches,id'
        ]);

        $user = Auth::user();

        if ($user->projects) {
            return back()->withErrors(['error' => 'Bạn đã có dự án rồi']);
        }

        if ($user->studentBatches()->first()) {
            return back()->withErrors(['error' => 'Bạn đã đăng ký đợt đồ án rồi']);
        }

        $batch = Batch::findOrFail($request->batch_id);
        $registrationMilestone = $batch->milestones()
                                      ->where('name', 'Chọn đợt làm đồ án')
                                      ->first();

        // Chỉ cho phép đăng ký trong đúng cửa sổ thời gian
        if ($registrationMilestone) {
            if ($registrationMilestone->notStarted()) {
                return back()->withErrors(['error' => 'Chưa đến thời gian đăng ký đợt này']);
            }
            if ($registrationMilestone->hasEnded()) {
                return back()->withErrors(['error' => 'Thời gian đăng ký đợt này đã hết']);
            }
        }

        try {
            StudentBatch::create([
                'student_id' => $user->id,
                'batch_id' => $request->batch_id,
                'registered_at' => now()
            ]);

            Notification::create([
                'user_id' => $user->id,
                'title' => 'Đăng ký đợt thành công',
                'message' => "Bạn đã đăng ký thành công đợt: {$batch->name}. Tiếp theo hãy chọn giảng viên hướng dẫn.",
                'type' => 'success',
                'related_id' => $batch->id,
                'related_type' => 'batch',
                'is_read' => false
            ]);

            return redirect()->route('student.register.index')
                            ->with('success', 'Đăng ký đợt thành công! Bây giờ hãy chọn giảng viên hướng dẫn.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi đăng ký: ' . $e->getMessage()]);
        }
    }

    /**
     * Xử lý đăng ký giảng viên hướng dẫn.
     * Tạo project trực tiếp, không qua request trung gian.
     */
    public function registerSupervisor(Request $request): RedirectResponse
    {
        $request->validate([
            'supervisor_id1' => 'nullable|exists:users,id',
            'supervisor_id2' => 'nullable|exists:users,id|different:supervisor_id1',
            'message' => 'nullable|string|max:500'
        ], [
            'supervisor_id2.different' => 'GVHD 2 phải khác với GVHD chính'
        ]);

        $user = Auth::user();
        $studentBatch = $user->studentBatches()->first();

        if (!$studentBatch) {
            return back()->withErrors(['error' => 'Bạn phải đăng ký đợt trước']);
        }

        if ($user->projects) {
            return back()->withErrors(['error' => 'Bạn đã có dự án rồi']);
        }

        // Kiểm tra cửa sổ "Phân công Giảng viên hướng dẫn"
        $batch = $studentBatch->batch;
        $assignmentWindow = $batch->milestones()->where('name', 'Phân công Giảng viên hướng dẫn')->first();
        if ($assignmentWindow) {
            if ($assignmentWindow->notStarted()) {
                return back()->withErrors(['error' => 'Chưa đến thời gian phân công giảng viên hướng dẫn']);
            }
            if ($assignmentWindow->hasEnded()) {
                return back()->withErrors(['error' => 'Đã hết thời gian phân công giảng viên hướng dẫn']);
            }
        }

        try {
            $project = Project::create([
                'batch_id' => $studentBatch->batch_id,
                'student_id' => $user->id,
                'supervisor_id1' => $request->supervisor_id1,
                'supervisor_id2' => $request->supervisor_id2,
                'code' => $this->generateProjectCode($studentBatch->batch),
                'title' => 'Đang cập nhật đề tài',
                'description' => 'Đề tài sẽ được cập nhật sau khi sinh viên điền thông tin',
                'status' => 'draft'
            ]);

            Notification::create([
                'user_id' => $user->id,
                'title' => 'Đã tạo dự án thành công',
                'message' => "Dự án {$project->code} đã được tạo với giảng viên hướng dẫn. Bạn có thể tiếp tục đăng ký đề tài.",
                'type' => 'success',
                'related_id' => $project->id,
                'related_type' => 'project',
                'is_read' => false
            ]);

            return redirect()->route('student.register.topic', $project->id)
                            ->with('success', 'Đã chọn giảng viên hướng dẫn thành công! Bây giờ hãy đăng ký đề tài.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi tạo dự án: ' . $e->getMessage()]);
        }
    }

    /**
     * Hiển thị form đăng ký đề tài.
     */
    public function showTopicRegistration(int $projectId): View|RedirectResponse
    {
        $user = Auth::user();

        $studentBatch = $user->studentBatches()->first();
        if (!$studentBatch) {
            return redirect()->route('student.register.index')
                            ->withErrors(['error' => 'Bạn chưa đăng ký đợt đồ án. Vui lòng bắt đầu từ bước 1.']);
        }

        $project = Project::with(['supervisor1', 'supervisor2', 'batch', 'student'])
                                     ->where('student_id', $user->id)
                                     ->findOrFail($projectId);

        if ($project->status !== 'draft') {
            return redirect()->route('student.dashboard')
                            ->with('info', 'Đề tài đã được đăng ký. Không thể chỉnh sửa.');
        }

        if ($project->batch_id !== $studentBatch->batch_id) {
            return redirect()->route('student.register.index')
                            ->withErrors(['error' => 'Dự án không thuộc đợt đã đăng ký của bạn.']);
        }

        // Defensive check cho supervisor
        if (!$project->supervisor1 && $project->supervisor_id1) {
            $supervisor1 = User::find($project->supervisor_id1);
            if (!$supervisor1) {
                return redirect()->route('student.register.index')
                                ->withErrors(['error' => 'Lỗi dữ liệu: Giảng viên hướng dẫn không tồn tại. Vui lòng liên hệ admin.']);
            }
            $project->setRelation('supervisor1', $supervisor1);
        }

        if (!$project->supervisor2 && $project->supervisor_id2) {
            $supervisor2 = User::find($project->supervisor_id2);
            if (!$supervisor2) {
                return redirect()->route('student.register.index')
                                ->withErrors(['error' => 'Lỗi dữ liệu: Giảng viên hướng dẫn phụ không tồn tại. Vui lòng liên hệ admin.']);
            }
            $project->setRelation('supervisor2', $supervisor2);
        }

        // Kiểm tra timeline "Phân công Giảng viên hướng dẫn" - Bước 2 & 3 đều trong milestone này
        $batch = $project->batch;
        $milestoneCheck = $this->checkMilestoneAccess($batch, 'Phân công Giảng viên hướng dẫn');

        return view('student.registration.topic', [
            'user' => $user,
            'project' => $project,
            'milestoneAccess' => $milestoneCheck
        ]);
    }

    /**
     * Xử lý đăng ký đề tài.
     */
    public function registerTopic(Request $request, int $projectId): RedirectResponse
    {
        $request->validate([
            'title' => 'required|string|max:500|min:10',
            'description' => 'required|string|min:20',
        ], [
            'title.required' => 'Vui lòng nhập tên đề tài',
            'title.min' => 'Tên đề tài phải có ít nhất 10 ký tự',
            'title.max' => 'Tên đề tài không được quá 500 ký tự',
            'description.required' => 'Vui lòng nhập mô tả đề tài',
            'description.min' => 'Mô tả đề tài phải có ít nhất 20 ký tự',
        ]);

        $user = Auth::user();

        $project = Project::where('student_id', $user->id)
                                     ->where('status', 'draft')
                                     ->findOrFail($projectId);

        // Bắt buộc trong giai đoạn "Phân công Giảng viên hướng dẫn" (Bước 2 & 3 cùng milestone)
        $assignmentWindow = Milestone::where('batch_id', $project->batch_id)
                              ->where('name', 'Phân công Giảng viên hướng dẫn')
                              ->first();
        if ($assignmentWindow && ! $assignmentWindow->isActive()) {
            $start = Carbon::parse($assignmentWindow->start_date)->format('d/m/Y');
            $end = Carbon::parse($assignmentWindow->end_date)->format('d/m/Y');
            return back()->withErrors(['error' => "Chỉ được đăng ký đề tài trong giai đoạn 'Phân công Giảng viên hướng dẫn' ({$start} - {$end})."]);
        }

        try {
            $isPublic = $request->has('is_public') && $request->input('is_public');

            $project->update([
                'title' => $request->title,
                'description' => $request->description,
                'status' => 'in_progress',
                'is_public' => $isPublic
            ]);

            Notification::create([
                'user_id' => $user->id,
                'title' => 'Đăng ký đề tài thành công',
                'message' => "Đề tài \"{$project->title}\" đã được đăng ký thành công! Dự án {$project->code} sẵn sàng thực hiện.",
                'type' => 'success',
                'related_id' => $project->id,
                'related_type' => 'project',
                'is_read' => false
            ]);

            return redirect()->route('student.register.index')
                            ->with('success', 'Chúc mừng! Đăng ký đề tài "' . $project->title . '" thành công!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi đăng ký đề tài: ' . $e->getMessage()]);
        }
    }

    // ================== HELPER METHODS ==================

    /**
     * Kiểm tra quyền truy cập milestone dựa trên timeline
     */
    private function checkMilestoneAccess($batch, $milestoneName)
    {
        $milestone = $batch->milestones()->where('name', $milestoneName)->first();
        
        if (!$milestone) {
            return [
                'canAccess' => false,
                'status' => 'not_configured',
                'message' => "Chưa cấu hình milestone '{$milestoneName}'. Vui lòng liên hệ admin.",
                'milestone' => null
            ];
        }
        
        if ($milestone->notStarted()) {
            return [
                'canAccess' => false,
                'status' => 'not_started',
                'message' => "Chưa đến thời gian {$milestoneName}",
                'start_date' => $milestone->start_date,
                'end_date' => $milestone->end_date,
                'days_until' => $milestone->daysUntilStart(),
                'milestone' => $milestone
            ];
        }
        
        if ($milestone->hasEnded()) {
            return [
                'canAccess' => false,
                'status' => 'ended',
                'message' => "{$milestoneName} đã kết thúc",
                'end_date' => $milestone->end_date,
                'milestone' => $milestone
            ];
        }
        
        return [
            'canAccess' => true,
            'status' => 'active',
            'message' => "Đang trong thời gian {$milestoneName}",
            'start_date' => $milestone->start_date,
            'end_date' => $milestone->end_date,
            'days_remaining' => $milestone->daysRemaining(),
            'milestone' => $milestone
        ];
    }

    private function showBatchSelection($user)
    {
        // Lấy các batch có semester chưa hết và end_date chưa qua
        $allBatches = Batch::with(['semester', 'milestones'])
                                           ->whereHas('semester', function($q) {
                                               $q->where('end_date', '>=', Carbon::today());
                                           })
                                           ->where('end_date', '>=', Carbon::today())
                                           ->orderBy('start_date', 'asc')
                                           ->get();

        // Lọc chỉ những đợt ĐANG TRONG thời gian đăng ký (milestone "Chọn đợt làm đồ án" đang active)
        $availableBatches = $allBatches->filter(function($batch) {
            $registrationMilestone = $batch->milestones()
                                          ->where('name', 'Chọn đợt làm đồ án')
                                          ->first();
            
            // Chỉ hiển thị các đợt có milestone đăng ký ĐÃ BẮT ĐẦU và chưa hết hạn
            return $registrationMilestone && $registrationMilestone->isActive();
        });

        $lecturers = User::whereHas('roles', function($q) {
                                       $q->where('name', 'lecturer');
                                   })
                                   ->orderBy('display_name', 'asc')
                                   ->get();

        return view('student.registration.index', [
            'user' => $user,
            'availableBatches' => $availableBatches,
            'lecturers' => $lecturers,
            'studentBatch' => null,
            'registrationStep' => 'batch_selection'
        ]);
    }

    private function showSupervisorSelection($user, $studentBatch)
    {
        $batch = $studentBatch->batch;
        $milestoneCheck = $this->checkMilestoneAccess($batch, 'Phân công Giảng viên hướng dẫn');
        
        $lecturers = User::whereHas('roles', function($q) {
                                       $q->where('name', 'lecturer');
                                   })
                                   ->orderBy('display_name', 'asc')
                                   ->get();

        return view('student.registration.index', [
            'user' => $user,
            'availableBatches' => collect(),
            'lecturers' => $lecturers,
            'studentBatch' => $studentBatch,
            'registrationStep' => 'supervisor_selection',
            'milestoneAccess' => $milestoneCheck
        ]);
    }

    private function showCompletedRegistration($user)
    {
        $studentBatch = $user->studentBatches()->with('batch.milestones')->first();

        return view('student.registration.completed', [
            'user' => $user,
            'project' => $user->projects,
            'studentBatch' => $studentBatch
        ]);
    }

    private function generateProjectCode($batch)
    {
        $year = now()->year;
        $username = Auth::user()->username;
        return "DATN-{$year}-" . $username;
    }
}
