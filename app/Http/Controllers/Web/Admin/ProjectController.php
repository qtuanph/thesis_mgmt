<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Milestone;
use App\Models\Notification;
use App\Models\Project;
use App\Models\PublicProject;
use App\Models\Semester;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    /**
     * Display listing of all projects với enhanced filtering
     */
    public function index(Request $request)
    {
        $query = Project::with(['student', 'supervisor1', 'supervisor2', 'batch.semester', 'submissions.milestone']);

        // Default to current semester if not specified
        $currentSemester = Semester::where('start_date', '<=', now())
            ->where('end_date', '>=', now())
            ->first();

        // If no current semester found, fallback to the latest one
        if (! $currentSemester) {
            $currentSemester = Semester::orderBy('start_date', 'desc')->first();
        }

        $semesterId = $request->input('semester_id');

        // If no semester request AND no batch request, default to current semester
        if (! $request->has('semester_id') && ! $request->has('batch_id')) {
            $semesterId = $currentSemester ? $currentSemester->id : null;
        }

        // Filter by semester if selected (and no specific batch overrides it implicitly, though we can enforce both)
        if ($semesterId) {
            $query->whereHas('batch', function ($q) use ($semesterId) {
                $q->where('semester_id', $semesterId);
            });
        }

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
            $query->where(function ($q) use ($request) {
                $q->where('supervisor_id1', $request->supervisor_id)
                    ->orWhere('supervisor_id2', $request->supervisor_id);
            });
        }

        // Search by student name or project title
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('code', 'LIKE', "%{$search}%")
                    ->orWhereHas('student', function ($q2) use ($search) {
                        $q2->where('display_name', 'LIKE', "%{$search}%")
                            ->orWhere('username', 'LIKE', "%{$search}%");
                    });
            });
        }

        // Sort by Status (Completed -> In Progress) then by newest
        $projects = $query->orderByRaw("FIELD(status, 'completed', 'graded', 'archived', 'submitted', 'in_progress', 'approved', 'pending', 'draft', 'rejected')")
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        // Get filter options
        $semesters = Semester::orderBy('start_date', 'desc')->get();

        // Batches should be filtered by selected semester
        $batchesQuery = Batch::with('semester')->orderBy('start_date', 'desc');
        if ($semesterId) {
            $batchesQuery->where('semester_id', $semesterId);
        }
        $batches = $batchesQuery->get();
        $supervisors = User::whereHas('roles', function ($q) {
            $q->where('name', 'lecturer');
        })->orderBy('display_name', 'asc')->get();

        $statuses = [
            'draft' => 'Nháp',
            'in_progress' => 'Đang thực hiện',
            'submitted' => 'Đã nộp',
            'graded' => 'Đã chấm điểm',
            'completed' => 'Hoàn thành',
            'archived' => 'Lưu trữ',
        ];

        // Enhanced statistics
        $stats = [
            'total' => Project::count(),
            'in_progress' => Project::where('status', 'in_progress')->count(),
            'completed' => Project::where('status', 'completed')->count(),
            'graded' => Project::whereNotNull('final_grade')->count(),
            'with_submissions' => Project::whereHas('submissions')->count(),
        ];

        return view('admin.projects.index', compact('projects', 'batches', 'supervisors', 'statuses', 'stats', 'semesters', 'semesterId'));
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
            'submissions' => function ($query) {
                $query->orderBy('submitted_at', 'desc');
            },
        ])->findOrFail($id);

        // Calculate project statistics
        $projectStats = [
            'total_submissions' => $project->submissions->count(),
            'graded_submissions' => $project->submissions->whereNotNull('grade')->count(),
            'average_grade' => $project->submissions->whereNotNull('grade')->avg('grade'),
            'latest_submission' => $project->submissions->first()?->submitted_at,
            'completion_rate' => $this->calculateCompletionRate($project),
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

        // KIỂM TRA MILESTONE "Cập nhật điểm"
        $gradingMilestone = Milestone::where('batch_id', $project->batch_id)
            ->whereIn('name', ['Cập nhật điểm', 'Cập nhật điểm từ hội đồng'])
            ->first();

        if ($gradingMilestone) {
            if ($gradingMilestone->notStarted()) {
                $start = Carbon::parse($gradingMilestone->start_date)->format('d/m/Y');

                return back()->withErrors([
                    'final_grade' => "⏳ Chưa đến thời gian chấm điểm! Milestone '{$gradingMilestone->name}' sẽ bắt đầu sau {$gradingMilestone->daysUntilStart()} ngày (từ {$start})",
                ])->withInput();
            }

            if ($gradingMilestone->hasEnded()) {
                $end = Carbon::parse($gradingMilestone->end_date)->format('d/m/Y');

                return back()->withErrors([
                    'final_grade' => "❌ Đã hết thời gian chấm điểm! Milestone '{$gradingMilestone->name}' đã kết thúc ngày {$end}",
                ])->withInput();
            }
        }

        // KIỂM TRA ĐỦ 3 BÀI NỘP TRƯỚC KHI CHẤM ĐIỂM
        if (! $project->canBeGraded()) {
            $missingSubmissions = $project->missing_submissions;
            $missingText = implode(', ', $missingSubmissions);

            return back()->withErrors([
                'final_grade' => "❌ Không thể chấm điểm! Sinh viên chưa nộp đủ bài. Còn thiếu: {$missingText}. Vui lòng thông báo sinh viên nộp đầy đủ trước khi chấm điểm.",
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
            'is_read' => false,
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
                'is_read' => false,
            ]);
        }

        return redirect()->route('admin.projects.show', $id)
            ->with('success', 'Cập nhật điểm thành công! Điểm: '.$finalGrade.'/10. Đã thông báo cho sinh viên và giảng viên hướng dẫn.');
    }

    /**
     * Delete/Reset the grade for a project.
     *
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
    public function deleteGrade($id)
    {
        $project = Project::findOrFail($id);

        if ($project->final_grade === null) {
            return back()->with('warning', '⚠️ Đồ án này chưa có điểm để xóa.');
        }

        try {
            DB::beginTransaction();

            // 1. Reset grade
            $project->update(['final_grade' => null]);

            // 2. Revert status based on submissions
            // Usually returns to 'submitted' if submissions exist
            $project->updateStatusBasedOnSubmissions();

            // 3. Remove from Public Library if exists
            // Because ungraded projects cannot be public
            $publicProject = PublicProject::where('project_id', $project->id)->first();
            if ($publicProject) {
                $publicProject->delete();
                // Note: file is linked to original submission, so we don't delete the file physically here
                // unless we want to clean up. But logic says public project references original file path.
                // So deleting the record is enough.
            }

            DB::commit();

            return back()->with('success', '✅ Đã xóa điểm và cập nhật trạng thái đồ án.\nĐồ án đã được gỡ khỏi thư viện công khai (nếu có).');

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('DeleteGrade Error: '.$e->getMessage());

            return back()->with('error', '❌ Lỗi khi xóa điểm: '.$e->getMessage());
        }
    }

    /**
     * Update project supervisor
     */
    public function updateSupervisor(Request $request, $id)
    {
        $request->validate([
            'supervisor_id1' => 'nullable|exists:users,id',
            'supervisor_id2' => 'nullable|exists:users,id|different:supervisor_id1',
        ]);

        $project = Project::findOrFail($id);
        $batch = $project->batch;
        $batchLecturerIds = $batch->lecturers()->pluck('users.id')->toArray();

        // Verify supervisors are lecturers AND in the batch
        if ($request->supervisor_id1) {
            if (! in_array($request->supervisor_id1, $batchLecturerIds)) {
                return back()->withErrors(['supervisor_id1' => 'Giảng viên 1 không thuộc danh sách giảng viên của đợt này.']);
            }
        }

        if ($request->supervisor_id2) {
            if (! in_array($request->supervisor_id2, $batchLecturerIds)) {
                return back()->withErrors(['supervisor_id2' => 'Giảng viên 2 không thuộc danh sách giảng viên của đợt này.']);
            }
        }

        // Determine status: in_progress if has supervisor, draft if not
        $status = $request->supervisor_id1 ? 'in_progress' : 'draft';

        $project->update([
            'supervisor_id1' => $request->supervisor_id1,
            'supervisor_id2' => $request->supervisor_id2,
            'status' => $status,
        ]);

        return redirect()->route('admin.projects.show', $id)
            ->with('success', 'Cập nhật giảng viên hướng dẫn thành công!');
    }

    /**
     * CHUYỂN DỰ ÁN SANG PUBLIC LIBRARY - FIXED VERSION với ERROR HANDLING
     */
    public function moveToPublic(Request $request, $id)
    {
        try {
            $project = Project::with([
                'student',
                'supervisor1',
                'supervisor2',
                'batch.semester',
                'submissions.milestone',
            ])->findOrFail($id);

            // ==================== VALIDATION ====================

            // 1. Đã tồn tại trong public chưa
            if (PublicProject::where('project_id', $project->id)->exists()) {
                return back()->with('warning', '⚠️ Đồ án này đã có trong thư viện công khai rồi!');
            }

            // 2. Kiểm tra điểm số
            if ($project->final_grade === null) {
                return back()->with('error', '❌ Không thể chuyển! Đồ án chưa được chấm điểm.');
            }

            if ($project->final_grade < 7.0) {
                return back()->with('error', "❌ Không thể chuyển! Điểm số phải >= 7.0 (hiện tại: {$project->final_grade}/10)");
            }

            // 3. Kiểm tra có submission không
            if ($project->submissions->count() === 0) {
                return back()->with('error', '❌ Không thể chuyển! Đồ án chưa có bài nộp nào.');
            }

            // 4. Tìm file "Đề cương" để tham khảo
            $outlineSubmission = $project->submissions
                ->filter(function ($s) {
                    return $s->milestone && (
                        str_contains(strtolower($s->milestone->name), 'đề cương') ||
                        str_contains(strtolower($s->milestone->name), 'de cuong')
                    );
                })
                ->first();

            // Nếu không có file "Đề cương", lấy submission đầu tiên
            if (! $outlineSubmission) {
                $outlineSubmission = $project->submissions->first();
            }

            if (! $outlineSubmission || ! $outlineSubmission->file_path) {
                return back()->with('error', '❌ Không thể chuyển! Không tìm thấy file đề cương để tham khảo.');
            }

            // Lấy đường dẫn file
            $filePath = $outlineSubmission->file_path;

            // 5. Kiểm tra is_public flag
            if (! $project->is_public) {
                return back()->with('error', '❌ Không thể chuyển! Sinh viên chưa đồng ý công khai đồ án này.');
            }

            // ==================== TẠO PUBLIC PROJECT ====================

            DB::beginTransaction();

            try {
                // Chuẩn bị dữ liệu
                $publicProjectData = [
                    'project_id' => $project->id,
                    'title' => $project->title,
                    'description' => $project->description ?? 'Đồ án tốt nghiệp',
                    'student_name' => $project->student->display_name ?? $project->student->username,
                    'supervisor1_name' => $project->supervisor1 ? ($project->supervisor1->display_name ?? $project->supervisor1->username) : null,
                    'supervisor2_name' => $project->supervisor2 ? ($project->supervisor2->display_name ?? $project->supervisor2->username) : null,
                    'major' => $project->student->major ?? 'Công nghệ thông tin',
                    'student_class' => $project->student->class ?? null,
                    'year' => $project->batch && $project->batch->semester ? $project->batch->semester->academic_year : date('Y'),
                    'final_grade' => $project->final_grade,
                    'file_path' => $filePath,  // Đường dẫn file gốc (không tạo ZIP)
                    'views_count' => 0,
                    'downloads_count' => 0,
                    'added_at' => now(),
                ];

                \Log::info('PUBLIC PROJECT DATA: ', $publicProjectData);

                // Tạo record
                $publicProject = PublicProject::create($publicProjectData);

                // Cập nhật status đồ án
                $project->update(['status' => 'archived']);

                // Thông báo cho sinh viên
                Notification::create([
                    'user_id' => $project->student_id,
                    'title' => '🎉 Đồ án được chuyển sang thư viện công khai',
                    'message' => "Chúc mừng! Đồ án '{$project->title}' của bạn đã được chuyển sang thư viện công khai với điểm số {$project->final_grade}/10.",
                    'type' => 'success',
                    'related_id' => $publicProject->id,
                    'related_type' => 'public_project',
                    'is_read' => false,
                ]);

                // Thông báo cho giảng viên
                if ($project->supervisor1) {
                    Notification::create([
                        'user_id' => $project->supervisor1->id,
                        'title' => 'Đồ án sinh viên được công khai',
                        'message' => "Đồ án '{$project->title}' của sinh viên {$project->student->username} đã được chuyển sang thư viện công khai.",
                        'type' => 'info',
                        'related_id' => $publicProject->id,
                        'related_type' => 'public_project',
                        'is_read' => false,
                    ]);
                }

                DB::commit();

                return redirect()->route('admin.projects.show', $id)
                    ->with('success', '✅ Đã chuyển đồ án sang thư viện công khai thành công!');

            } catch (\Exception $e) {
                DB::rollback();
                \Log::error('MoveToPublic Error: '.$e->getMessage());

                return back()->with('error', '❌ Lỗi chuyển sang public: '.$e->getMessage());
            }

        } catch (\Exception $e) {
            \Log::error('MoveToPublic Outer Error: '.$e->getMessage());

            return back()->with('error', '❌ Lỗi: '.$e->getMessage());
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

                } catch (\Exception $e) {
                    // ignore copy errors for individual files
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
        $requiredMilestones = $project->batch->milestones()->whereIn('name', Project::REQUIRED_MILESTONE_NAMES)->count();

        if ($requiredMilestones == 0) {
            return 0;
        }

        $completedSubmissions = $project->submissions()->whereHas('milestone', function ($q) {
            $q->whereIn('name', Project::REQUIRED_MILESTONE_NAMES);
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

        if (! $nextDeadline) {
            return back()->withErrors(['error' => 'Không có deadline sắp tới để gửi cảnh báo']);
        }

        // Tạo thông báo cảnh báo - FIX TYPE
        Notification::create([
            'user_id' => $project->student_id,
            'title' => '⚠️ CẢNH BÁO: Chưa nộp đủ bài đồ án',
            'message' => 'Bạn chưa nộp đủ bài để được chấm điểm! Còn thiếu: '.implode(', ', $missingSubmissions).
                        ". Hạn nộp gần nhất: {$nextDeadline->name} - {$nextDeadline->end_date->format('d/m/Y')}. ".
                        'Vui lòng nộp bài đầy đủ để tránh ảnh hưởng đến kết quả học tập.',
            'type' => 'warning', // ĐÚNG TYPE - không dùng 'danger'
            'related_id' => $project->id,
            'related_type' => 'project',
            'is_read' => false,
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
            'days_before_deadline' => 'required|integer|min:1|max:30',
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
            if (! $project->canBeGraded() && $project->hasUpcomingDeadlines()) {
                $missingSubmissions = $project->missing_submissions;
                $nextDeadline = $project->next_deadline;

                if ($nextDeadline && Carbon::today()->diffInDays($nextDeadline->end_date, false) <= $request->days_before_deadline) {
                    Notification::create([
                        'user_id' => $project->student_id,
                        'title' => '📢 NHẮC NHỞ: Sắp hết hạn nộp bài đồ án',
                        'message' => 'Chú ý! Bạn chưa nộp: '.implode(', ', $missingSubmissions).
                                    ". Hạn nộp: {$nextDeadline->name} - {$nextDeadline->end_date->format('d/m/Y')} ".
                                    '(còn '.Carbon::today()->diffInDays($nextDeadline->end_date, false).' ngày). '.
                                    'Hãy nộp bài ngay để không bị trễ hạn!',
                        'type' => 'warning', // ĐÚNG TYPE - không dùng 'danger'
                        'related_id' => $project->id,
                        'related_type' => 'project',
                        'is_read' => false,
                    ]);

                    $warningsSent++;
                }
            }
        }

        return back()->with('success', "Đã gửi {$warningsSent} thông báo nhắc nhở đến sinh viên chưa nộp đủ bài!");
    }
}
