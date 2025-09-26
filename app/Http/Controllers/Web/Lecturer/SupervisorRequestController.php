<?php

namespace App\Http\Controllers\Web\Lecturer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SupervisorRequest;

class SupervisorRequestController extends Controller
{
    /**
     * Hiển thị danh sách yêu cầu làm GVHD
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = SupervisorRequest::where('supervisor_id', $user->id)
                                 ->with(['student', 'project.batch']);
        
        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }
        
        $supervisorRequests = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Statistics
        $stats = [
            'total' => SupervisorRequest::where('supervisor_id', $user->id)->count(),
            'pending' => SupervisorRequest::where('supervisor_id', $user->id)->pending()->count(),
            'approved' => SupervisorRequest::where('supervisor_id', $user->id)->approved()->count(),
            'rejected' => SupervisorRequest::where('supervisor_id', $user->id)->rejected()->count()
        ];
        
        return view('lecturer.supervisor-requests.index', compact('supervisorRequests', 'stats', 'user'));
    }

    /**
     * Hiển thị chi tiết yêu cầu
     */
    public function show($id)
    {
        $user = Auth::user();
        
        $supervisorRequest = SupervisorRequest::where('supervisor_id', $user->id)
                                            ->with(['student', 'project.batch'])
                                            ->findOrFail($id);
        
        return view('lecturer.supervisor-requests.show', compact('supervisorRequest', 'user'));
    }

    /**
     * Chấp nhận yêu cầu làm GVHD
     */
    public function approve(Request $request, $id)
    {
        $request->validate([
            'lecturer_response' => 'nullable|string|max:500'
        ]);

        $user = Auth::user();
        $supervisorRequest = SupervisorRequest::where('supervisor_id', $user->id)
                                            ->where('status', 'pending')
                                            ->findOrFail($id);

        try {
            $supervisorRequest->approve($request->lecturer_response ?? 'Tôi chấp nhận hướng dẫn bạn thực hiện đồ án này.');
            
            \Log::info("Lecturer {$user->username} approved supervisor request {$id}");

            return redirect()->route('lecturer.supervisor-requests.index')
                            ->with('success', 'Đã chấp nhận làm GVHD cho sinh viên ' . $supervisorRequest->student->display_name);
                            
        } catch (\Exception $e) {
            \Log::error("Error approving supervisor request {$id}: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi chấp nhận: ' . $e->getMessage()]);
        }
    }

    /**
     * Từ chối yêu cầu làm GVHD
     */
    public function reject(Request $request, $id)
    {
        $request->validate([
            'lecturer_response' => 'required|string|max:500'
        ], [
            'lecturer_response.required' => 'Vui lòng nhập lý do từ chối'
        ]);

        $user = Auth::user();
        $supervisorRequest = SupervisorRequest::where('supervisor_id', $user->id)
                                            ->where('status', 'pending')
                                            ->findOrFail($id);

        try {
            $supervisorRequest->reject($request->lecturer_response);
            
            \Log::info("Lecturer {$user->username} rejected supervisor request {$id}");

            return redirect()->route('lecturer.supervisor-requests.index')
                            ->with('success', 'Đã từ chối yêu cầu và thông báo cho sinh viên.');
                            
        } catch (\Exception $e) {
            \Log::error("Error rejecting supervisor request {$id}: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi từ chối: ' . $e->getMessage()]);
        }
    }
}
