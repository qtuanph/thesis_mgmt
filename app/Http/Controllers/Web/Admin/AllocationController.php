<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspiration;
use App\Models\Batch;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AllocationController extends Controller
{
    /**
     * Display Allocation Board
     */
    public function index(Request $request)
    {
        $batches = Batch::orderBy('start_date', 'desc')->get();
        $selectedBatchId = $request->get('batch_id');
        $batch = $selectedBatchId ? Batch::findOrFail($selectedBatchId) : null;

        $students = [];
        $lecturers = [];
        $stats = [];

        if ($batch) {
            // Get all students in this batch
            $students = User::whereHas('studentBatches', function ($q) use ($batch) {
                $q->where('batch_id', $batch->id);
            })->with(['projects' => function ($q) use ($batch) {
                $q->where('batch_id', $batch->id); // Get project for this batch
            }, 'aspirations' => function ($q) use ($batch) {
                $q->where('batch_id', $batch->id);
            }])->get();

            // Get lecturers assigned to this batch
            $lecturers = $batch->lecturers()
                ->withCount(['superviseProjects1 as assigned1_count' => function ($q) use ($batch) {
                    $q->where('batch_id', $batch->id);
                }, 'superviseProjects2 as assigned2_count' => function ($q) use ($batch) {
                    $q->where('batch_id', $batch->id);
                }])->get();

            // Merge counts
            foreach ($lecturers as $lec) {
                $lec->assigned_count = $lec->assigned1_count + $lec->assigned2_count;
            }

            // Calculate stats
            $totalStudents = $students->count();
            // Assigned = Has Project AND (Has Supervisor 1 OR Has Supervisor 2)
            $assignedStudents = $students->filter(fn ($s) => $s->projects && ($s->projects->supervisor_id1 || $s->projects->supervisor_id2))->count();

            $stats = [
                'total_students' => $totalStudents,
                'assigned' => $assignedStudents,
                'unassigned' => $totalStudents - $assignedStudents,
                'lecturer_count' => $lecturers->count(),
                'avg_load' => $lecturers->count() > 0 ? round($totalStudents / $lecturers->count(), 1) : 0,
            ];
        }

        $allocationMilestone = $batch ? $batch->milestones()->where('name', 'Phân công giảng viên hướng dẫn')->first() : null;
        $canAllocate = $allocationMilestone && $allocationMilestone->isActive();

        return view('admin.allocation.index', compact('batches', 'batch', 'students', 'lecturers', 'stats', 'canAllocate', 'allocationMilestone'));
    }

    /**
     * Auto Allocation (Cào bằng / Distribute Evenly)
     */
    public function autoAssign(Request $request, $batchId)
    {
        $batch = Batch::findOrFail($batchId);

        // 1. Get stats & Lecturers from THIS BATCH
        $lecturers = $batch->lecturers;
        if ($lecturers->isEmpty()) {
            return back()->with('error', 'Chưa có giảng viên nào được thêm vào đợt này. Vui lòng thêm giảng viên vào danh sách trước khi phân công.');
        }

        $lecturerLoad = [];
        foreach ($lecturers as $lec) {
            $lecturerLoad[$lec->id] = Project::where('batch_id', $batchId)->where('supervisor_id1', $lec->id)->count();
        }

        // 2. Get All Aspirations (The Allocation Pool)
        // Including those who skipped supervisor (null aspirations)
        $aspirations = Aspiration::where('batch_id', $batchId)
            ->with(['user.projects' => function ($q) use ($batchId) {
                $q->where('batch_id', $batchId);
            }])
            ->get();

        $totalStudents = $aspirations->count();
        $limit = $lecturers->count() > 0 ? ceil($totalStudents / $lecturers->count()) : 0;

        $assignedCount = 0;

        DB::beginTransaction();
        try {
            foreach ($aspirations as $aspiration) {
                $student = $aspiration->user;
                if (! $student) {
                    continue;
                }

                // Check existing project
                // Assuming 'projects' is hasOne based on RegistrationController usage
                $currentProject = $student->projects;

                // If student already has a FINALIZED project (not draft), skip them
                if ($currentProject && $currentProject->status !== 'draft') {
                    if ($aspiration->status !== 'approved') {
                        $aspiration->update(['status' => 'approved']);
                    }

                    continue;
                }

                $assignedLecId = null;

                // Priority 1: Matches Preference (if capacity allows)
                if ($aspiration->lecturer_id_1 && ($lecturerLoad[$aspiration->lecturer_id_1] ?? 0) < $limit) {
                    $assignedLecId = $aspiration->lecturer_id_1;
                } elseif ($aspiration->lecturer_id_2 && ($lecturerLoad[$aspiration->lecturer_id_2] ?? 0) < $limit) {
                    $assignedLecId = $aspiration->lecturer_id_2;
                }

                // Priority 2: Auto Balance (Fill least busy)
                if (! $assignedLecId) {
                    asort($lecturerLoad);
                    $lowestLecId = array_key_first($lecturerLoad);
                    $assignedLecId = $lowestLecId;
                }

                if ($assignedLecId) {
                    // Update existing Draft Project OR Create New Approved Project
                    $projectData = [
                        'supervisor_id1' => $assignedLecId,
                        'status' => 'approved',
                        'code' => $currentProject ? $currentProject->code : ($batch->code.'_'.$student->username),
                    ];

                    // Maintain title/desc if they typed it in draft
                    if (! $currentProject) {
                        $projectData['title'] = 'Chưa cập nhật tên đề tài';
                        $projectData['description'] = 'Được phân công tự động';
                    }

                    Project::updateOrCreate(
                        ['student_id' => $student->id, 'batch_id' => $batchId],
                        $projectData
                    );

                    $aspiration->update(['status' => 'approved']);
                    $lecturerLoad[$assignedLecId]++;
                    $assignedCount++;
                }
            }
            DB::commit();

            return back()->with('success', "Đã phân công (bổ sung) cho $assignedCount sinh viên từ danh sách nguyện vọng.");
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Lỗi thuật toán phân công: '.$e->getMessage());
        }
    }

    /**
     * Manual Allocation
     */
    public function manualAssign(Request $request, $batchId)
    {
        $batch = Batch::findOrFail($batchId);

        $request->validate([
            'student_id' => 'required|exists:users,id',
            'lecturer_id_1' => 'nullable|exists:users,id',
            'lecturer_id_2' => 'nullable|exists:users,id|different:lecturer_id_1',
        ]);

        if (! $request->lecturer_id_1 && ! $request->lecturer_id_2) {
            return back()->withErrors(['error' => 'Vui lòng chọn ít nhất một giảng viên.']);
        }

        // CUSTOM VALIDATION: Check if lecturers belong to this batch
        $batchLecturerIds = $batch->lecturers()->pluck('users.id')->toArray();

        if ($request->lecturer_id_1 && ! in_array($request->lecturer_id_1, $batchLecturerIds)) {
            return back()->withErrors(['lecturer_id_1' => 'Giảng viên 1 không thuộc danh sách giảng viên của đợt này.']);
        }
        if ($request->lecturer_id_2 && ! in_array($request->lecturer_id_2, $batchLecturerIds)) {
            return back()->withErrors(['lecturer_id_2' => 'Giảng viên 2 không thuộc danh sách giảng viên của đợt này.']);
        }

        // Check if student belongs to this batch
        $student = User::whereHas('studentBatches', fn ($q) => $q->where('batch_id', $batchId))
            ->findOrFail($request->student_id);

        try {
            // Find existing project or create new
            $project = Project::updateOrCreate(
                ['student_id' => $student->id, 'batch_id' => $batchId],
                [
                    'supervisor_id1' => $request->lecturer_id_1,
                    'supervisor_id2' => $request->lecturer_id_2,
                ]
            );

            if ($project->wasRecentlyCreated) {
                $project->update([
                    'status' => 'draft',
                    'code' => $batch->code.'_'.$student->username,
                ]);
            }

            return back()->with('success', 'Đã phân công giảng viên thành công.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi: '.$e->getMessage()]);
        }
    }
}
