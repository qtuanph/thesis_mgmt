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

/**
 * Class AllocationController
 *
 * Quản lý việc phân công giảng viên hướng dẫn (GVHD) cho sinh viên.
 * Bao gồm các chức năng: xem bảng phân công, phân công thủ công, và thuật toán phân công tự động.
 */
class AllocationController extends Controller
{
    /**
     * Hiển thị Bảng Phân Công (Allocation Board)
     *
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Lọc các đợt (batches) đang hoạt động (nằm trong thời gian học kỳ và đợt)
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
            // Lấy danh sách sinh viên thuộc đợt này
            $students = User::whereHas('studentBatches', function ($q) use ($batch) {
                $q->where('batch_id', $batch->id);
            })->with(['projects' => function ($q) use ($batch) {
                $q->where('batch_id', $batch->id); // Lấy đồ án thuộc đợt này
            }, 'aspirations' => function ($q) use ($batch) {
                $q->where('batch_id', $batch->id);
            }])->get();

            // Lấy danh sách giảng viên phân công cho đợt này kèm số lượng hướng dẫn
            $lecturers = $batch->lecturers()
                ->withCount(['superviseProjects1 as assigned1_count' => function ($q) use ($batch) {
                    $q->where('batch_id', $batch->id);
                }, 'superviseProjects2 as assigned2_count' => function ($q) use ($batch) {
                    $q->where('batch_id', $batch->id);
                }])->get();

            // Tổng hợp số lượng hướng dẫn
            foreach ($lecturers as $lec) {
                $lec->assigned_count = $lec->assigned1_count; // Chỉ tính GVHD 1 (Chính)
            }

            // Tính toán thống kê
            $totalStudents = $students->count();
            // Đã phân công = Đã có đồ án VÀ (có GVHD1 HOẶC GVHD2)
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
        // Cho phép phân công nếu milestone đang active hoặc chưa được định nghĩa
        $canAllocate = ! $allocationMilestone || $allocationMilestone->isActive();

        return view('admin.allocation.index', compact('batches', 'batch', 'students', 'lecturers', 'stats', 'canAllocate', 'allocationMilestone'));
    }

    /**
     * Thuật toán Phân Công Tự Động (Auto Allocation Logic)
     *
     * Chiến lược phân công:
     * 1. Ưu tiên Nguyện vọng (Priority): Xét duyệt sinh viên đăng ký sớm nhất trước.
     * 2. Cân bằng tải (Load Balancing): Đảm bảo mỗi giảng viên nhận số lượng sinh viên tương đồng nhau (Standard Deviation thấp).
     * 3. Xử lý GVHD Chính (Phase 1): Phân bổ Supervisor 1 cho tất cả sinh viên chưa có.
     * 4. Xử lý GVHD Phụ (Phase 2): Phân bổ Supervisor 2 cho sinh viên có nhu cầu hoặc phân ngẫu nhiên để san sẻ tải.
     *
     * @param  int  $batchId
     * @return \Illuminate\Http\RedirectResponse
     */
    public function autoAssign(Request $request, $batchId)
    {
        $batch = Batch::findOrFail($batchId);
        $lecturers = $batch->lecturers;

        if ($lecturers->isEmpty()) {
            return back()->with('error', 'Chưa có giảng viên nào được thêm vào đợt này.');
        }

        // --- 1. CHUẨN BỊ DỮ LIỆU ĐẦU VÀO ---
        $lecturerIds = $lecturers->pluck('id')->toArray();
        $lecturerLoad1 = array_fill_keys($lecturerIds, 0); // Đếm tải GVHD1
        $lecturerLoad2 = array_fill_keys($lecturerIds, 0); // Đếm tải GVHD2

        // Lấy danh sách SV Active trong đợt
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

        // Phân loại sinh viên vào các nhóm xử lý
        $unassignedStudents1 = collect(); // Nhóm cần gán GVHD1
        $studentsReq2 = collect();        // Nhóm có nhu cầu/cần xét GVHD2
        $assignments = [];                // Mảng lưu kết quả phân công tạm thời: [sv_id => ['lec1' => ..., 'lec2' => ...]]

        foreach ($students as $student) {
            $proj = $student->projects;
            $asp = $student->aspirations->first();

            // Kiểm tra trạng thái Project hiện tại
            if ($proj) {
                // Đã có GVHD1 chưa?
                if ($proj->supervisor_id1) {
                    if (isset($lecturerLoad1[$proj->supervisor_id1])) {
                        $lecturerLoad1[$proj->supervisor_id1]++;
                    }
                } else {
                    $unassignedStudents1->push($student);
                }

                // Đã có GVHD2 chưa?
                if ($proj->supervisor_id2) {
                    if (isset($lecturerLoad2[$proj->supervisor_id2])) {
                        $lecturerLoad2[$proj->supervisor_id2]++;
                    }
                } elseif ($asp && $asp->lecturer_id_2) {
                    // Chưa có GVHD2 NHƯNG có nguyện vọng -> Đưa vào danh sách xét duyệt
                    $studentsReq2->push($student);
                }
            } else {
                // Chưa có project -> Chắc chắn cần gán GVHD1 mới
                $unassignedStudents1->push($student);
                // Nếu có NV2 -> Cũng cần xét GVHD2 sau khi gán xong GVHD1
                if ($asp && $asp->lecturer_id_2) {
                    $studentsReq2->push($student);
                }
            }
        }

        $log = [];

        // ====================================================
        // PHASE 1: PHÂN BỔ GVHD 1 (Primary Supervisor)
        // ====================================================
        // Mục tiêu: Gán GVHD1 cho tất cả sinh viên chưa có. Ưu tiên theo nguyện vọng 1, sau đó nguyện vọng 2 (nếu NV1 full), cuối cùng là random cân bằng.

        // Sắp xếp ưu tiên: SV đã đăng ký nguyện vọng xếp trước (theo thời gian), chưa đăng ký xếp sau.
        $unassignedStudents1 = $unassignedStudents1->sortBy(function ($student) {
            $asp = $student->aspirations->first();

            // Prefix '0_' cho có nguyện vọng, '1_' cho không có -> Có nguyện vọng lên đầu
            return $asp ? '0_'.($asp->updated_at ?? '9999') : '1_9999';
        })->values();

        // Tính giới hạn tải cơ bản (Base Limit)
        $totalWorkload1 = array_sum($lecturerLoad1) + $unassignedStudents1->count();
        $lecturerCount = count($lecturerIds);
        $baseLimit1 = floor($totalWorkload1 / $lecturerCount); // Mức trung bình tối thiểu

        $remainStudents1 = collect();

        // 1.1 Gán theo Nguyện vọng (Priority Assignment)
        foreach ($unassignedStudents1 as $student) {
            $assignedLecId = null;
            $aspiration = $student->aspirations->first();

            if ($aspiration) {
                // Thử gán NV1 nếu GV chưa quá tải
                if ($aspiration->lecturer_id_1 && isset($lecturerLoad1[$aspiration->lecturer_id_1]) && $lecturerLoad1[$aspiration->lecturer_id_1] < $baseLimit1) {
                    $assignedLecId = $aspiration->lecturer_id_1;
                    $log[] = "SV {$student->username}: NV1 -> GVHD1 {$assignedLecId}";
                }
                // Nếu NV1 full, thử gán NV2 làm GVHD1
                elseif ($aspiration->lecturer_id_2 && isset($lecturerLoad1[$aspiration->lecturer_id_2]) && $lecturerLoad1[$aspiration->lecturer_id_2] < $baseLimit1) {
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
                $remainStudents1->push($student); // Không thể gán theo NV, chuyển sang gán cân bằng
            }
        }

        // 1.2 Gán cân bằng (Round Robin Assignment) cho các SV còn lại
        asort($lecturerLoad1); // Sắp xếp GV theo tải tăng dần để gán cho người ít việc nhất trước
        $sortedLec1 = array_values(array_keys($lecturerLoad1));
        $idx1 = 0;
        foreach ($remainStudents1 as $student) {
            $target = $sortedLec1[$idx1];
            if (! isset($assignments[$student->id])) {
                $assignments[$student->id] = [];
            }
            $assignments[$student->id]['lec1'] = $target;
            $lecturerLoad1[$target]++;
            $log[] = "SV {$student->username}: Cân bằng tải -> GVHD1 {$target}";

            // Xoay vòng danh sách GV
            $idx1 = ($idx1 + 1) % $lecturerCount;
        }

        // ====================================================
        // PHASE 2: PHÂN BỔ GVHD 2 (Secondary Supervisor)
        // ====================================================
        // Mục tiêu: Đáp ứng nhu cầu NV2 nếu có thể, đồng thời san sẻ tải hướng dẫn phụ.

        // Tính Limit riêng cho GVHD2
        $totalWorkload2 = array_sum($lecturerLoad2) + $studentsReq2->count();
        $baseLimit2 = floor($totalWorkload2 / $lecturerCount);

        $studentsReq2 = $studentsReq2->sortBy(function ($student) {
            $asp = $student->aspirations->first();

            return $asp ? $asp->updated_at : '9999';
        });

        $remainStudents2 = collect();

        // 2.1 Gán theo Nguyện vọng 2 (Priority Phase for Secondary)
        foreach ($studentsReq2 as $student) {
            $asp = $student->aspirations->first();
            $target = $asp->lecturer_id_2;

            // Xác định GVHD1 hiện tại của SV (vừa gán ở Phase 1 hoặc đã có từ trước)
            $supervisor1 = $assignments[$student->id]['lec1'] ?? ($student->projects->supervisor_id1 ?? null);

            // Điều kiện gán: GV chưa full Limit2 VÀ GV đó không phải là GVHD1 (tránh trùng)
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
                $remainStudents2->push($student); // Nguyện vọng 2 không thành công (full hoặc trùng), chuyển sang phân bù
            }
        }

        // 2.2 Gán bù/Cân bằng (Balance Assignment) nếu cần thiết
        foreach ($remainStudents2 as $student) {
            $supervisor1 = $assignments[$student->id]['lec1'] ?? ($student->projects->supervisor_id1 ?? null);

            // Tìm giảng viên phù hợp nhất: Tải GVHD2 thấp nhất VÀ Khác GVHD1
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
        // PHASE 3: CẬP NHẬT CƠ SỞ DỮ LIỆU (Database Transaction)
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

                    // Chỉ update supervisor_id2 nếu CÓ thay đổi (có trong mảng assignments)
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
                        // Tạo mã đồ án tự động
                        'code' => Project::generateCode($batch, $student),
                        'title' => 'Chưa cập nhật tên đề tài',
                        'description' => 'Được phân công tự động bởi hệ thống',
                        'status' => 'draft',
                        'is_public' => false,
                    ]);
                }

                // Cập nhật trạng thái nguyện vọng thành 'done' để không xét lại lần sau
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

            \Illuminate\Support\Facades\Log::info('Auto Allocation Full Logic Executed:', $log);

            return back()->with('success', 'Phân công hoàn tất. GVHD1 & GVHD2 đã được cân bằng tải.')->with('auto_assign_log', $log);

        } catch (\Exception $e) {
            DB::rollBack();

            return back()->with('error', 'Lỗi transaction: '.$e->getMessage());
        }
    }

    // Kết thúc logic phân công tự động

    /**
     * Auto Allocation with Streaming Response (SSE)
     * Real-time progress update for UI
     */
    public function autoAssignStream(Request $request, $batchId)
    {
        $batch = Batch::findOrFail($batchId);

        // Disable output buffering để stream dữ liệu realtime
        if (ob_get_level()) {
            ob_end_clean();
        }

        return response()->stream(function () use ($batch, $batchId) {
            // 1. Setup & Pre-check
            $lecturers = $batch->lecturers;
            if ($lecturers->isEmpty()) {
                $this->sendStreamEvent('error', '❌ Chưa có giảng viên nào trong đợt này! Vui lòng thêm giảng viên vào đợt trước khi phân công tự động.');

                return;
            }

            // Tính toán tải hiện tại (Load Calculation)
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

            // Lấy danh sách sinh viên theo thứ tự ưu tiên (Active Only)
            $students = User::whereHas('studentBatches', fn ($q) => $q->where('batch_id', $batchId))
                ->where('active', true)
                ->with([
                    'projects' => fn ($q) => $q->where('batch_id', $batchId),
                    'aspirations' => fn ($q) => $q->where('batch_id', $batchId)->whereIn('status', ['pending', 'draft']),
                ])
                ->get()
                ->sortBy(function ($student) {
                    $asp = $student->aspirations->first();

                    // Ưu tiên người có nguyện vọng (has aspiration)
                    return $asp ? '0_'.($asp->updated_at ?? '9999') : '1_9999';
                });

            $totalStudents = $students->count();
            if ($totalStudents == 0) {
                $this->sendStreamEvent('error', 'Chưa có sinh viên nào đăng ký.');

                return;
            }

            // --- BÁO CÁO THỐNG KÊ (STATS REPORTING) ---
            $lecturerCount = $lecturers->count();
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
            $this->sendStreamEvent('info', "• Tỷ lệ trung bình ước tính: ~$avgLoad SV / 1 GV");
            usleep(500000);
            $this->sendStreamEvent('start', '🚀 Đang thực hiện thuật toán phân công...', ['total' => $totalStudents]);
            usleep(500000);
            // ------------------------------

            $limit = ceil($totalStudents / count($lecturerIds)); // Limit đơn giản cho SSE demo

            // 2. Calculation Phase (In-Memory Simulation)
            $assignments = [];
            $skippedCount = 0;
            $processed = 0;

            foreach ($students as $student) {
                $processed++;
                // Artificial Delay for UX
                usleep(50000); // 50ms

                $currentProject = $student->projects;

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

                // Logic Gán (Simplified for Stream Demo)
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

                // Priority 2: Random Balance
                if (! $assignedLecId) {
                    asort($lecturerLoad);
                    $assignedLecId = array_key_first($lecturerLoad);
                    $logMsg = 'Gán ngẫu nhiên (Cân bằng)';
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
                    $this->sendStreamEvent('progress', "SV {$student->username}: Lỗi - Không tìm thấy GV phù hợp", [
                        'current' => $processed,
                        'percent' => round(($processed / $totalStudents) * 100),
                    ]);
                }
            }

            // 3. Database Update Phase
            $this->sendStreamEvent('info', 'Đang lưu '.count($assignments).' phân công vào Database...');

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
                            'status' => 'in_progress',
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
                $this->sendStreamEvent('complete', "Hoàn tất! Đã phân công thành công $count sinh viên.", ['reload' => true]);

            } catch (\Exception $e) {
                DB::rollBack();
                $this->sendStreamEvent('error', 'Lỗi Database Transaction: '.$e->getMessage());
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

    /**
     * Phân công thủ công (Manual Assignment)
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

        // Kiểm tra xem giảng viên có thuộc danh sách giảng viên của đợt này không
        $batchLecturerIds = $batch->lecturers()->pluck('users.id')->toArray();

        if ($request->lecturer_id_1 && ! in_array($request->lecturer_id_1, $batchLecturerIds)) {
            return back()->withErrors(['lecturer_id_1' => 'Giảng viên 1 không thuộc danh sách giảng viên của đợt này.']);
        }
        if ($request->lecturer_id_2 && ! in_array($request->lecturer_id_2, $batchLecturerIds)) {
            return back()->withErrors(['lecturer_id_2' => 'Giảng viên 2 không thuộc danh sách giảng viên của đợt này.']);
        }

        // Kiểm tra sinh viên có thuộc đợt này không
        $student = User::whereHas('studentBatches', fn ($q) => $q->where('batch_id', $batchId))
            ->findOrFail($request->student_id);

        try {
            // Tìm đồ án đã có hoặc tạo mới
            $project = Project::updateOrCreate(
                ['student_id' => $student->id, 'batch_id' => $batchId],
                [
                    'supervisor_id1' => $request->lecturer_id_1,
                    'supervisor_id2' => $request->lecturer_id_2,
                ]
            );

            // Nếu đồ án mới được tạo, cập nhật thêm thông tin mặc định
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
     * Xuất danh sách phân công ra file Excel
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

        $exportMajorParam = ($major && $major !== 'all') ? $major : 'all';

        return Excel::download(new AllocationExport($students, $exportMajorParam, mb_strtoupper($batch->name, 'UTF-8')), $fileName);
    }
}
