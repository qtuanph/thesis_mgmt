<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\User;
use App\Models\Project;
use App\Models\Aspiration;
use App\Models\Role;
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
            $students = User::whereHas('studentBatches', function($q) use ($batch) {
                $q->where('batch_id', $batch->id);
            })->with(['projects' => function($q) use ($batch) {
                $q->where('batch_id', $batch->id); // Get project for this batch
            }, 'aspirations' => function($q) use ($batch) {
                $q->where('batch_id', $batch->id);
            }])->get();

            // Get all lecturers (users with role lecturer)
            // Get all lecturers (users with role lecturer)
            $lecturers = User::whereHas('roles', function($q) {
                $q->where('name', 'lecturer');
            })->withCount(['superviseProjects1 as assigned1_count' => function($q) use ($batch) {
                $q->where('batch_id', $batch->id);
            }, 'superviseProjects2 as assigned2_count' => function($q) use ($batch) {
                $q->where('batch_id', $batch->id);
            }])->get();

            // Merge counts
            foreach ($lecturers as $lec) {
                $lec->assigned_count = $lec->assigned1_count + $lec->assigned2_count;
            }
            
            // Calculate stats
            $totalStudents = $students->count();
            $assignedStudents = $students->filter(fn($s) => $s->projects)->count();
            
            $stats = [
                'total_students' => $totalStudents,
                'assigned' => $assignedStudents,
                'unassigned' => $totalStudents - $assignedStudents,
                'lecturer_count' => $lecturers->count(),
                'avg_load' => $lecturers->count() > 0 ? round($totalStudents / $lecturers->count(), 1) : 0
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
        
        // 1. Get stats
        $allStudentsCount = User::whereHas('studentBatches', fn($q) => $q->where('batch_id', $batchId))->count();
        
        // Get all lecturers (users with role lecturer)
        // Note: Using role scope if available, else standard query
        $lecturers = User::whereHas('roles', function($q) {
            $q->where('name', 'lecturer');
        })->get();

        if ($lecturers->isEmpty()) {
            return back()->with('error', 'Không tìm thấy giảng viên nào để phân công.');
        }

        // Init Load Map
        $lecturerLoad = [];
        foreach ($lecturers as $lec) {
            // Count projects they maintain as Supervisor 1 in this batch
            $count = Project::where('batch_id', $batchId)->where('supervisor_id1', $lec->id)->count();
            $lecturerLoad[$lec->id] = $count;
        }

        // Calculate Average Limit (Rounded Up)
        $limit = ceil($allStudentsCount / $lecturers->count());

        // 2. Get Unassigned Students
        $unassignedStudents = User::whereHas('studentBatches', fn($q) => $q->where('batch_id', $batchId))
            ->doesntHave('projects') // Assuming one project per student
            ->with(['aspirations' => fn($q) => $q->where('batch_id', $batchId)])
            ->get();

        $assignedCount = 0;

        DB::beginTransaction();
        try {
            foreach ($unassignedStudents as $student) {
                // Get aspiration
                $aspiration = $student->aspirations->first(); // Assumption: only 1 active aspiration per batch
                $assignedLecId = null;

                // Priority 1: Match Aspiration
                if ($aspiration) {
                    // Try Preference 1
                    if ($aspiration->lecturer_id_1 && ($lecturerLoad[$aspiration->lecturer_id_1] ?? 0) < $limit) {
                        $assignedLecId = $aspiration->lecturer_id_1;
                    } 
                    // Try Preference 2
                    elseif ($aspiration->lecturer_id_2 && ($lecturerLoad[$aspiration->lecturer_id_2] ?? 0) < $limit) {
                        $assignedLecId = $aspiration->lecturer_id_2;
                    }
                }

                // Priority 2: Auto Balance (if no aspiration match or quota full)
                if (!$assignedLecId) {
                    // Sort lecturers by load (Ascending) to find least busy
                    asort($lecturerLoad);
                    $lowestLecId = array_key_first($lecturerLoad);
                    
                    // Assign to this lecturer
                    $assignedLecId = $lowestLecId;
                }

                if ($assignedLecId) {
                    // Create Project
                    Project::create([
                        'student_id' => $student->id,
                        'batch_id' => $batchId,
                        'supervisor_id1' => $assignedLecId,
                        // 'supervisor_id2' => null, // Second supervisor is optional/manual
                        'title' => 'Chưa cập nhật tên đề tài',
                        'description' => 'Được phân công tự động bởi hệ thống',
                        'status' => 'approved', // Auto assigned = Approved to start
                        'code' => $batch->code . '_' . $student->username
                    ]);

                    // Update Aspiration Status
                    if ($aspiration) {
                         $status = ($aspiration->lecturer_id_1 == $assignedLecId || $aspiration->lecturer_id_2 == $assignedLecId) 
                                   ? 'approved' : 'rejected';
                         $aspiration->update(['status' => $status]);
                    }

                    $lecturerLoad[$assignedLecId]++;
                    $assignedCount++;
                }
            }
            DB::commit();
            return back()->with('success', "Đã phân công tự động hoàn tất cho $assignedCount sinh viên.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Lỗi thuật toán phân công: ' . $e->getMessage());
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

        // Validate that at least one lecturer is selected if you want to enforce assignment?
        // Or allowing clearing by sending nulls?
        // Let's assume manual assign means assigning someone.
        if (!$request->lecturer_id_1 && !$request->lecturer_id_2) {
             return back()->withErrors(['error' => 'Vui lòng chọn ít nhất một giảng viên.']);
        }

        // Check if student belongs to this batch
        $student = User::whereHas('studentBatches', fn($q) => $q->where('batch_id', $batchId))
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
            
            // Ensure defaults are set if it was a create (COALESCE might validly return existing values)
            // Actually updateOrCreate logic with DB::raw COALESCE is tricky in Laravel for 'create' part vs 'update' part.
            // It's safer to check existence explicitly or use simple updateOrCreate with just ids and set defaults if wasRecentlyCreated.
            
            if ($project->wasRecentlyCreated) {
                $project->update([
                    'status' => 'draft',
                    'code' => $batch->code . '_' . $student->username
                ]);
            }

            return back()->with('success', 'Đã phân công giảng viên thành công.');
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi: ' . $e->getMessage()]);
        }
    }
}
