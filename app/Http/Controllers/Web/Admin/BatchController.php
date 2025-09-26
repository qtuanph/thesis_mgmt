<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Batch;
use App\Models\Semester;

class BatchController extends Controller
{
    /**
     * Display a listing of batches - FIX SORTING: CŨ TRƯỚC, MỚI SAU
     */
    public function index()
    {
        // Lấy tất cả batches với relationships
        $allBatches = Batch::with(['semester', 'milestones'])
                           ->get();
        
        // Phân loại theo trạng thái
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
        
        // FIX SORTING: CŨ TRƯỚC, MỚI SAU CHO TẤT CẢ NHÓM
        $currentBatches = $currentBatches->sortBy('start_date'); // Cũ trước, mới sau
        $upcomingBatches = $upcomingBatches->sortBy('start_date'); // Cũ trước, mới sau
        $completedBatches = $completedBatches->sortBy('start_date'); // Cũ trước, mới sau (thay vì sortByDesc)
        
        // Ghép lại theo thứ tự: Current → Upcoming → Completed
        $batches = $currentBatches->merge($upcomingBatches)->merge($completedBatches);
        
        // Convert to paginated collection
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
     * Show the form for creating a new batch - SEMESTER SORTING: CŨ TRƯỚC, MỚI SAU
     */
    public function create()
    {
        $semesters = Semester::where('end_date', '>=', now())
                            ->orderBy('start_date', 'asc') // CŨ TRƯỚC, MỚI SAU
                            ->get();
        
        return view('admin.batches.create', compact('semesters'));
    }

    /**
     * Store a newly created batch - FIX TÊN BATCH GENERATION
     */
    public function store(Request $request)
    {
        $request->validate([
            'semester_id' => 'required|exists:semesters,id',
            'batch_number' => 'required|integer|min:1|max:3', // CHỈ 3 ĐỢT
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ], [
            'end_date.after' => 'Ngày kết thúc phải sau ngày bắt đầu',
            'batch_number.required' => 'Vui lòng chọn số đợt',
            'batch_number.max' => 'Chỉ có tối đa 3 đợt trong một học kỳ',
        ]);

        $semester = Semester::find($request->semester_id);
        
        // Tạo code để check trùng lặp
        $code = $semester->code . '_DOT' . $request->batch_number;
        
        // KIỂM TRA TRỰC TIẾP TRONG DATABASE
        $existingBatch = Batch::where('code', $code)->first();
        
        if ($existingBatch) {
            return back()->withErrors([
                'batch_number' => "❌ Lỗi: Đợt {$request->batch_number} đã tồn tại trong học kỳ này!"
            ])->withInput();
        }

        // FIX: TẠO TÊN ĐÚNG FORMAT - BỎ "Năm học" THỪA
        $name = "Đợt {$request->batch_number} {$semester->semester} {$semester->academic_year}";

        try {
            // Tạo batch mới
            $batch = Batch::create([
                'semester_id' => $request->semester_id,
                'code' => $code,
                'name' => $name,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ]);

            // TỰ ĐỘNG TẠO 6 MILESTONES CỐ ĐỊNH CHO BATCH MỚI
            $this->createDefaultMilestones($batch);

            \Log::info("Created new batch with 6 milestones: {$batch->code}");

            return redirect()->route('admin.batches.index')
                            ->with('success', "✅ Tạo đợt đồ án mới thành công! 
                                              
                                              📋 Đợt vừa tạo: {$batch->name} ({$batch->code})
                                              📅 Thời gian: {$batch->start_date->format('d/m/Y')} - {$batch->end_date->format('d/m/Y')}
                                              🎯 Đã tự động tạo 6 milestones chuẩn");
                            
        } catch (\Exception $e) {
            \Log::error("Error creating batch: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi tạo đợt: ' . $e->getMessage()]);
        }
    }

    /**
     * TẠO 6 MILESTONES MẶC ĐỊNH KHI TẠO BATCH MỚI
     */
    private function createDefaultMilestones($batch)
    {
        // 6 milestones cố định theo thứ tự
        $standardMilestones = [
            [
                'name' => 'Chọn đợt làm đồ án',
                'description' => 'Thời gian sinh viên đăng ký chọn đợt đồ án phù hợp'
            ],
            [
                'name' => 'Phân công Giảng viên hướng dẫn',
                'description' => 'Thời gian phân công giảng viên cho sinh viên'
            ],
            [
                'name' => 'Nộp đề cương',
                'description' => 'Thời gian sinh viên nộp đề cương đồ án'
            ],
            [
                'name' => 'Nộp báo cáo tiến độ',
                'description' => 'Thời gian sinh viên nộp báo cáo tiến độ giữa kỳ'
            ],
            [
                'name' => 'Nộp đồ án cuối cùng',
                'description' => 'Thời gian sinh viên hoàn thành và nộp đồ án tốt nghiệp'
            ],
            [
                'name' => 'Cập nhật điểm từ hội đồng',
                'description' => 'Thời gian hội đồng chấm và cập nhật điểm chính thức'
            ]
        ];

        // Tính toán thời gian mặc định cho từng milestone
        $batchStart = new \DateTime($batch->start_date);
        $batchEnd = new \DateTime($batch->end_date);
        $totalDays = $batchStart->diff($batchEnd)->days;
        
        // Chia đều 6 milestones trong khoảng thời gian batch
        $milestoneLength = floor($totalDays / 6);
        
        foreach ($standardMilestones as $index => $milestoneTemplate) {
            $startDay = $index * $milestoneLength;
            $endDay = ($index + 1) * $milestoneLength - 1;
            
            // Đảm bảo milestone cuối cùng kết thúc đúng ngày batch
            if ($index === 5) {
                $endDay = $totalDays;
            }
            
            $milestoneStart = clone $batchStart;
            $milestoneStart->add(new \DateInterval("P{$startDay}D"));
            
            $milestoneEnd = clone $batchStart;
            $milestoneEnd->add(new \DateInterval("P{$endDay}D"));
            
            // Tạo milestone
            \App\Models\Milestone::create([
                'batch_id' => $batch->id,
                'name' => $milestoneTemplate['name'],
                'description' => $milestoneTemplate['description'],
                'start_date' => $milestoneStart->format('Y-m-d'),
                'end_date' => $milestoneEnd->format('Y-m-d'),
                'created_at' => now()
            ]);
        }
        
        \Log::info("Created 6 default milestones for batch {$batch->code}");
    }

    /**
     * Display the specified batch - CHỈ CÓ 1 METHOD SHOW
     */
    public function show($id)
    {
        $batch = Batch::with(['semester', 'milestones', 'projects'])
                      ->findOrFail($id);
        
        return view('admin.batches.show', compact('batch'));
    }

    /**
     * Show the form for editing the specified batch - SEMESTER SORTING: CŨ TRƯỚC, MỚI SAU
     */
    public function edit($id)
    {
        $batch = Batch::with(['semester', 'milestones'])->findOrFail($id);
        $semesters = Semester::orderBy('start_date', 'asc')->get(); // CŨ TRƯỚC, MỚI SAU
        
        \Log::info("Editing batch {$id}", [
            'code' => $batch->code,
            'name' => $batch->name,
            'start_date' => $batch->start_date,
            'end_date' => $batch->end_date,
            'milestones_count' => $batch->milestones->count()
        ]);
        
        return view('admin.batches.edit', compact('batch', 'semesters'));
    }

    /**
     * Update the specified batch - SỬA ĐỂ KHÔNG UPDATE updated_at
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
            // CHỈ UPDATE CÁC FIELD CÓ SẴN - KHÔNG CÓ updated_at
            $batch->update([
                'name' => $request->name,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
            ]);

            \Log::info("Updated batch {$batch->code}", [
                'id' => $batch->id,
                'name' => $batch->name,
                'date_range' => "{$batch->start_date} → {$batch->end_date}"
            ]);

            return redirect()->route('admin.batches.index')
                            ->with('success', "✅ Cập nhật đợt đồ án thành công!
                                              
                                              📋 Đợt đã cập nhật: {$batch->name} ({$batch->code})
                                              📅 Thời gian mới: {$batch->start_date->format('d/m/Y')} - {$batch->end_date->format('d/m/Y')}");
                            
        } catch (\Exception $e) {
            \Log::error("Error updating batch: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi cập nhật: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Remove the specified batch from storage
     */
    public function destroy($id)
    {
        $batch = Batch::findOrFail($id);
        $batch->delete();

        return redirect()->route('admin.batches.index')
                        ->with('success', 'Xóa đợt đồ án thành công!');
    }

    /**
     * Check if batch exists - AJAX endpoint - FIX ĐỂ THỰC SỰ CHECK
     */
    public function checkBatchExists(Request $request)
    {
        try {
            $semesterId = $request->get('semester_id');
            $batchNumber = $request->get('batch_number');
            
            \Log::info('=== BATCH EXISTENCE CHECK ===', [
                'semester_id' => $semesterId,
                'batch_number' => $batchNumber,
                'method' => $request->method(),
                'url' => $request->fullUrl()
            ]);
            
            if (!$semesterId || !$batchNumber) {
                return response()->json([
                    'exists' => false,
                    'message' => 'Missing parameters',
                    'debug' => [
                        'semester_id' => $semesterId,
                        'batch_number' => $batchNumber
                    ]
                ]);
            }
            
            $semester = Semester::find($semesterId);
            if (!$semester) {
                return response()->json([
                    'exists' => false,
                    'message' => 'Semester not found'
                ]);
            }
            
            // Tạo code để check
            $code = $semester->code . '_DOT' . $batchNumber;
            $existingBatch = Batch::where('code', $code)->first();
            
            \Log::info('Batch existence check result:', [
                'generated_code' => $code,
                'batch_found' => $existingBatch ? true : false,
                'batch_details' => $existingBatch ? [
                    'id' => $existingBatch->id,
                    'name' => $existingBatch->name,
                    'start_date' => $existingBatch->start_date,
                    'end_date' => $existingBatch->end_date
                ] : null
            ]);
            
            if ($existingBatch) {
                return response()->json([
                    'exists' => true,
                    'batch' => [
                        'id' => $existingBatch->id,
                        'name' => $existingBatch->name,
                        'code' => $existingBatch->code,
                        'start_date' => $existingBatch->start_date->format('Y-m-d'),
                        'end_date' => $existingBatch->end_date->format('Y-m-d'),
                        'start_date_formatted' => $existingBatch->start_date->format('d/m/Y'),
                        'end_date_formatted' => $existingBatch->end_date->format('d/m/Y'),
                        'milestones_count' => $existingBatch->milestones->count()
                    ],
                    'message' => "Đợt {$batchNumber} đã tồn tại trong học kỳ này"
                ]);
            } else {
                return response()->json([
                    'exists' => false,
                    'message' => "Đợt {$batchNumber} chưa tồn tại, có thể tạo mới",
                    'debug' => [
                        'searched_code' => $code,
                        'semester_code' => $semester->code,
                        'batch_number' => $batchNumber
                    ]
                ]);
            }
            
        } catch (\Exception $e) {
            \Log::error('Error in checkBatchExists:', [
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ]);
            
            return response()->json([
                'exists' => false,
                'error' => 'Server error: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * STUDENT VIEW: Get available batches cho student registration
     */
    public function getAvailableBatches()
    {
        $availableBatches = Batch::with(['semester', 'milestones'])
                                ->whereHas('semester', function($q) {
                                    $q->where('end_date', '>=', now());
                                })
                                ->where('end_date', '>=', now())
                                ->orderBy('start_date', 'asc')
                                ->get();

        return response()->json([
            'success' => true,
            'batches' => $availableBatches
        ]);
    }

    /**
     * STUDENT VIEW: Check if student can register for batch
     */
    public function checkRegistrationEligibility($batchId)
    {
        $batch = Batch::with('milestones')->findOrFail($batchId);
        
        $registrationMilestone = $batch->milestones()
                                      ->where('name', 'Chọn đợt làm đồ án')
                                      ->first();

        $canRegister = $registrationMilestone && now()->lte($registrationMilestone->end_date);
        
        return response()->json([
            'success' => true,
            'can_register' => $canRegister,
            'batch' => $batch,
            'registration_deadline' => $registrationMilestone?->end_date
        ]);
    }
}