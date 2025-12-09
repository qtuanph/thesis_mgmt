<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Batch, Semester, Milestone};
use Carbon\Carbon;
use Illuminate\Http\{Request, RedirectResponse};
use Illuminate\View\View;
use Illuminate\Pagination\{Paginator, LengthAwarePaginator};

class BatchController extends Controller
{
    /**
     * Display a listing of batches - Cũ trước, mới sau
     */
    public function index(): View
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
        $currentPage = Paginator::resolveCurrentPage();
        $paginatedBatches = new LengthAwarePaginator(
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
    public function create(): View
    {
        $semesters = Semester::where('end_date', '>=', Carbon::today())
                            ->orderBy('start_date', 'asc')
                            ->get();

        return view('admin.batches.create', compact('semesters'));
    }

    /**
     * Store a newly created batch
     */
    public function store(Request $request): RedirectResponse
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
                                Thời gian: " . Carbon::parse($batch->start_date)->format('d/m/Y') . " - " . Carbon::parse($batch->end_date)->format('d/m/Y') . "
                                Hệ thống đã tự động tạo 6 mốc thời gian chuẩn.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi tạo đợt: ' . $e->getMessage()]);
        }
    }

    /**
     * Tạo 6 milestones mặc định cho batch
     */
    private function createDefaultMilestones(Batch $batch): void
    {
        $milestones = [
            ['name' => 'Chọn đợt làm đồ án', 'description' => 'Sinh viên đăng ký chọn đợt đồ án'],
            ['name' => 'Phân công Giảng viên hướng dẫn', 'description' => 'Phân công giảng viên cho sinh viên'],
            ['name' => 'Nộp đề cương', 'description' => 'Sinh viên nộp đề cương đồ án'],
            ['name' => 'Nộp báo cáo tiến độ', 'description' => 'Sinh viên nộp báo cáo tiến độ giữa kỳ'],
            ['name' => 'Nộp đồ án cuối cùng', 'description' => 'Sinh viên hoàn thành và nộp đồ án'],
            ['name' => 'Cập nhật điểm từ hội đồng', 'description' => 'Hội đồng chấm và cập nhật điểm chính thức']
        ];

        $start = Carbon::parse($batch->start_date);
        $end = Carbon::parse($batch->end_date);
        $totalDays = $start->diffInDays($end);

        if ($totalDays < 5) {
            throw new \Exception("Thời gian đợt phải tối thiểu 6 ngày.");
        }

        $daysPerMilestone = (int) floor($totalDays / 6);

        foreach ($milestones as $index => $milestone) {
            $startDay = $index * $daysPerMilestone;
            $endDay = ($index === 5) ? $totalDays : ($index + 1) * $daysPerMilestone - 1;

            Milestone::create([
                'batch_id' => $batch->id,
                'name' => $milestone['name'],
                'description' => $milestone['description'],
                'start_date' => $start->copy()->addDays($startDay)->format('Y-m-d'),
                'end_date' => $start->copy()->addDays($endDay)->format('Y-m-d'),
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
    public function edit(int $id): View
    {
        $batch = Batch::with(['semester', 'milestones'])->findOrFail($id);
        $semesters = Semester::orderBy('start_date', 'asc')->get();
        return view('admin.batches.edit', compact('batch', 'semesters'));
    }

    /**
     * Update a batch
     */
    public function update(Request $request, int $id): RedirectResponse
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
                                Thời gian mới: " . Carbon::parse($batch->start_date)->format('d/m/Y') . " - " . Carbon::parse($batch->end_date)->format('d/m/Y'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi cập nhật: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove a batch - CHỈ XÓA ĐƯỢC NẾU CHƯA CÓ SINH VIÊN ĐĂNG KÝ
     */
    public function destroy(int $id): RedirectResponse
    {
        $batch = Batch::withCount(['projects', 'studentBatches'])->findOrFail($id);
        
        // Kiểm tra xem đã có sinh viên đăng ký chưa
        if ($batch->student_batches_count > 0) {
            return back()->withErrors([
                'error' => "Không thể xóa đợt này vì đã có {$batch->student_batches_count} sinh viên đăng ký. Vui lòng hủy đăng ký của sinh viên trước."
            ]);
        }
        
        // Kiểm tra xem đã có dự án chưa
        if ($batch->projects_count > 0) {
            return back()->withErrors([
                'error' => "Không thể xóa đợt này vì đã có {$batch->projects_count} dự án. Vui lòng xóa dự án trước."
            ]);
        }

        try {
            $batchName = $batch->name;
            $batchCode = $batch->code;
            
            // Xóa tất cả milestones trước
            $batch->milestones()->delete();
            
            // Xóa batch
            $batch->delete();

            return redirect()->route('admin.batches.index')
                            ->with('success', "Đã xóa đợt đồ án: {$batchName} ({$batchCode}) thành công.");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi khi xóa: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Tạo lại tất cả milestones dựa trên start_date và end_date hiện tại của batch
     */
    public function regenerateMilestones(int $id): RedirectResponse
    {
        $batch = Batch::with('milestones')->findOrFail($id);
        
        try {
            // Xóa tất cả milestones cũ
            $batch->milestones()->delete();
            
            // Tạo lại 6 milestones mới
            $this->createDefaultMilestones($batch);
            
            return back()->with('success', "Đã tạo lại 6 mốc thời gian cho đợt {$batch->name}. 
                Thời gian: " . Carbon::parse($batch->start_date)->format('d/m/Y') . " - " . Carbon::parse($batch->end_date)->format('d/m/Y'));
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi tạo lại milestones: ' . $e->getMessage()]);
        }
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
                    'start_date' => Carbon::parse($existingBatch->start_date)->format('Y-m-d'),
                    'end_date' => Carbon::parse($existingBatch->end_date)->format('Y-m-d'),
                    'start_date_formatted' => Carbon::parse($existingBatch->start_date)->format('d/m/Y'),
                    'end_date_formatted' => Carbon::parse($existingBatch->end_date)->format('d/m/Y'),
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
     * STUDENT VIEW: Get available batches - CHỈ TRẢ VỀ CÁC ĐỢT CÒN DEADLINE
     */
    public function getAvailableBatches()
    {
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
            return $registrationMilestone && $registrationMilestone->isActive();
        })->values(); // Reset array keys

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
