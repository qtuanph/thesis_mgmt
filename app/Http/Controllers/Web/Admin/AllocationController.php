<?php

namespace App\Http\Controllers\Web\Admin;

use App\Constants\MilestoneName;
use App\Exports\AllocationExport;
use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class AllocationController extends Controller
{
    /**
     * Display Allocation Board
     */
    public function index(Request $request)
    {
        // Filter only active batches (similar to UserManagement logic)
        $batches = Batch::with('semester')->orderBy('start_date', 'desc')->get()->filter(function ($batch) {
            $now = now();
            $isBatchActive = $now->between($batch->start_date, $batch->end_date);
            $isSemesterActive = $batch->semester && $now->between($batch->semester->start_date, $batch->semester->end_date);

            return $isBatchActive && $isSemesterActive;
        });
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

        $allocationMilestone = $batch ? $batch->milestones()->where('name', MilestoneName::SUPERVISOR_ASSIGNMENT)->first() : null;
        $canAllocate = ! $allocationMilestone || $allocationMilestone->isActive(); // If no milestone defined, allow allocation

        return view('admin.allocation.index', compact('batches', 'batch', 'students', 'lecturers', 'stats', 'canAllocate', 'allocationMilestone'));
    }

    /**
     * Auto Allocation (Cào bằng / Distribute Evenly)
     * Logic:
     * 1. Ưu tiên sinh viên có nguyện vọng trước (theo thời gian đăng ký)
     * 2. Chia đều giảng viên cho TẤT CẢ sinh viên
     * 3. Chỉ update supervisor_id1, KHÔNG đổi status của Project
     * 4. Aspiration status → 'done'
     */
    public function autoAssign(Request $request, $batchId)
    {
        $batch = Batch::findOrFail($batchId);

        // 1. Lấy danh sách giảng viên của đợt này
        $lecturers = $batch->lecturers;
        if ($lecturers->isEmpty()) {
            return back()->with('error', 'Chưa có giảng viên nào được thêm vào đợt này.');
        }

        // 2. Tính load hiện tại của từng giảng viên
        $lecturerIds = $lecturers->pluck('id')->toArray();
        $lecturerLoad = array_fill_keys($lecturerIds, 0);

        $existingLoads = Project::where('batch_id', $batchId)
            ->whereIn('supervisor_id1', $lecturerIds)
            ->selectRaw('supervisor_id1, COUNT(*) as cnt')
            ->groupBy('supervisor_id1')
            ->pluck('cnt', 'supervisor_id1')
            ->toArray();

        foreach ($existingLoads as $lecId => $cnt) {
            $lecturerLoad[$lecId] = $cnt;
        }

        // 3. Lấy TẤT CẢ sinh viên trong đợt (ACTIVE Only), SẮP XẾP theo nguyện vọng
        $students = User::whereHas('studentBatches', fn ($q) => $q->where('batch_id', $batchId))
            ->where('active', true) // EXCLUDE LOCKED USERS
            ->with([
                'projects' => fn ($q) => $q->where('batch_id', $batchId),
                'aspirations' => fn ($q) => $q->where('batch_id', $batchId)->whereIn('status', ['pending', 'draft']),
            ])
            ->get()
            ->sortBy(function ($student) {
                // Sinh viên có nguyện vọng lên trước, sắp xếp theo updated_at (thời gian chốt chọn GVHD1)
                $asp = $student->aspirations->first(); // aspirations là collection, lấy first()
                if ($asp) {
                    return '0_'.($asp->updated_at ?? '9999');
                }

                return '1_9999'; // Không có nguyện vọng thì xếp cuối
            });

        if ($students->isEmpty()) {
            return back()->with('error', 'Chưa có sinh viên nào đăng ký đợt này.');
        }

        $totalStudents = $students->count();
        $limit = ceil($totalStudents / count($lecturerIds));

        // 4. BƯỚC 1: Tính toán phân công vào bộ nhớ tạm
        $assignments = []; // [student_id => lecturer_id]
        $log = [];
        $skippedCount = 0;

        foreach ($students as $student) {
            $currentProject = $student->projects;

            // Bỏ qua nếu đã có GVHD
            if ($currentProject && $currentProject->supervisor_id1) {
                $skippedCount++;
                $log[] = "SV {$student->username}: Đã có GVHD (ID:{$currentProject->supervisor_id1})";

                continue;
            }

            $assignedLecId = null;
            $aspiration = $student->aspirations->first();

            // Ưu tiên 1: Theo nguyện vọng (nếu giảng viên còn chỗ)
            if ($aspiration) {
                if ($aspiration->lecturer_id_1 && isset($lecturerLoad[$aspiration->lecturer_id_1]) && $lecturerLoad[$aspiration->lecturer_id_1] < $limit) {
                    $assignedLecId = $aspiration->lecturer_id_1;
                    $log[] = "SV {$student->username}: Gán theo NV1 (GV ID:{$assignedLecId})";
                } elseif ($aspiration->lecturer_id_2 && isset($lecturerLoad[$aspiration->lecturer_id_2]) && $lecturerLoad[$aspiration->lecturer_id_2] < $limit) {
                    $assignedLecId = $aspiration->lecturer_id_2;
                    $log[] = "SV {$student->username}: Gán theo NV2 (GV ID:{$assignedLecId})";
                }
            }

            // Ưu tiên 2: Cào bằng (chọn giảng viên ít sinh viên nhất)
            if (! $assignedLecId) {
                asort($lecturerLoad);
                $assignedLecId = array_key_first($lecturerLoad);
                $log[] = "SV {$student->username}: Gán ngẫu nhiên (GV ID:{$assignedLecId})";
            }

            if ($assignedLecId) {
                $assignments[$student->id] = [
                    'lecturer_id' => $assignedLecId,
                    'project_id' => $currentProject ? $currentProject->id : null,
                    'aspiration' => $aspiration,
                ];
                $lecturerLoad[$assignedLecId]++;
            }
        }

        // 5. BƯỚC 2: Thực hiện UPDATE vào database
        $assignedCount = 0;

        DB::beginTransaction();
        try {
            foreach ($assignments as $studentId => $data) {
                $lecturerId = $data['lecturer_id'];
                $projectId = $data['project_id'];
                $aspiration = $data['aspiration'];

                if ($projectId) {
                    // Project đã tồn tại → chỉ UPDATE supervisor_id1 (và id2 nếu có trong nguyện vọng)
                    $updateData = ['supervisor_id1' => $lecturerId];
                    if ($aspiration && $aspiration->lecturer_id_2) {
                        $updateData['supervisor_id2'] = $aspiration->lecturer_id_2;
                    }
                    Project::where('id', $projectId)->update($updateData);
                } else {
                    // Project chưa tồn tại → INSERT mới (giữ status = draft)
                    $student = User::find($studentId);
                    Project::create([
                        'student_id' => $studentId,
                        'batch_id' => $batchId,
                        'supervisor_id1' => $lecturerId,
                        'supervisor_id2' => $aspiration ? $aspiration->lecturer_id_2 : null, // Copy GVHD2
                        'code' => Project::generateCode($batch, $student),
                        'title' => 'Chưa cập nhật tên đề tài',
                        'description' => 'Được phân công tự động',
                        'status' => 'draft',
                        'is_public' => false,
                    ]);
                }

                // Cập nhật Aspiration status = 'done'
                if ($aspiration) {
                    \App\Models\Aspiration::where('id', $aspiration->id)->update(['status' => 'done']);
                } else {
                    // Tạo Aspiration mới nếu chưa có
                    \App\Models\Aspiration::create([
                        'user_id' => $studentId,
                        'batch_id' => $batchId,
                        'status' => 'done',
                    ]);
                }

                $assignedCount++;
            }

            DB::commit();

            // Log to file
            \Illuminate\Support\Facades\Log::info('Auto Allocation Debug:', $log);

            if ($assignedCount == 0) {
                return back()
                    ->with('info', "Không có sinh viên nào cần phân công. Bỏ qua: $skippedCount (đã có GVHD).")
                    ->with('auto_assign_log', $log);
            }

            return back()
                ->with('success', "Đã phân công thành công: $assignedCount sinh viên!")
                ->with('auto_assign_log', $log);

        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Auto Allocation Error: '.$e->getMessage());

            return back()
                ->with('error', 'Lỗi: '.$e->getMessage())
                ->with('auto_assign_log', $log);
        }
    }

    /**
     * Auto Allocation with Streaming Response (SSE)
     */
    public function autoAssignStream(Request $request, $batchId)
    {
        $batch = Batch::findOrFail($batchId);

        // Disable output buffering
        if (ob_get_level()) {
            ob_end_clean();
        }

        return response()->stream(function () use ($batch, $batchId) {
            // 1. Setup
            $lecturers = $batch->lecturers;
            if ($lecturers->isEmpty()) {
                $this->sendStreamEvent('error', '❌ Chưa có giảng viên nào trong đợt này! Vui lòng thêm giảng viên vào đợt trước khi phân công tự động.');

                return;
            }

            // Calculate Load
            $lecturerIds = $lecturers->pluck('id')->toArray();
            $lecturerLoad = array_fill_keys($lecturerIds, 0);
            $existingLoads = Project::where('batch_id', $batchId)
                ->whereIn('supervisor_id1', $lecturerIds)
                ->selectRaw('supervisor_id1, COUNT(*) as cnt')
                ->groupBy('supervisor_id1')
                ->pluck('cnt', 'supervisor_id1')
                ->toArray();
            foreach ($existingLoads as $lecId => $cnt) {
                $lecturerLoad[$lecId] = $cnt;
            }

            // Get Students sorted by priority (ACTIVE Only)
            $students = User::whereHas('studentBatches', fn ($q) => $q->where('batch_id', $batchId))
                ->where('active', true) // EXCLUDE LOCKED USERS
                ->with([
                    'projects' => fn ($q) => $q->where('batch_id', $batchId),
                    'aspirations' => fn ($q) => $q->where('batch_id', $batchId)->whereIn('status', ['pending', 'draft']),
                ])
                ->get()
                ->sortBy(function ($student) {
                    $asp = $student->aspirations->first();

                    return $asp ? '0_'.($asp->updated_at ?? '9999') : '1_9999';
                });

            $totalStudents = $students->count();
            if ($totalStudents == 0) {
                $this->sendStreamEvent('error', 'Chưa có sinh viên nào đăng ký.');

                return;
            }

            // --- ADDED: STATS REPORTING ---
            $lecturerCount = $lecturers->count();
            // Count students who have at least one aspiration pending/draft for this batch
            $studentsWithAspiration = $students->filter(fn ($s) => $s->aspirations->isNotEmpty())->count();
            $avgLoad = $lecturerCount > 0 ? round($totalStudents / $lecturerCount, 1) : 0;

            $this->sendStreamEvent('info', '--- 📊 THỐNG KÊ TRƯỚC KHI CHẠY ---');
            usleep(200000);
            $this->sendStreamEvent('info', "• Tổng sinh viên trong đợt: $totalStudents");
            usleep(200000);
            $this->sendStreamEvent('info', "• Tổng giảng viên tham gia: $lecturerCount");
            usleep(200000);
            $this->sendStreamEvent('info', "• Số SV đã đăng ký nguyện vọng: $studentsWithAspiration");
            usleep(200000);
            $this->sendStreamEvent('info', "• Tỷ lệ trung bình: ~$avgLoad SV / 1 GV");
            usleep(500000);
            $this->sendStreamEvent('start', '🚀 Đang thực hiện thuật toán phân công...', ['total' => $totalStudents]);
            usleep(500000);
            // ------------------------------

            $limit = ceil($totalStudents / count($lecturerIds));

            // 2. Calculation Phase (Memory)
            $assignments = [];
            $skippedCount = 0;
            $processed = 0;

            foreach ($students as $student) {
                $processed++;
                // Artificial Delay for UX
                usleep(50000); // 50ms

                $currentProject = $student->projects; // HasOne - no first()

                if ($currentProject && $currentProject->supervisor_id1) {
                    $skippedCount++;
                    $this->sendStreamEvent('progress', "Bỏ qua SV {$student->username} (Đã có GVHD)", [
                        'current' => $processed,
                        'percent' => round(($processed / $totalStudents) * 100),
                    ]);

                    continue;
                }

                $assignedLecId = null;
                $aspiration = $student->aspirations->first();

                // Priority 1
                if ($aspiration) {
                    if ($aspiration->lecturer_id_1 && isset($lecturerLoad[$aspiration->lecturer_id_1]) && $lecturerLoad[$aspiration->lecturer_id_1] < $limit) {
                        $assignedLecId = $aspiration->lecturer_id_1;
                        $logMsg = 'Gán theo NV1';
                    } elseif ($aspiration->lecturer_id_2 && isset($lecturerLoad[$aspiration->lecturer_id_2]) && $lecturerLoad[$aspiration->lecturer_id_2] < $limit) {
                        $assignedLecId = $aspiration->lecturer_id_2;
                        $logMsg = 'Gán theo NV2';
                    }
                }

                // Priority 2
                if (! $assignedLecId) {
                    asort($lecturerLoad);
                    $assignedLecId = array_key_first($lecturerLoad);
                    $logMsg = 'Gán ngẫu nhiên';
                }

                if ($assignedLecId) {
                    $assignments[] = [
                        'student' => $student,
                        'lecturer_id' => $assignedLecId,
                        'project' => $currentProject,
                        'aspiration' => $aspiration,
                    ];
                    $lecturerLoad[$assignedLecId]++;

                    $this->sendStreamEvent('progress', "SV {$student->username}: $logMsg -> GV ID $assignedLecId", [
                        'current' => $processed,
                        'percent' => round(($processed / $totalStudents) * 100),
                    ]);
                } else {
                    $this->sendStreamEvent('progress', "SV {$student->username}: Lỗi - Không tìm thấy GV", [
                        'current' => $processed,
                        'percent' => round(($processed / $totalStudents) * 100),
                    ]);
                }
            }

            // 3. Database Update Phase
            $this->sendStreamEvent('info', 'Đang lưu '.count($assignments).' phân công vào CSDL...');

            DB::beginTransaction();
            try {
                $count = 0;
                foreach ($assignments as $data) {
                    $lecturerId = $data['lecturer_id'];
                    $project = $data['project'];
                    $aspiration = $data['aspiration'];
                    $student = $data['student'];

                    if ($project) {
                        $updateData = ['supervisor_id1' => $lecturerId];
                        if ($aspiration && $aspiration->lecturer_id_2) {
                            $updateData['supervisor_id2'] = $aspiration->lecturer_id_2;
                        }
                        $project->update($updateData);
                    } else {
                        Project::create([
                            'student_id' => $student->id,
                            'batch_id' => $batchId,
                            'supervisor_id1' => $lecturerId,
                            'supervisor_id2' => $aspiration ? $aspiration->lecturer_id_2 : null,
                            'code' => Project::generateCode($batch, $student),
                            'title' => 'Chưa cập nhật tên đề tài',
                            'description' => 'Được phân công tự động',
                            'status' => 'draft',
                            'is_public' => false,
                        ]);
                    }

                    if ($aspiration) {
                        $aspiration->update(['status' => 'done']);
                    } else {
                        \App\Models\Aspiration::create([
                            'user_id' => $student->id,
                            'batch_id' => $batchId,
                            'status' => 'done',
                        ]);
                    }
                    $count++;
                }

                DB::commit();
                $this->sendStreamEvent('complete', "Hoàn tất! Đã phân công $count sinh viên.", ['reload' => true]);

            } catch (\Exception $e) {
                DB::rollBack();
                $this->sendStreamEvent('error', 'Lỗi Database: '.$e->getMessage());
            }

        }, 200, [
            'Cache-Control' => 'no-cache',
            'Content-Type' => 'text/event-stream',
            'X-Accel-Buffering' => 'no',
        ]);
    }

    private function sendStreamEvent($type, $message, $data = [])
    {
        $payload = array_merge(['type' => $type, 'message' => $message], $data);
        echo 'data: '.json_encode($payload)."\n\n";
        if (ob_get_length()) {
            ob_flush();
        }
        flush();
    }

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

    /**
     * Export Allocation to Excel
     */
    public function export(Request $request)
    {
        $batchId = $request->get('batch_id');
        $major = $request->get('major');

        if (! $batchId) {
            return back()->with('error', 'Vui lòng chọn đợt đồ án để xuất Excel.');
        }

        $batch = Batch::findOrFail($batchId);

        // Query Students
        $query = User::whereHas('studentBatches', function ($q) use ($batchId) {
            $q->where('batch_id', $batchId);
        })->with(['projects.supervisor1', 'projects.supervisor2']);

        // Filter by Major
        if ($major && $major !== 'all') {
            $query->where('major', $major);
        }

        $students = $query->get();

        if ($students->isEmpty()) {
            return back()->with('error', 'Không có dữ liệu sinh viên cho các tiêu chí lọc này.');
        }

        // Determine File Name
        $majorName = ($major && $major !== 'all') ? $major : 'ALL';
        $fileName = 'DS_PBGV_'.\Str::slug($batch->name).'_'.\Str::slug($majorName).'.xlsx';

        // Prepare Title Name for Excel (Calculated just for filename logic if needed, or remove if unused)
        // We pass the raw $major value to the Export class so it can handle the "all" check correctly.
        $exportMajorParam = ($major && $major !== 'all') ? $major : 'all';

        return Excel::download(new AllocationExport($students, $exportMajorParam, mb_strtoupper($batch->name, 'UTF-8')), $fileName);
    }
}
