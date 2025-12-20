<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ChangeRequest;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;
 

class ChangeRequestController extends Controller
{
    /**
     * Display listing of change requests
     */
    public function index(Request $request)
    {
        $query = ChangeRequest::with(['student', 'project', 'oldSupervisor', 'newSupervisor']);
        
        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->whereHas('student', function($q2) use ($search) {
                    $q2->where('display_name', 'LIKE', "%{$search}%")
                       ->orWhere('username', 'LIKE', "%{$search}%");
                })
                ->orWhereHas('project', function($q2) use ($search) {
                    $q2->where('title', 'LIKE', "%{$search}%")
                       ->orWhere('code', 'LIKE', "%{$search}%");
                });
            });
        }
        
        $changeRequests = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Statistics
        $stats = [
            'total' => ChangeRequest::count(),
            'pending' => ChangeRequest::pending()->count(),
            'approved' => ChangeRequest::approved()->count(),
            'rejected' => ChangeRequest::rejected()->count()
        ];
        
        return view('admin.change-requests.index', compact('changeRequests', 'stats'));
    }

    /**
     * Show detailed view of change request - ENHANCED VERSION
     */
    public function show($id)
    {
        $changeRequest = ChangeRequest::with([
            'student',
            'project.batch.semester',
            'project.supervisor1', // Load current supervisors
            'project.supervisor2',
            'oldSupervisor',
            'newSupervisor'
        ])->findOrFail($id);
        
        return view('admin.change-requests.show', compact('changeRequest'));
    }

    /**
     * Approve change request với automatic project update
     */
    public function approve(Request $request, $id)
    {
        $request->validate([
            'admin_response' => 'nullable|string|max:1000'
        ]);

        $changeRequest = ChangeRequest::findOrFail($id);
        
        if (!$changeRequest->canBeModified()) {
            return back()->withErrors(['error' => 'Yêu cầu này đã được xử lý rồi.']);
        }

        try {
            DB::beginTransaction();
            
            // Update change request status
            $changeRequest->update([
                'status' => 'approved',
                'admin_response' => $request->admin_response ?? 'Yêu cầu được phê duyệt'
            ]);

            // Update project supervisor automatically
            $project = $changeRequest->project;
            $field = $changeRequest->supervisor_type === 'supervisor1' ? 'supervisor_id1' : 'supervisor_id2';
            
            // VALIDATION: Ensure supervisor1 != supervisor2
            if ($changeRequest->supervisor_type === 'supervisor1') {
                // Đang đổi GVHD1 -> không được trùng GVHD2
                if ($changeRequest->new_supervisor_id == $project->supervisor_id2) {
                    DB::rollback();
                    return back()->withErrors(['error' => 'Không thể phê duyệt: GVHD chính không được trùng với GVHD phụ hiện tại. Vui lòng từ chối yêu cầu này.']);
                }
            } else {
                // Đang đổi GVHD2 -> không được trùng GVHD1
                if ($changeRequest->new_supervisor_id == $project->supervisor_id1) {
                    DB::rollback();
                    return back()->withErrors(['error' => 'Không thể phê duyệt: GVHD phụ không được trùng với GVHD chính hiện tại. Vui lòng từ chối yêu cầu này.']);
                }
            }
            
            $project->update([
                $field => $changeRequest->new_supervisor_id,
                'status' => $changeRequest->new_supervisor_id ? 'in_progress' : ($project->supervisor_id1 || $project->supervisor_id2 ? 'in_progress' : 'draft')
            ]);

            // Create notification for student
            $newSupervisorName = $changeRequest->newSupervisor ? $changeRequest->newSupervisor->display_name : 'Đã xóa GVHD phụ';
            Notification::create([
                'user_id' => $changeRequest->student_id,
                'title' => 'Yêu cầu đổi GVHD được phê duyệt',
                'message' => "Yêu cầu đổi {$changeRequest->supervisor_type_display} của bạn đã được phê duyệt. " . ($changeRequest->newSupervisor ? "GVHD mới: {$newSupervisorName}" : "GVHD phụ đã được xóa"),
                'type' => 'success',
                'related_id' => $changeRequest->project_id,
                'related_type' => 'project',
                'is_read' => false
            ]);

            // Create notification for new supervisor (only if not removing)
            if ($changeRequest->new_supervisor_id) {
                Notification::create([
                    'user_id' => $changeRequest->new_supervisor_id,
                    'title' => 'Được phân công làm GVHD mới',
                    'message' => "Bạn được phân công làm {$changeRequest->supervisor_type_display} cho sinh viên {$changeRequest->student->display_name} - Đồ án: {$project->title}",
                    'type' => 'info',
                    'related_id' => $changeRequest->project_id,
                    'related_type' => 'project',
                    'is_read' => false
                ]);
            }

            // Create notification for old supervisor (if exists)
            if ($changeRequest->old_supervisor_id) {
                Notification::create([
                    'user_id' => $changeRequest->old_supervisor_id,
                    'title' => 'Thay đổi phân công GVHD',
                    'message' => "Bạn đã được thay thế khỏi vị trí {$changeRequest->supervisor_type_display} cho đồ án {$project->title} của sinh viên {$changeRequest->student->display_name}",
                    'type' => 'warning',
                    'related_id' => $changeRequest->project_id,
                    'related_type' => 'project',
                    'is_read' => false
                ]);
            }

            DB::commit();

            return redirect()->route('admin.change-requests.index')
                            ->with('success', 'Đã phê duyệt yêu cầu đổi GVHD và cập nhật đồ án thành công!');
                            
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Lỗi phê duyệt: ' . $e->getMessage()]);
        }
    }

    /**
     * Reject change request với detailed notification
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'admin_response' => 'required|string|max:1000'
        ], [
            'admin_response.required' => 'Vui lòng nhập lý do từ chối'
        ]);

        $changeRequest = ChangeRequest::findOrFail($id);
        
        if (!$changeRequest->canBeModified()) {
            return back()->withErrors(['error' => 'Yêu cầu này đã được xử lý rồi.']);
        }

        try {
            $changeRequest->update([
                'status' => 'rejected',
                'admin_response' => $request->admin_response
            ]);
            
            // Create notification for student
            Notification::create([
                'user_id' => $changeRequest->student_id,
                'title' => 'Yêu cầu đổi GVHD bị từ chối',
                'message' => "Yêu cầu đổi {$changeRequest->supervisor_type_display} của bạn đã bị từ chối. Lý do: {$request->admin_response}",
                'type' => 'danger',
                'related_id' => $changeRequest->project_id,
                'related_type' => 'project',
                'is_read' => false
            ]);

            

            return redirect()->route('admin.change-requests.index')
                            ->with('success', 'Đã từ chối yêu cầu đổi GVHD.');
                            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi từ chối: ' . $e->getMessage()]);
        }
    }

    /**
     * Bulk approve multiple requests
     */
    public function bulkApprove(Request $request)
    {
        $request->validate([
            'request_ids' => 'required|array',
            'request_ids.*' => 'exists:change_requests,id',
            'bulk_response' => 'nullable|string|max:500'
        ]);

        $approvedCount = 0;
        $errors = [];

        foreach ($request->request_ids as $requestId) {
            try {
                $changeRequest = ChangeRequest::findOrFail($requestId);
                
                if ($changeRequest->canBeModified()) {
                    $changeRequest->approve($request->bulk_response ?? 'Phê duyệt hàng loạt');
                    $approvedCount++;
                }
                
            } catch (\Exception $e) {
                $errors[] = "Lỗi xử lý yêu cầu ID {$requestId}: " . $e->getMessage();
            }
        }

        if ($approvedCount > 0) {
            // bulk approve completed
        }

        if (empty($errors)) {
            return back()->with('success', "Đã phê duyệt {$approvedCount} yêu cầu đổi GVHD!");
        } else {
            return back()->with('warning', "Phê duyệt {$approvedCount} yêu cầu thành công. Lỗi: " . implode(', ', $errors));
        }
    }

    /**
     * Delete change request với cascade cleanup
     */
    public function destroy($id)
    {
        $changeRequest = ChangeRequest::findOrFail($id);
        $studentName = $changeRequest->student->username;
        
        try {
            // Delete related notifications if needed
            Notification::where('related_type', 'change_request')
                                   ->where('related_id', $id)
                                   ->delete();
                                   
            $changeRequest->delete();
            
            
            return redirect()->route('admin.change-requests.index')
                            ->with('success', 'Đã xóa yêu cầu đổi GVHD thành công.');
                            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi xóa: ' . $e->getMessage()]);
        }
    }
}
