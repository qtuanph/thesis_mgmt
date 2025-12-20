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
        $lecturers = $batch->lecturers;

        if ($lecturers->isEmpty()) {
            return back()->with('error', 'Chưa có giảng viên nào được thêm vào đợt này.');
        }

        // --- 1. CHUẨN BỊ DỮ LIỆU ---
        $lecturerIds = $lecturers->pluck('id')->toArray();
        $lecturerLoad1 = array_fill_keys($lecturerIds, 0); // Load GVHD1
        $lecturerLoad2 = array_fill_keys($lecturerIds, 0); // Load GVHD2

        // Lấy danh sách SV Active
        $students = User::whereHas('studentBatches', fn ($q) => $q->where('batch_id', $batchId))
            ->where('active', true)
            ->with([
                'projects' => fn ($q) => $q->where('batch_id', $batchId),
                'aspirations' => fn ($q) => $q->where('batch_id', $batchId)->whereIn('status', ['pending', 'draft']),
            ])
            ->get();

        if ($students->isEmpty()) {
            return back()->with('error', 'Chưa có sinh viên nào đăng ký đợt này.');
        }

        // Phân loại SV
        $unassignedStudents1 = collect(); // Cần gán GVHD1
        $studentsReq2 = collect();        // Có nhu cầu GVHD2
        $assignments = [];                // Map kết quả tạm: [sv_id => ['lec1' => ..., 'lec2' => ...]]

        foreach ($students as $student) {
            $proj = $student->projects;
            $asp = $student->aspirations->first();

            // Check Project hiện tại
            if ($proj) {
                if ($proj->supervisor_id1) {
                    if (isset($lecturerLoad1[$proj->supervisor_id1])) {
                        $lecturerLoad1[$proj->supervisor_id1]++;
                    }
                } else {
                    $unassignedStudents1->push($student);
                }

                if ($proj->supervisor_id2) {
                    if (isset($lecturerLoad2[$proj->supervisor_id2])) {
                        $lecturerLoad2[$proj->supervisor_id2]++;
                    }
                } elseif ($asp && $asp->lecturer_id_2) {
                    // Chưa có GVHD2 trong project NHƯNG có nguyện vọng -> Đưa vào danh sách xét duyệt
                    $studentsReq2->push($student);
                }
            } else {
                // Chưa có project -> Chắc chắn cần GVHD1
                $unassignedStudents1->push($student);
                // Nếu có NV2 -> Cũng cần xét GVHD2
                if ($asp && $asp->lecturer_id_2) {
                    $studentsReq2->push($student);
                }
            }
        }

        $log = [];

        // ====================================================
        // PHASE 1: PHÂN BỔ GVHD 1 (Primary Supervisor)
        // ====================================================

        $unassignedStudents1 = $unassignedStudents1->sortBy(function ($student) {
            $asp = $student->aspirations->first();

            return $asp ? '0_'.($asp->updated_at ?? '9999') : '1_9999';
        })->values();

        $totalWorkload1 = array_sum($lecturerLoad1) + $unassignedStudents1->count();
        $lecturerCount = count($lecturerIds);
        $baseLimit1 = floor($totalWorkload1 / $lecturerCount);

        $remainStudents1 = collect();

        // 1.1 Priority Assignment (NV1 -> NV2)
        foreach ($unassignedStudents1 as $student) {
            $assignedLecId = null;
            $aspiration = $student->aspirations->first();

            if ($aspiration) {
                if ($aspiration->lecturer_id_1 && isset($lecturerLoad1[$aspiration->lecturer_id_1]) && $lecturerLoad1[$aspiration->lecturer_id_1] < $baseLimit1) {
                    $assignedLecId = $aspiration->lecturer_id_1;
                    $log[] = "SV {$student->username}: NV1 -> GVHD1 {$assignedLecId}";
                } elseif ($aspiration->lecturer_id_2 && isset($lecturerLoad1[$aspiration->lecturer_id_2]) && $lecturerLoad1[$aspiration->lecturer_id_2] < $baseLimit1) {
                    $assignedLecId = $aspiration->lecturer_id_2;
                    $log[] = "SV {$student->username}: NV2 -> GVHD1 {$assignedLecId}";
                }
            }

            if ($assignedLecId) {
                if (! isset($assignments[$student->id])) {
                    $assignments[$student->id] = [];
                }
                $assignments[$student->id]['lec1'] = $assignedLecId;
                $lecturerLoad1[$assignedLecId]++;
            } else {
                $remainStudents1->push($student);
            }
        }

        // 1.2 Balance Assignment (Round Robin)
        asort($lecturerLoad1);
        $sortedLec1 = array_values(array_keys($lecturerLoad1));
        $idx1 = 0;
        foreach ($remainStudents1 as $student) {
            $target = $sortedLec1[$idx1];
            if (! isset($assignments[$student->id])) {
                $assignments[$student->id] = [];
            }
            $assignments[$student->id]['lec1'] = $target;
            $lecturerLoad1[$target]++;
            $log[] = "SV {$student->username}: Balance -> GVHD1 {$target}";
            $idx1 = ($idx1 + 1) % $lecturerCount;
        }

        // ====================================================
        // PHASE 2: PHÂN BỔ GVHD 2 (Secondary Supervisor)
        // ====================================================

        // Tính Limit riêng cho GVHD2
        $totalWorkload2 = array_sum($lecturerLoad2) + $studentsReq2->count();
        $baseLimit2 = floor($totalWorkload2 / $lecturerCount);

        $studentsReq2 = $studentsReq2->sortBy(function ($student) {
            $asp = $student->aspirations->first();

            return $asp ? $asp->updated_at : '9999';
        });

        $remainStudents2 = collect();

        // 2.1 Priority Assignment (NV2)
        foreach ($studentsReq2 as $student) {
            $asp = $student->aspirations->first();
            $target = $asp->lecturer_id_2;

            // Lấy GVHD1 (Vừa gán hoặc cũ)
            $supervisor1 = $assignments[$student->id]['lec1'] ?? ($student->projects->supervisor_id1 ?? null);

            // Điều kiện: Chưa full Limit2 & Khác GVHD1
            if ($target && isset($lecturerLoad2[$target])
                && $lecturerLoad2[$target] < $baseLimit2
                && $target != $supervisor1) {
                if (! isset($assignments[$student->id])) {
                    $assignments[$student->id] = [];
                }
                $assignments[$student->id]['lec2'] = $target;
                $lecturerLoad2[$target]++;
                $log[] = "SV {$student->username}: Xét NV2 -> GVHD2 {$target} (Chấp nhận)";
            } else {
                $remainStudents2->push($student); // Full hoặc trùng -> Đợi phân bù
            }
        }

        // 2.2 Balance Assignment (San sẻ gánh nặng GVHD2)
        foreach ($remainStudents2 as $student) {
            $supervisor1 = $assignments[$student->id]['lec1'] ?? ($student->projects->supervisor_id1 ?? null);

            // Tìm GV phù hợp: Load2 thấp nhất VÀ Khác GVHD1
            asort($lecturerLoad2);
            $found = false;
            foreach ($lecturerLoad2 as $candidateId => $load) {
                if ($candidateId != $supervisor1) {
                    if (! isset($assignments[$student->id])) {
                        $assignments[$student->id] = [];
                    }
                    $assignments[$student->id]['lec2'] = $candidateId;
                    $lecturerLoad2[$candidateId]++;
                    $log[] = "SV {$student->username}: San sẻ GVHD2 -> GV {$candidateId}";
                    $found = true;
                    break;
                }
            }
        }

        // ====================================================
        // PHASE 3: UPDATE DB
        // ====================================================
        $assignedCount = 0;
        DB::beginTransaction();
        try {
            foreach ($assignments as $studentId => $data) {
                $student = User::find($studentId);
                $projectId = $student->projects ? $student->projects->id : null;
                $aspiration = $student->aspirations->first();

                $lec1 = $data['lec1'] ?? ($student->projects->supervisor_id1 ?? null);

                // Logic xử lý lec2:
                $lec2 = null;
                if (array_key_exists('lec2', $data)) {
                    $lec2 = $data['lec2'];
                } else {
                    $lec2 = $student->projects->supervisor_id2 ?? null;
                }

                if ($projectId) {
                    $updateData = [];
                    if (isset($data['lec1'])) {
                        $updateData['supervisor_id1'] = $data['lec1'];
                    }

                    // Chỉ update supervisor_id2 nếu CÓ thay đổi (có trong assignments)
                    if (array_key_exists('lec2', $data)) {
                        $updateData['supervisor_id2'] = $data['lec2'];
                    }

                    $updateData['status'] = 'in_progress';

                    if (! empty($updateData)) {
                        Project::where('id', $projectId)->update($updateData);
                    }
                } else {
                    Project::create([
                        'student_id' => $studentId,
                        'batch_id' => $batchId,
                        'supervisor_id1' => $lec1,
                        'supervisor_id2' => $lec2,
                        'code' => Project::generateCode($batch, $student),
                        'title' => 'Chưa cập nhật tên đề tài',
                        'description' => 'Được phân công tự động',
                        'status' => 'draft',
                        'is_public' => false,
                    ]);
                }

                if ($aspiration) {
                    \App\Models\Aspiration::where('id', $aspiration->id)->update(['status' => 'done']);
                } else {
                    \App\Models\Aspiration::create([
                        'user_id' => $studentId,
                        'batch_id' => $batchId,
                        'status' => 'done',
                    ]);
                }
                $assignedCount++;
            }

            DB::commit();

            \Illuminate\Support\Facades\Log::info('Auto Allocation Full Logic:', $log);

            return back()->with('success', 'Phân công hoàn tất. GVHD1 & GVHD2 đã được cân bằng tải.')->with('auto_assign_log', $log);

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Lỗi: '.$e->getMessage());
        }
    }

    // End of autoAssign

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
                        $updateData = [
                            'supervisor_id1' => $lecturerId,
                            'status' => 'in_progress', // Tự động chuyển sang in_progress khi có GVHD
                        ];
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
