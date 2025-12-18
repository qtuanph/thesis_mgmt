<?php

namespace App\Http\Controllers\Web\Student;

use App\Constants\MilestoneName;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class BatchController extends Controller
{
    /**
     * Get available batches cho student registration - CHỈ TRẢ VỀ CÁC ĐỢT CÒN DEADLINE
     */
    public function getAvailableBatches()
    {
        // Lấy các batch có semester ĐANG DIỄN RA
        $allBatches = \App\Models\Batch::with(['semester', 'milestones'])
                                ->whereHas('semester', function($q) {
                                    $q->where('start_date', '<=', Carbon::today())
                                      ->where('end_date', '>=', Carbon::today());
                                })
                                // Không cần check start_date của batch quá chặt, miễn là semester đang chạy
                                ->where('end_date', '>=', Carbon::today()) 
                                ->orderBy('start_date', 'asc')
                                ->get();

        // Lọc chỉ những đợt ĐANG TRONG thời gian đăng ký (milestone "Đăng ký nguyện vọng làm đồ án" đang active)
        $availableBatches = $allBatches->filter(function($batch) {
            $registrationMilestone = $batch->milestones()
                                          ->where('name', MilestoneName::REGISTRATION)
                                          ->first();
            return $registrationMilestone && $registrationMilestone->isActive();
        })->values(); // Reset array keys

        return response()->json([
            'success' => true,
            'batches' => $availableBatches
        ]);
    }

    /**
     * Check if student can register for batch
     */
    public function checkRegistrationEligibility($batchId)
    {
        $batch = \App\Models\Batch::with('milestones')->findOrFail($batchId);
        
        $registrationMilestone = $batch->milestones()
                                      ->where('name', MilestoneName::REGISTRATION)
                                      ->first();

        $canRegister = $registrationMilestone && $registrationMilestone->isActive();
        
        return response()->json([
            'success' => true,
            'can_register' => $canRegister,
            'batch' => $batch,
            'registration_deadline' => $registrationMilestone?->end_date
        ]);
    }

    /**
     * Show all available batches for student (web view)
     */
    public function index()
    {
        $user = Auth::user();
        
        $availableBatches = \App\Models\Batch::with(['semester', 'milestones'])
                                ->whereHas('semester', function($q) {
                                    $q->where('start_date', '<=', Carbon::today())
                                      ->where('end_date', '>=', Carbon::today());
                                })
                                ->orderBy('start_date', 'asc')
                                ->get();

        // Phân loại batches
        $currentBatches = collect();
        $upcomingBatches = collect();
        $completedBatches = collect();
        
        foreach ($availableBatches as $batch) {
            if ($batch->isCurrent()) {
                $currentBatches->push($batch);
            } elseif ($batch->isUpcoming()) {
                $upcomingBatches->push($batch);
            } else {
                $completedBatches->push($batch);
            }
        }

        return view('student.batches.index', compact(
            'user', 
            'currentBatches', 
            'upcomingBatches', 
            'completedBatches'
        ));
    }

    /**
     * Show detailed view of a batch for student
     */
    public function show($id)
    {
        $user = Auth::user();
        $batch = \App\Models\Batch::with(['semester', 'milestones', 'projects.student'])
                                 ->findOrFail($id);

        // Check if student can register
        $registrationMilestone = $batch->milestones()
                                      ->where('name', MilestoneName::REGISTRATION)
                                      ->first();
        
        $canRegister = $registrationMilestone && $registrationMilestone->isActive();
        
        // Check if student already registered
        $studentBatch = $user->studentBatches()->where('batch_id', $id)->first();
        $hasProject = $user->projects && $user->projects->batch_id == $id;

        return view('student.batches.show', compact(
            'user',
            'batch', 
            'canRegister', 
            'studentBatch',
            'hasProject'
        ));
    }
}
