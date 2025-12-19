<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Batch;
use App\Models\Milestone;
use App\Models\Semester;
use Carbon\Carbon;
use Illuminate\Http\Request;

class MilestoneController extends Controller
{
    /**
     * Redirect index về index-all
     */
    public function index()
    {
        return redirect()->route('admin.milestones.index-all');
    }

    /**
     * Quản lý milestones cho tất cả batches
     */
    public function indexAll()
    {
        $semesters = Semester::with(['batches' => function ($query) {
            $query->with('milestones')
                ->orderBy('start_date', 'asc'); // cũ trước, mới sau
        }])
            ->orderBy('start_date', 'desc')
            ->get();

        // Determine current semester
        $currentSemester = null;

        // 1. If date provided via batch_id
        if (request('batch_id')) {
            $batch = Batch::find(request('batch_id'));
            if ($batch) {
                $currentSemester = $semesters->firstWhere('id', $batch->semester_id);
            }
        }

        // 2. If not found, use current date
        if (! $currentSemester) {
            $currentSemester = $semesters->first(function ($semester) {
                return now()->between(Carbon::parse($semester->start_date), Carbon::parse($semester->end_date));
            });
        }

        // 3. Fallback to latest
        if (! $currentSemester) {
            $currentSemester = $semesters->first();
        }

        return view('admin.milestones.index-all', compact('semesters', 'currentSemester'));
    }

    /**
     * AJAX: Lấy batches theo semester
     */
    public function getBatchesBySemester(Request $request)
    {
        $semesterId = $request->get('semester_id');
        if (! $semesterId) {
            return response()->json([
                'success' => false,
                'message' => 'Thiếu semester_id',
            ]);
        }

        $batches = Batch::with(['milestones', 'semester'])
            ->where('semester_id', $semesterId)
            ->orderBy('start_date', 'asc') // cũ trước, mới sau
            ->get()
            ->map(function ($batch) {
                return [
                    'id' => $batch->id,
                    'name' => $batch->name,
                    'code' => $batch->code,
                    'start_date' => Carbon::parse($batch->start_date)->format('Y-m-d'),
                    'end_date' => Carbon::parse($batch->end_date)->format('Y-m-d'),
                    'is_completed' => $batch->isCompleted(),
                    'milestones_count' => $batch->milestones->count(),
                ];
            });

        return response()->json([
            'success' => true,
            'batches' => $batches,
        ]);
    }

    /**
     * AJAX: Lấy milestones theo batch
     */
    public function getMilestonesByBatch($batchId)
    {
        $batch = Batch::with(['milestones', 'semester'])->findOrFail($batchId);

        if ($batch->isCompleted() || ($batch->semester && $batch->semester->isPast())) {
            return response()->json([
                'success' => false,
                'error' => 'Đợt đồ án hoặc học kỳ đã kết thúc, không thể chỉnh sửa milestones!',
                'batch_status' => 'completed',
            ]);
        }

        $milestones = $batch->milestones()
            ->orderBy('id', 'asc') // luôn giữ thứ tự gốc (7 milestones chuẩn)
            ->get()
            ->map(function ($milestone) {
                return [
                    'id' => $milestone->id,
                    'name' => $milestone->name,
                    'description' => $milestone->description,
                    'start_date' => Carbon::parse($milestone->start_date)->format('Y-m-d'),
                    'end_date' => Carbon::parse($milestone->end_date)->format('Y-m-d'),
                ];
            });

        return response()->json([
            'success' => true,
            'milestones' => $milestones,
            'batch' => [
                'id' => $batch->id,
                'name' => $batch->name,
                'start_date' => Carbon::parse($batch->start_date)->format('Y-m-d'),
                'end_date' => Carbon::parse($batch->end_date)->format('Y-m-d'),
                'is_completed' => false,
            ],
        ]);
    }

    /**
     * Cập nhật milestones cho batch (chỉ update ngày)
     */
    public function updateBatchMilestones(Request $request)
    {
        $request->validate([
            'batch_id' => 'required|exists:batches,id',
            'milestones' => 'required|array|size:7',
            'milestones.*.id' => 'required|exists:milestones,id',
            'milestones.*.start_date' => 'required|date',
            'milestones.*.end_date' => 'required|date|after:milestones.*.start_date',
        ]);

        $batch = Batch::with('semester')->findOrFail($request->batch_id);

        if ($batch->isCompleted() || ($batch->semester && $batch->semester->isPast())) {
            return response()->json([
                'success' => false,
                'error' => 'Đợt đồ án hoặc học kỳ đã kết thúc, không thể chỉnh sửa milestones!',
            ]);
        }

        foreach ($request->milestones as $milestoneData) {
            $milestone = Milestone::findOrFail($milestoneData['id']);
            $milestone->update([
                'start_date' => Carbon::parse($milestoneData['start_date'])->format('Y-m-d'),
                'end_date' => Carbon::parse($milestoneData['end_date'])->format('Y-m-d'),
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => "Đã cập nhật thành công 7 milestones cho đợt {$batch->code}",
        ]);
    }
}
