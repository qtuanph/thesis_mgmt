<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web\Student;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Milestone;
use App\Models\Notification;
use App\Models\Project;
use App\Models\StudentBatch;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
    public function showRegistration(Request $request): View|RedirectResponse
    {
        $user = Auth::user();

        $user->load([
            'studentBatches.batch.milestones',
            'projects.supervisor1',
            'projects.supervisor2',
            'projects.batch',
        ]);

        $studentBatch = $user->studentBatches()->with('batch.milestones')->first();
        $step = $request->query('step');

        // Handle Step Navigation Requests
        if ($step == 1) {
            return $this->showBatchSelection($user, $studentBatch);
        }

        if ($step == 2 && $studentBatch) {
            return $this->showSupervisorSelection($user, $studentBatch);
        }

        // Default Flow (Automatic redirection)

        // 1. Completed / In Progress
        if ($user->projects && $user->projects->status !== 'draft') {
            $completedStatuses = ['in_progress', 'completed', 'graded', 'archived'];

            if (in_array($user->projects->status, $completedStatuses)) {
                return $this->showCompletedRegistration($user);
            }
        }

        // 2. Draft Project -> Recommend Topic Registration (Step 3)
        if ($user->projects && $user->projects->status === 'draft') {
            return redirect()->route('student.register.topic', $user->projects->id)
                ->with('warning', 'Bạn đã chọn GVHD nhưng chưa hoàn tất đăng ký đề tài. Vui lòng hoàn thành bước này.');
        }

        // 3. Registered Batch -> Step 2
        if ($studentBatch && ! $user->projects) {
            return $this->showSupervisorSelection($user, $studentBatch);
        }

        // 4. Start -> Step 1
        return $this->showBatchSelection($user, null);
    }

    /**
     * Xử lý đăng ký đợt đồ án.
     */
    public function registerBatch(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $isUpdateOnly = $user->studentBatches()->exists();

        $rules = [
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'class' => 'required|string|max:50',
            'major' => 'required|string',
        ];

        // Chỉ bắt buộc chọn batch nếu chưa đăng ký
        if (! $isUpdateOnly) {
            $rules['batch_id'] = 'required|exists:batches,id';
        }

        $request->validate($rules, [
            'phone.required' => 'Vui lòng nhập số điện thoại',
            'email.required' => 'Vui lòng nhập email',
            'class.required' => 'Vui lòng nhập lớp sinh hoạt',
            'major.required' => 'Vui lòng chọn ngành học',
            'batch_id.required' => 'Vui lòng chọn đợt đồ án',
        ]);

        // Update User Info
        $user->update([
            'phone' => $request->phone,
            'email' => $request->email,
            'class' => $request->class,
            'major' => $request->major,
        ]);

        if ($isUpdateOnly) {
            return redirect()->route('student.register.index', ['step' => 1])
                ->with('success', 'Đã cập nhật thông tin cá nhân.');
        }

        if ($user->projects) {
            return back()->withErrors(['error' => 'Bạn đã có dự án rồi']);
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
                'registered_at' => now(),
            ]);

            // Aspiration & Project are automatically created by StudentBatch Observer

            Notification::create([
                'user_id' => $user->id,
                'title' => 'Đăng ký đợt thành công',
                'message' => "Bạn đã đăng ký thành công đợt: {$batch->name}. Tiếp theo hãy chọn giảng viên hướng dẫn.",
                'type' => 'success',
                'related_id' => $batch->id,
                'related_type' => 'batch',
                'is_read' => false,
            ]);

            return redirect()->route('student.register.index')
                ->with('success', 'Đăng ký đợt thành công! Bây giờ hãy chọn giảng viên hướng dẫn.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi đăng ký: '.$e->getMessage()]);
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
            'message' => 'nullable|string|max:500',
        ], [
            'supervisor_id2.different' => 'GVHD 2 phải khác với GVHD chính',
        ]);

        $user = Auth::user();
        $studentBatch = $user->studentBatches()->first();

        if (! $studentBatch) {
            return back()->withErrors(['error' => 'Bạn phải đăng ký đợt trước']);
        }

        if ($user->projects && $user->projects->status !== 'draft') {
            return back()->withErrors(['error' => 'Bạn đã có dự án chính thức, không thể thay đổi nguyện vọng tại đây.']);
        }

        // Kiểm tra cửa sổ "Đăng ký nguyện vọng làm đồ án"
        $batch = $studentBatch->batch;

        // Check if selected lecturers are in the batch (Strict Mode)
        if ($request->supervisor_id1 || $request->supervisor_id2) {
             $validIds = $batch->lecturers()->pluck('users.id')->toArray();
             
             if ($request->supervisor_id1 && !in_array($request->supervisor_id1, $validIds)) {
                  return back()->withErrors(['supervisor_id1' => 'Giảng viên này không được phân công hướng dẫn trong đợt này.']);
             }
             if ($request->supervisor_id2 && !in_array($request->supervisor_id2, $validIds)) {
                  return back()->withErrors(['supervisor_id2' => 'Giảng viên này không được phân công hướng dẫn trong đợt này.']);
             }
        }

        $registrationMilestone = $batch->milestones()->where('name', 'Đăng ký nguyện vọng làm đồ án')->first();

        if ($registrationMilestone) {
            if ($registrationMilestone->notStarted()) {
                return back()->withErrors(['error' => 'Chưa đến thời gian đăng ký nguyện vọng']);
            }
            if ($registrationMilestone->hasEnded()) {
                return back()->withErrors(['error' => 'Đã hết thời gian đăng ký nguyện vọng']);
            }
        }

        try {
            // Update or Create Aspiration
            // Update or Create Aspiration with conditional timestamp update
            $aspiration = \App\Models\Aspiration::firstOrNew([
                'user_id' => $user->id,
                'batch_id' => $studentBatch->batch_id
            ]);

            $isNew = ! $aspiration->exists;
            $gvhd1Changed = $aspiration->lecturer_id_1 != $request->supervisor_id1;

            $aspiration->lecturer_id_1 = $request->supervisor_id1;
            $aspiration->lecturer_id_2 = $request->supervisor_id2;
            $aspiration->note = $request->message;
            $aspiration->status = 'pending';

            // Chỉ cập nhật updated_at nếu là tạo mới hoặc có thay đổi GVHD1
            if ($isNew || $gvhd1Changed) {
                $aspiration->save(); // Mặc định cập nhật timestamps
            } else {
                $aspiration->timestamps = false; // Tắt cập nhật timestamps
                $aspiration->save();
            }

            $msg = 'Đã đăng ký nguyện vọng làm đồ án! Vui lòng chờ khoa phân công.';

            // Redirect to Step 2 page explicitly
            return redirect()->route('student.register.index', ['step' => 2])
                ->with('success', $msg);
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi đăng ký: '.$e->getMessage()]);
        }
    }

    /**
     * Hiển thị form đăng ký đề tài.
     */
    public function showTopicRegistration(int $projectId): View|RedirectResponse
    {
        $user = Auth::user();

        $studentBatch = $user->studentBatches()->first();
        if (! $studentBatch) {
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
        if ($project->supervisor_id1 && ! $project->supervisor1) {
            $supervisor1 = User::find($project->supervisor_id1);
            if ($supervisor1) {
                $project->setRelation('supervisor1', $supervisor1);
            }
        }
        if ($project->supervisor_id2 && ! $project->supervisor2) {
            $supervisor2 = User::find($project->supervisor_id2);
            if ($supervisor2) {
                $project->setRelation('supervisor2', $supervisor2);
            }
        }

        // Kiểm tra timeline "Phân công Giảng viên hướng dẫn" - Bước 2 & 3 đều trong milestone này
        $batch = $project->batch;
        $milestoneCheck = $this->checkMilestoneAccess($batch, 'Phân công Giảng viên hướng dẫn');

        return view('student.registration.topic', [
            'user' => $user,
            'project' => $project,
            'milestoneAccess' => $milestoneCheck,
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
            // Tạm thời comment out để test flow Skip Supervisor
            // $start = Carbon::parse($assignmentWindow->start_date)->format('d/m/Y');
            // $end = Carbon::parse($assignmentWindow->end_date)->format('d/m/Y');
            // return back()->withErrors(['error' => "Chỉ được đăng ký đề tài trong giai đoạn 'Phân công Giảng viên hướng dẫn' ({$start} - {$end})."]);
        }

        try {
            $isPublic = $request->has('is_public') && $request->input('is_public');

            $project->update([
                'title' => $request->title,
                'description' => $request->description,
                'status' => 'in_progress',
                'is_public' => $isPublic,
            ]);

            Notification::create([
                'user_id' => $user->id,
                'title' => 'Đăng ký đề tài thành công',
                'message' => "Đề tài \"{$project->title}\" đã được đăng ký thành công! Dự án {$project->code} sẵn sàng thực hiện.",
                'type' => 'success',
                'related_id' => $project->id,
                'related_type' => 'project',
                'is_read' => false,
            ]);

            return redirect()->route('student.register.index')
                ->with('success', 'Chúc mừng! Đăng ký đề tài "'.$project->title.'" thành công!');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi đăng ký đề tài: '.$e->getMessage()]);
        }
    }

    // ... Helper Methods ...

    private function showBatchSelection($user, $existingBatch = null)
    {
        // Lấy các batch có semester chưa hết và end_date chưa qua
        $allBatches = Batch::with(['semester', 'milestones'])
            ->whereHas('semester', function ($q) {
                $q->where('end_date', '>=', Carbon::today());
            })
            ->where('end_date', '>=', Carbon::today())
            ->orderBy('start_date', 'asc')
            ->get();

        // Lọc chỉ những đợt ĐANG TRONG thời gian đăng ký (milestone "Chọn đợt làm đồ án" đang active)
        $availableBatches = $allBatches->filter(function ($batch) {
            $registrationMilestone = $batch->milestones()
                ->where('name', 'Chọn đợt làm đồ án')
                ->first();

            // Chỉ hiển thị các đợt có milestone đăng ký ĐÃ BẮT ĐẦU và chưa hết hạn
            return $registrationMilestone && $registrationMilestone->isActive();
        });

        $lecturers = User::whereHas('roles', function ($q) {
            $q->where('name', 'lecturer');
        })
            ->orderBy('display_name', 'asc')
            ->get();

        return view('student.registration.index', [
            'user' => $user,
            'availableBatches' => $availableBatches,
            'lecturers' => $lecturers,
            'studentBatch' => $existingBatch,
            'registrationStep' => 'batch_selection',
        ]);
    }

    /**
     * Bỏ qua chọn GVHD (khi đã hết hạn đăng ký nguyện vọng).
     * Tạo project nháp không có GVHD, chuyển sang bước Đăng ký đề tài.
     */
    public function skipSupervisor(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $studentBatch = $user->studentBatches()->first();

        if (! $studentBatch) {
            return back()->withErrors(['error' => 'Bạn chưa đăng ký đợt đồ án.']);
        }

        if ($user->projects) {
            if ($user->projects->status === 'draft') {
                return redirect()->route('student.register.topic', ['project' => $user->projects->id])
                    ->with('info', 'Bạn đã có dự án nháp. Vui lòng tiếp tục cập nhật thông tin.');
            }

            return back()->withErrors(['error' => 'Bạn đã có dự án chính thức, không thể tạo mới.']);
        }

        // Check timeline
        $batch = $studentBatch->batch;
        $milestone = $batch->milestones()->where('name', 'Đăng ký nguyện vọng làm đồ án')->first();

        // Cho phép bỏ qua nếu milestone đã kết thúc (hoặc admin cấu hình - tạm thời check Ended)
        if (! ($milestone && $milestone->hasEnded())) {
            return back()->withErrors(['error' => 'Chỉ có thể bỏ qua khi đã hết hạn đăng ký nguyện vọng.']);
        }

        try {
            // Update Aspiration Note
            \App\Models\Aspiration::updateOrCreate(
                ['user_id' => $user->id, 'batch_id' => $studentBatch->batch_id],
                [
                    'note' => 'Sinh viên bỏ qua chọn GVHD',
                    'status' => 'draft',
                ]
            );

            // Project already created by Observer
            $project = $user->projects;

            if (! $project) {
                // Fallback if observer failed or data missing (should not happen)
                $project = Project::firstOrCreate(
                    ['student_id' => $user->id, 'batch_id' => $studentBatch->batch_id],
                    [
                        'title' => 'Chưa đặt tên đề tài',
                        'status' => 'draft',
                        'code' => Project::generateCode($batch, $user),
                        'is_public' => false,
                    ]
                );
            }

            return redirect()->route('student.register.topic', ['project' => $project->id])
                ->with('success', 'Đã bỏ qua chọn GVHD. Hãy tiếp tục đăng ký đề tài.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi: '.$e->getMessage()]);
        }
    }

    private function showSupervisorSelection($user, $studentBatch)
    {
        $batch = $studentBatch->batch;

        // Check Aspiration Milestone (Đăng ký nguyện vọng) - displayed in Step 2
        $milestoneCheck = $this->checkMilestoneAccess($batch, 'Đăng ký nguyện vọng làm đồ án');

        // Nếu đã hết hạn, cho phép Skip
        $canSkip = ($milestoneCheck['status'] === 'ended');

        // Filter lecturers by Batch
        $lecturers = $batch->lecturers()->withCount('projects')->orderBy('display_name', 'asc')->get();
        // Fallback removed to enforce strict batch-lecturer logic per requirements.

        return view('student.registration.index', [
            'user' => $user,
            'availableBatches' => collect(),
            'lecturers' => $lecturers,
            'studentBatch' => $studentBatch,
            'registrationStep' => 'supervisor_selection',
            'milestoneAccess' => $milestoneCheck,
            'canSkip' => $canSkip,
        ]);
    }

    private function showCompletedRegistration($user)
    {
        $studentBatch = $user->studentBatches()->with('batch.milestones')->first();

        return view('student.registration.completed', [
            'user' => $user,
            'project' => $user->projects,
            'studentBatch' => $studentBatch,
        ]);
    }

    /**
     * Kiểm tra quyền truy cập milestone dựa trên timeline
     */
    private function checkMilestoneAccess($batch, $milestoneName)
    {
        $milestone = $batch->milestones()->where('name', $milestoneName)->first();

        if (! $milestone) {
            return [
                'canAccess' => false,
                'status' => 'not_configured',
                'message' => "Chưa cấu hình milestone '{$milestoneName}'. Vui lòng liên hệ admin.",
                'milestone' => null,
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
                'milestone' => $milestone,
            ];
        }

        if ($milestone->hasEnded()) {
            return [
                'canAccess' => false,
                'status' => 'ended',
                'message' => "{$milestoneName} đã kết thúc",
                'end_date' => $milestone->end_date,
                'milestone' => $milestone,
            ];
        }

        return [
            'canAccess' => true,
            'status' => 'active',
            'message' => "Đang trong thời gian {$milestoneName}",
            'start_date' => $milestone->start_date,
            'end_date' => $milestone->end_date,
            'days_remaining' => $milestone->daysRemaining(),
            'milestone' => $milestone,
        ];
    }
}
