<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Milestone;
use App\Models\Batch;
use App\Models\Semester;

class MilestoneController extends Controller
{
    /**
     * Display a listing of milestones - THÊM METHOD INDEX BỊ THIẾU
     */
    public function index()
    {
        // Redirect to index-all page (main milestone management)
        return redirect()->route('admin.milestones.index-all');
    }

    /**
     * Display milestone management for all batches - ENHANCED với DROPDOWN CASCADE
     */
    public function indexAll()
    {
        try {
            // Load semesters để tạo dropdown năm học
            $semesters = Semester::with(['batches' => function($query) {
                $query->with('milestones')
                      ->orderBy('start_date', 'asc');
            }])
            ->orderBy('start_date', 'desc')
            ->get();

            return view('admin.milestones.index-all', compact('semesters'));
            
        } catch (\Exception $e) {
            \Log::error('Error in milestone index-all: ' . $e->getMessage());
            
            return redirect()->route('admin.dashboard')
                            ->withErrors(['error' => 'Lỗi tải trang milestone: ' . $e->getMessage()]);
        }
    }

    /**
     * Get batches by semester - AJAX endpoint cho dropdown cascade
     */
    public function getBatchesBySemester(Request $request)
    {
        try {
            $semesterId = $request->get('semester_id');
            
            if (!$semesterId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Semester ID required'
                ]);
            }

            $batches = Batch::with(['milestones', 'semester'])
                           ->where('semester_id', $semesterId)
                           ->orderBy('start_date', 'asc') // CŨ TRƯỚC, MỚI SAU
                           ->get()
                           ->map(function($batch) {
                               return [
                                   'id' => $batch->id,
                                   'name' => $batch->name,  
                                   'code' => $batch->code,
                                   'start_date' => $batch->start_date instanceof \Carbon\Carbon 
                                                 ? $batch->start_date->format('Y-m-d')
                                                 : $batch->start_date,
                                   'end_date' => $batch->end_date instanceof \Carbon\Carbon 
                                               ? $batch->end_date->format('Y-m-d')
                                               : $batch->end_date,
                                   'is_completed' => $batch->isCompleted(),
                                   'milestones_count' => $batch->milestones->count()
                               ];
                           });

            return response()->json([
                'success' => true,
                'batches' => $batches
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error getting batches by semester: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get milestones by batch - FIX TIMEZONE ISSUE: CHỈ LẤY DATE, BỎ TIME
     */
    public function getMilestonesByBatch($batchId)
    {
        try {
            $batch = Batch::with(['milestones', 'semester'])->findOrFail($batchId);
            
            // KIỂM TRA BATCH ĐÃ HOÀN THÀNH HAY CHƯA
            if ($batch->isCompleted()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Đợt đồ án này đã hoàn thành. Không thể chỉnh sửa milestones!',
                    'batch_status' => 'completed'
                ]);
            }
            
            $milestones = $batch->milestones()
                               ->orderBy('start_date', 'asc')
                               ->get()
                               ->map(function($milestone) {
                                   // FIX: CHỈ LẤY DATE PART, BỎ TIME ĐỂ TRÁNH TIMEZONE ISSUES
                                   return [
                                       'id' => $milestone->id,
                                       'name' => $milestone->name,
                                       'description' => $milestone->description,
                                       'start_date' => $milestone->start_date instanceof \Carbon\Carbon 
                                                     ? $milestone->start_date->format('Y-m-d')
                                                     : $milestone->start_date,
                                       'end_date' => $milestone->end_date instanceof \Carbon\Carbon 
                                                   ? $milestone->end_date->format('Y-m-d')
                                                   : $milestone->end_date,
                                       'original_start_date' => $milestone->start_date,
                                       'original_end_date' => $milestone->end_date
                                   ];
                               });

            return response()->json([
                'success' => true,
                'milestones' => $milestones,
                'batch' => [
                    'id' => $batch->id,
                    'name' => $batch->name,
                    'start_date' => $batch->start_date instanceof \Carbon\Carbon 
                                  ? $batch->start_date->format('Y-m-d')
                                  : $batch->start_date,
                    'end_date' => $batch->end_date instanceof \Carbon\Carbon 
                                ? $batch->end_date->format('Y-m-d')
                                : $batch->end_date,
                    'is_completed' => false
                ]
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error getting milestones by batch: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Lỗi tải milestones: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update batch milestones - FIX: CHỈ LƯU DATE, KHÔNG CÓ TIME COMPONENT
     */
    public function updateBatchMilestones(Request $request)
    {
        try {
            $request->validate([
                'batch_id' => 'required|exists:batches,id',
                'milestones' => 'required|array|size:6',
                'milestones.*.id' => 'required|exists:milestones,id',
                'milestones.*.name' => 'required|string',
                'milestones.*.description' => 'required|string',
                'milestones.*.start_date' => 'required|date',
                'milestones.*.end_date' => 'required|date|after:milestones.*.start_date'
            ]);

            $batch = Batch::findOrFail($request->batch_id);
            
            // KIỂM TRA BATCH ĐÃ HOÀN THÀNH HAY CHƯA
            if ($batch->isCompleted()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Đợt đồ án này đã hoàn thành. Không thể chỉnh sửa milestones!'
                ]);
            }

            $updatedCount = 0;

            foreach ($request->milestones as $milestoneData) {
                $milestone = Milestone::findOrFail($milestoneData['id']);
                
                // FIX: CHỈ LƯU DATE (YYYY-MM-DD), KHÔNG CÓ TIME COMPONENT
                $startDate = \Carbon\Carbon::parse($milestoneData['start_date'])->format('Y-m-d');
                $endDate = \Carbon\Carbon::parse($milestoneData['end_date'])->format('Y-m-d');
                
                $milestone->update([
                    'name' => $milestoneData['name'],
                    'description' => $milestoneData['description'],
                    'start_date' => $startDate,
                    'end_date' => $endDate
                ]);
                
                $updatedCount++;
            }

            \Log::info("Updated {$updatedCount} milestones for batch {$batch->code}");

            return response()->json([
                'success' => true,
                'message' => "Đã cập nhật thành công {$updatedCount} milestones cho đợt {$batch->code}!"
            ]);
            
        } catch (\Exception $e) {
            \Log::error('Error updating batch milestones: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Lỗi cập nhật milestones: ' . $e->getMessage()
            ]);
        }
    }
}