<?php

namespace App\Http\Controllers\Web\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegistrationController extends Controller
{
    /**
     * Hiển thị trang đăng ký với ENHANCED VALIDATION và STEP RECOVERY - FIX LOGIC FOR ALL COMPLETED STATUSES
     */
    public function showRegistration()
    {
        $user = Auth::user();
        
        // Load tất cả relationships cần thiết
        $user->load([
            'studentBatches.batch.milestones',
            'projects.supervisor1',
            'projects.supervisor2',
            'projects.batch'
        ]);

        // STEP VALIDATION và AUTO RECOVERY - SỬA LẠI LOGIC CHO TẤT CẢ TRẠNG THÁI ĐÃ HOÀN TẤT
        
        // ✅ BƯỚC 1: KIỂM TRA ĐÃ HOÀN TẤT CHƯA - BẤT KỲ TRẠNG THÁI NÀO KHÁC 'draft'
        if ($user->projects && $user->projects->status !== 'draft') {
            \Log::info("Student {$user->username} has completed project with status: {$user->projects->status}");
            
            // TẤT CẢ TRẠNG THÁI KHÁC 'draft' ĐỀU ĐƯỢC COI LÀ ĐÃ HOÀN TẤT
            $completedStatuses = ['in_progress', 'completed', 'graded', 'archived'];
            
            if (in_array($user->projects->status, $completedStatuses)) {
                return $this->showCompletedRegistration($user);
            }
        }

        // ⚠️ BƯỚC 2: CÓ PROJECT NHƯNG VẪN Ở TRẠNG THÁI DRAFT (đã chọn GVHD nhưng chưa đăng ký đề tài)
        if ($user->projects && $user->projects->status === 'draft') {
            \Log::info("Student {$user->username} has draft project, redirecting to topic registration");
            return redirect()->route('student.register.topic', $user->projects->id)
                            ->with('warning', 'Bạn đã chọn GVHD nhưng chưa hoàn tất đăng ký đề tài. Vui lòng hoàn thành bước này.');
        }

        // ⚠️ BƯỚC 3: KIỂM TRA ĐÃ ĐĂNG KÝ ĐỢT NHƯNG CHƯA CÓ PROJECT (đã đăng ký đợt nhưng chưa chọn GVHD)
        $studentBatch = $user->studentBatches()->with('batch.milestones')->first();
        if ($studentBatch && !$user->projects) {
            \Log::info("Student {$user->username} has registered batch but no project yet");
            return $this->showSupervisorSelection($user, $studentBatch);
        }

        // ⚠️ BƯỚC 4: CHƯA ĐĂNG KÝ GÌ CẢ - hiển thị trang chọn đợt
        \Log::info("Student {$user->username} has not registered anything, showing batch selection");
        return $this->showBatchSelection($user);
    }

    /**
     * Đăng ký đợt đồ án
     */
    public function registerBatch(Request $request)
    {
        $request->validate([
            'batch_id' => 'required|exists:batches,id'
        ]);

        $user = Auth::user();
        
        // Check if already has project
        if ($user->projects) {
            return back()->withErrors(['error' => 'Bạn đã có dự án rồi']);
        }

        // Check if already registered for any batch
        $existingRegistration = $user->studentBatches()->first();
        if ($existingRegistration) {
            return back()->withErrors(['error' => 'Bạn đã đăng ký đợt đồ án rồi']);
        }

        // Check if batch is still open for registration
        $batch = \App\Models\Batch::findOrFail($request->batch_id);
        $registrationMilestone = $batch->milestones()
                                      ->where('name', 'Chọn đợt làm đồ án')
                                      ->first();

        if ($registrationMilestone && now()->gt($registrationMilestone->end_date)) {
            return back()->withErrors(['error' => 'Thời gian đăng ký đợt này đã hết']);
        }

        try {
            // CHỈ ĐĂNG KÝ ĐỢT - CHƯA TẠO PROJECT
            \App\Models\StudentBatch::create([
                'student_id' => $user->id,
                'batch_id' => $request->batch_id,
                'registered_at' => now()
            ]);

            // Create notification
            \App\Models\Notification::create([
                'user_id' => $user->id,
                'title' => 'Đăng ký đợt thành công',
                'message' => "Bạn đã đăng ký thành công đợt: {$batch->name}. Tiếp theo hãy chọn giảng viên hướng dẫn.",
                'type' => 'success',
                'related_id' => $batch->id,
                'related_type' => 'batch',
                'is_read' => false
            ]);

            \Log::info("Student {$user->username} registered for batch {$batch->code}");

            // REDIRECT VỀ REGISTRATION PAGE -> SẼ TỰ ĐỘNG HIỂN THỊ BƯỚC 2
            return redirect()->route('student.register.index')
                            ->with('success', 'Đăng ký đợt thành công! Bây giờ hãy chọn giảng viên hướng dẫn.');
            
        } catch (\Exception $e) {
            \Log::error("Error registering student for batch: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi đăng ký: ' . $e->getMessage()]);
        }
    }

    /**
     * Đăng ký GVHD - BỎ SUPERVISOR REQUEST SYSTEM, TẠO PROJECT TRỰC TIẾP
     */
    public function registerSupervisor(Request $request)
    {
        $request->validate([
            'supervisor_id1' => 'nullable|exists:users,id',
            'supervisor_id2' => 'nullable|exists:users,id|different:supervisor_id1',
            'message' => 'nullable|string|max:500'
        ], [
            'supervisor_id2.different' => 'GVHD 2 phải khác với GVHD chính'
        ]);

        $user = Auth::user();
        
        // Check if user has registered for a batch
        $studentBatch = $user->studentBatches()->first();
        if (!$studentBatch) {
            return back()->withErrors(['error' => 'Bạn phải đăng ký đợt trước']);
        }

        // Check if user already has project
        if ($user->projects) {
            return back()->withErrors(['error' => 'Bạn đã có dự án rồi']);
        }

        try {
            // FIX: TẠO PROJECT VÀ ASSIGN SUPERVISOR TRỰC TIẾP - KHÔNG CẦN THÔNG BÁO
            $project = \App\Models\Project::create([
                'batch_id' => $studentBatch->batch_id,
                'student_id' => $user->id,
                'supervisor_id1' => $request->supervisor_id1, // ASSIGN TRỰC TIẾP
                'supervisor_id2' => $request->supervisor_id2, // ASSIGN TRỰC TIẾP
                'code' => $this->generateProjectCode($studentBatch->batch),
                'title' => 'Đang cập nhật đề tài',
                'description' => 'Đề tài sẽ được cập nhật sau khi sinh viên điền thông tin',
                'status' => 'draft'
            ]);

            // CHỈ TẠO NOTIFICATION CHO SINH VIÊN - KHÔNG THÔNG BÁO CHO GVHD
            \App\Models\Notification::create([
                'user_id' => $user->id,
                'title' => 'Đã tạo dự án thành công',
                'message' => "Dự án {$project->code} đã được tạo với giảng viên hướng dẫn. Bạn có thể tiếp tục đăng ký đề tài.",
                'type' => 'success',
                'related_id' => $project->id,
                'related_type' => 'project',
                'is_read' => false
            ]);

            \Log::info("Student {$user->username} created project {$project->code} with direct supervisor assignment");

            // CHUYỂN THẲNG SANG TOPIC REGISTRATION
            return redirect()->route('student.register.topic', $project->id)
                            ->with('success', 'Đã chọn giảng viên hướng dẫn thành công! Bây giờ hãy đăng ký đề tài.');
                            
        } catch (\Exception $e) {
            \Log::error("Error creating project with supervisors: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi tạo dự án: ' . $e->getMessage()]);
        }
    }

    /**
     * ENHANCED: Hiển thị form đăng ký đề tài với validation - FIX SUPERVISOR CHECK
     */
    public function showTopicRegistration($projectId)
    {
        $user = Auth::user();
        
        // VALIDATION: Check student has completed previous steps
        $studentBatch = $user->studentBatches()->first();
        if (!$studentBatch) {
            return redirect()->route('student.register.index')
                            ->withErrors(['error' => 'Bạn chưa đăng ký đợt đồ án. Vui lòng bắt đầu từ bước 1.']);
        }

        // FIX: Load project with relationships và DEFENSIVE NULL CHECKING
        $project = \App\Models\Project::with(['supervisor1', 'supervisor2', 'batch', 'student'])
                                     ->where('student_id', $user->id)
                                     ->findOrFail($projectId);

        // Check if project is still in draft
        if ($project->status !== 'draft') {
            return redirect()->route('student.dashboard')
                            ->with('info', 'Đề tài đã được đăng ký. Không thể chỉnh sửa.');
        }

        // Verify project belongs to student's batch
        if ($project->batch_id !== $studentBatch->batch_id) {
            return redirect()->route('student.register.index')
                            ->withErrors(['error' => 'Dự án không thuộc đợt đã đăng ký của bạn.']);
        }

        // FIX: DEFENSIVE CHECK cho supervisor relationships
        if (!$project->supervisor1 && $project->supervisor_id1) {
            \Log::warning("Project {$project->id} has supervisor_id1 = {$project->supervisor_id1} but supervisor1 relationship is null");
            
            // Try to manually load supervisor
            $supervisor1 = \App\Models\User::find($project->supervisor_id1);
            if (!$supervisor1) {
                \Log::error("Supervisor with ID {$project->supervisor_id1} not found in database");
                return redirect()->route('student.register.index')
                                ->withErrors(['error' => 'Lỗi dữ liệu: Giảng viên hướng dẫn không tồn tại. Vui lòng liên hệ admin.']);
            }
            
            // Manually set relationship
            $project->setRelation('supervisor1', $supervisor1);
        }

        if (!$project->supervisor2 && $project->supervisor_id2) {
            \Log::warning("Project {$project->id} has supervisor_id2 = {$project->supervisor_id2} but supervisor2 relationship is null");
            
            // Try to manually load supervisor2
            $supervisor2 = \App\Models\User::find($project->supervisor_id2);
            if (!$supervisor2) {
                \Log::error("Supervisor2 with ID {$project->supervisor_id2} not found in database");
                return redirect()->route('student.register.index')
                                ->withErrors(['error' => 'Lỗi dữ liệu: Giảng viên hướng dẫn phụ không tồn tại. Vui lòng liên hệ admin.']);
            }
            
            // Manually set relationship
            $project->setRelation('supervisor2', $supervisor2);
        }

        \Log::info("Loading topic registration for project {$project->id}", [
            'student_id' => $user->id,
            'supervisor1_id' => $project->supervisor_id1,
            'supervisor2_id' => $project->supervisor_id2,
            'supervisor1_loaded' => $project->supervisor1 ? true : false,
            'supervisor2_loaded' => $project->supervisor2 ? true : false
        ]);

        return view('student.registration.topic', compact('user', 'project'));
    }

    /**
     * Enhanced: Xử lý đăng ký đề tài - CHO PHÉP FLEXIBLE TIMELINE
     */
    public function registerTopic(Request $request, $projectId)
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
        
        $project = \App\Models\Project::where('student_id', $user->id)
                                     ->where('status', 'draft')
                                     ->findOrFail($projectId);

        try {
            // FIX: XỬ LÝ is_public CHECKBOX
            $isPublic = $request->has('is_public') && $request->input('is_public') ? true : false;
            
            // CẬP NHẬT ĐỀ TÀI - KHÔNG CẦN VALIDATE TIMELINE
            $project->update([
                'title' => $request->title,
                'description' => $request->description,
                'status' => 'in_progress', // CHUYỂN THÀNH IN_PROGRESS
                'is_public' => $isPublic
            ]);

            // Notification
            \App\Models\Notification::create([
                'user_id' => $user->id,
                'title' => 'Đăng ký đề tài thành công',
                'message' => "Đề tài \"{$project->title}\" đã được đăng ký thành công! Dự án {$project->code} sẵn sàng thực hiện.",
                'type' => 'success',
                'related_id' => $project->id,
                'related_type' => 'project',
                'is_read' => false
            ]);

            \Log::info("Student {$user->username} registered topic for project {$project->code}");

            return redirect()->route('student.register.index')
                            ->with('success', 'Chúc mừng! Đăng ký đề tài "' . $project->title . '" thành công!');
                            
        } catch (\Exception $e) {
            \Log::error("Error registering topic: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi đăng ký đề tài: ' . $e->getMessage()]);
        }
    }

    // PRIVATE HELPER METHODS
    private function showBatchSelection($user)
    {
        $availableBatches = \App\Models\Batch::with(['semester', 'milestones'])
                                           ->whereHas('semester', function($q) {
                                               $q->where('end_date', '>=', now());
                                           })
                                           ->where('end_date', '>=', now())
                                           ->orderBy('start_date', 'asc')
                                           ->get();

        $lecturers = \App\Models\User::whereHas('roles', function($q) {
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
        $lecturers = \App\Models\User::whereHas('roles', function($q) {
                                       $q->where('name', 'lecturer');
                                   })
                                   ->orderBy('display_name', 'asc')
                                   ->get();

        return view('student.registration.index', [
            'user' => $user,
            'availableBatches' => collect(),
            'lecturers' => $lecturers,
            'studentBatch' => $studentBatch,
            'registrationStep' => 'supervisor_selection'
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
        $lastProject = \App\Models\Project::where('batch_id', $batch->id)
                                        ->orderBy('id', 'desc')
                                        ->first();
        
        $nextNumber = $lastProject ? ((int) substr($lastProject->code, -3)) + 1 : 1;
        
        return "DATN-{$year}-" . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }
}