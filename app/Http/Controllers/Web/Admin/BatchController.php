<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Batch;
use App\Models\Semester;
use Carbon\Carbon;

class BatchController extends Controller
{
    /**
     * Display a listing of batches - Cũ trước, mới sau
     */
    public function index()
    {
        $allBatches = Batch::with(['semester', 'milestones'])->get();

        $currentBatches = collect();
        $upcomingBatches = collect();
        $completedBatches = collect();

        foreach ($allBatches as $batch) {
            if ($batch->isCurrent()) {
                $currentBatches->push($batch);
            } elseif ($batch->isUpcoming()) {
                $upcomingBatches->push($batch);
            } else {
                $completedBatches->push($batch);
            }
        }

        $currentBatches = $currentBatches->sortBy('start_date');
        $upcomingBatches = $upcomingBatches->sortBy('start_date');
        $completedBatches = $completedBatches->sortBy('start_date');

        $batches = $currentBatches->merge($upcomingBatches)->merge($completedBatches);

        $perPage = 15;
        $currentPage = \Illuminate\Pagination\Paginator::resolveCurrentPage();
        $paginatedBatches = new \Illuminate\Pagination\LengthAwarePaginator(
            $batches->forPage($currentPage, $perPage),
            $batches->count(),
            $perPage,
            $currentPage,
            ['path' => request()->url()]
        );

        return view('admin.batches.index', compact('paginatedBatches'));
    }

    /**
     * Show the form for creating a new batch
     */
    public function create()
    {
        $semesters = Semester::where('end_date', '>=', Carbon::today())
                            ->orderBy('start_date', 'asc')
                            ->get();

        return view('admin.batches.create', compact('semesters'));
    }

    /**
     * Store a newly created batch
     */
    public function store(Request $request)
    {
        $request->validate([
            'semester_id' => 'required|exists:semesters,id',
            'batch_number' => 'required|integer|min:1|max:3',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ], [
            'end_date.after' => 'Ngày kết thúc phải sau ngày bắt đầu',
            'batch_number.required' => 'Vui lòng chọn số đợt',
            'batch_number.max' => 'Chỉ có tối đa 3 đợt trong một học kỳ',
        ]);

        $semester = Semester::find($request->semester_id);
        $code = $semester->code . '_DOT' . $request->batch_number;

        if (Batch::where('code', $code)->exists()) {
            return back()->withErrors([
                'batch_number' => "Đợt {$request->batch_number} đã tồn tại trong học kỳ này."
            ])->withInput();
        }

        $name = "Đợt {$request->batch_number} {$semester->semester} {$semester->academic_year}";

        try {
            $batch = Batch::create([
                'semester_id' => $request->semester_id,
                'code' => $code,
                'name' => $name,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ]);

            $this->createDefaultMilestones($batch);

            return redirect()->route('admin.batches.index')
                            ->with('success', "Tạo đợt đồ án mới thành công. 
                                Đợt vừa tạo: {$batch->name} ({$batch->code})
                                Thời gian: " . \Carbon\Carbon::parse($batch->start_date)->format('d/m/Y') . " - " . \Carbon\Carbon::parse($batch->end_date)->format('d/m/Y') . "
                                Hệ thống đã tự động tạo 6 mốc thời gian chuẩn.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi tạo đợt: ' . $e->getMessage()]);
        }
    }

    /**
     * Tạo 6 milestones mặc định cho batch
     */
    private function createDefaultMilestones($batch)
    {
        $standardMilestones = [
            ['name' => 'Chọn đợt làm đồ án', 'description' => 'Sinh viên đăng ký chọn đợt đồ án'],
            ['name' => 'Phân công Giảng viên hướng dẫn', 'description' => 'Phân công giảng viên cho sinh viên'],
            ['name' => 'Nộp đề cương', 'description' => 'Sinh viên nộp đề cương đồ án'],
            ['name' => 'Nộp báo cáo tiến độ', 'description' => 'Sinh viên nộp báo cáo tiến độ giữa kỳ'],
            ['name' => 'Nộp đồ án cuối cùng', 'description' => 'Sinh viên hoàn thành và nộp đồ án'],
            ['name' => 'Cập nhật điểm từ hội đồng', 'description' => 'Hội đồng chấm và cập nhật điểm chính thức']
        ];

        $batchStart = new \DateTime($batch->start_date);
        $batchEnd = new \DateTime($batch->end_date);
        $totalDays = $batchStart->diff($batchEnd)->days + 1;

        if ($totalDays < 6) {
            throw new \Exception("Thời gian của một đợt phải tối thiểu 6 ngày.");
        }

        $milestoneLength = floor($totalDays / 6);

        foreach ($standardMilestones as $index => $milestoneTemplate) {
            $startDay = $index * $milestoneLength;
            $endDay = ($index + 1) * $milestoneLength - 1;

            if ($index === 5) {
                $endDay = $totalDays;
            }

            $milestoneStart = clone $batchStart;
            $milestoneStart->add(new \DateInterval("P{$startDay}D"));

            $milestoneEnd = clone $batchStart;
            $milestoneEnd->add(new \DateInterval("P{$endDay}D"));

            \App\Models\Milestone::create([
                'batch_id' => $batch->id,
                'name' => $milestoneTemplate['name'],
                'description' => $milestoneTemplate['description'],
                'start_date' => $milestoneStart->format('Y-m-d'),
                'end_date' => $milestoneEnd->format('Y-m-d'),
            ]);
        }
    }

    /**
     * Display a batch
     */
    public function show($id)
    {
        $batch = Batch::with(['semester', 'milestones', 'projects'])->findOrFail($id);
        return view('admin.batches.show', compact('batch'));
    }

    /**
     * Show the form for editing the specified batch
     */
    public function edit($id)
    {
        $batch = Batch::with(['semester', 'milestones'])->findOrFail($id);
        $semesters = Semester::orderBy('start_date', 'asc')->get();
        return view('admin.batches.edit', compact('batch', 'semesters'));
    }

    /**
     * Update a batch
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ], [
            'end_date.after' => 'Ngày kết thúc phải sau ngày bắt đầu',
        ]);

        $batch = Batch::findOrFail($id);

        try {
            $batch->update([
                'name' => $request->name,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ]);

            return redirect()->route('admin.batches.index')
                            ->with('success', "Cập nhật đợt đồ án thành công. 
                                Đợt đã cập nhật: {$batch->name} ({$batch->code})
                                Thời gian mới: " . \Carbon\Carbon::parse($batch->start_date)->format('d/m/Y') . " - " . \Carbon\Carbon::parse($batch->end_date)->format('d/m/Y'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi cập nhật: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove a batch
     */
    public function destroy($id)
    {
        $batch = Batch::findOrFail($id);
        $batch->delete();

        return redirect()->route('admin.batches.index')
                        ->with('success', 'Xóa đợt đồ án thành công.');
    }

    /**
     * Check if batch exists - AJAX endpoint
     */
    public function checkBatchExists(Request $request)
    {
        $semesterId = $request->get('semester_id');
        $batchNumber = $request->get('batch_number');

        if (!$semesterId || !$batchNumber) {
            return response()->json([
                'exists' => false,
                'message' => 'Thiếu tham số.'
            ]);
        }

        $semester = Semester::find($semesterId);
        if (!$semester) {
            return response()->json([
                'exists' => false,
                'message' => 'Không tìm thấy học kỳ.'
            ]);
        }

        $code = $semester->code . '_DOT' . $batchNumber;
        $existingBatch = Batch::where('code', $code)->first();

        if ($existingBatch) {
            return response()->json([
                'exists' => true,
                'batch' => [
                    'id' => $existingBatch->id,
                    'name' => $existingBatch->name,
                    'code' => $existingBatch->code,
                    'start_date' => \Carbon\Carbon::parse($existingBatch->start_date)->format('Y-m-d'),
                    'end_date' => \Carbon\Carbon::parse($existingBatch->end_date)->format('Y-m-d'),
                    'start_date_formatted' => \Carbon\Carbon::parse($existingBatch->start_date)->format('d/m/Y'),
                    'end_date_formatted' => \Carbon\Carbon::parse($existingBatch->end_date)->format('d/m/Y'),
                    'milestones_count' => $existingBatch->milestones->count()
                ],
                'message' => "Đợt {$batchNumber} đã tồn tại trong học kỳ này."
            ]);
        } else {
            return response()->json([
                'exists' => false,
                'message' => "Đợt {$batchNumber} chưa tồn tại, có thể tạo mới."
            ]);
        }
    }

    /**
     * STUDENT VIEW: Get available batches
     */
    public function getAvailableBatches()
    {
        $availableBatches = Batch::with(['semester', 'milestones'])
                                ->whereHas('semester', function($q) {
                                    $q->where('end_date', '>=', Carbon::today());
                                })
                                ->where('end_date', '>=', Carbon::today())
                                ->orderBy('start_date', 'asc')
                                ->get();

        return response()->json([
            'success' => true,
            'batches' => $availableBatches
        ]);
    }

    /**
     * STUDENT VIEW: Check registration eligibility
     */
    public function checkRegistrationEligibility($batchId)
    {
        $batch = Batch::with('milestones')->findOrFail($batchId);

        $registrationMilestone = $batch->milestones()
                                      ->where('name', 'Chọn đợt làm đồ án')
                                      ->first();

        $canRegister = $registrationMilestone && $registrationMilestone->isActive();

        return response()->json([
            'success' => true,
            'can_register' => $canRegister,
            'batch' => $batch,
            'registration_deadline' => $registrationMilestone?->end_date
        ]);
    }
}
