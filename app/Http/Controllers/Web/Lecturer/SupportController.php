<?php

namespace App\Http\Controllers\Web\Lecturer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SupportRequest;
use App\Models\SupportMessage;

class SupportController extends Controller
{
    /**
     * Display support requests assigned to lecturer
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        // CHỈ HIỂN THỊ YÊU CẦU ĐƯỢC ASSIGN CHO LECTURER
        $query = SupportRequest::with(['student:id,username,display_name', 'project:id,code,title'])
                               ->where('assigned_to', $user->id);

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhereHas('student', function($q2) use ($search) {
                      $q2->where('display_name', 'LIKE', "%{$search}%")
                         ->orWhere('username', 'LIKE', "%{$search}%");
                  });
            });
        }
        
        $supportRequests = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Statistics
        $stats = [
            'total' => SupportRequest::where('assigned_to', $user->id)->count(),
            'pending' => SupportRequest::where('assigned_to', $user->id)->where('status', 'assigned')->count(),
            'in_progress' => SupportRequest::where('assigned_to', $user->id)->where('status', 'in_progress')->count(),
            'resolved' => SupportRequest::where('assigned_to', $user->id)->where('status', 'resolved')->count()
        ];

        return view('lecturer.support.index', compact('supportRequests', 'stats', 'user'));
    }

    /**
     * Show support request details
     */
    public function show($id)
    {
        $user = Auth::user();
        
        $supportRequest = SupportRequest::with([
            'student:id,username,display_name',
            'project:id,code,title',
            'assignedTo:id,username,display_name'
        ])->where('assigned_to', $user->id)
          ->findOrFail($id);

        // Get messages separately to avoid infinite loop
        $messages = SupportMessage::with('sender:id,username,display_name')
                                 ->where('support_request_id', $id)
                                 ->where('is_internal', false) // Lecturer can't see internal admin messages
                                 ->orderBy('created_at', 'asc')
                                 ->get();

        return view('lecturer.support.show', compact('supportRequest', 'messages', 'user'));
    }

    /**
     * Add message with resolve button - CẬP NHẬT GIỐNG ADMIN
     */
    public function addMessage(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'resolve' => 'boolean'
        ]);

        $user = Auth::user();
        $supportRequest = SupportRequest::where('assigned_to', $user->id)->findOrFail($id);

        try {
            $shouldResolve = $request->boolean('resolve', false);

            SupportMessage::create([
                'support_request_id' => $supportRequest->id,
                'sender_id' => $user->id,
                'sender_type' => 'lecturer',
                'message' => $request->message,
                'is_internal' => false,
                'is_solution' => $shouldResolve, // ĐÁNH DẤU LÀ SOLUTION KHI RESOLVE
                'created_at' => now()
            ]);

            // NẾU CLICK "GIẢI QUYẾT XONG"
            if ($shouldResolve) {
                $supportRequest->update([
                    'status' => 'resolved',
                    'resolved_at' => now(),
                    'resolved_by' => $user->id,
                    'resolution_summary' => $request->message,
                    'last_activity_at' => now()
                ]);

                // Thông báo cho sinh viên
                \App\Models\Notification::create([
                    'user_id' => $supportRequest->student_id,
                    'title' => '✅ Yêu cầu hỗ trợ đã được giải quyết',
                    'message' => "Giảng viên đã giải quyết thành công yêu cầu '{$supportRequest->title}'. Cảm ơn bạn đã sử dụng dịch vụ hỗ trợ!",
                    'type' => 'success',
                    'related_id' => $supportRequest->id,
                    'related_type' => 'support_request',
                    'is_read' => false
                ]);

                $successMessage = '✅ Đã giải quyết yêu cầu thành công! Chat đã được khóa.';
            } else {
                // Chỉ gửi tin nhắn thường
                $supportRequest->update([
                    'status' => 'in_progress',
                    'last_activity_at' => now()
                ]);

                // Thông báo thường cho sinh viên
                \App\Models\Notification::create([
                    'user_id' => $supportRequest->student_id,
                    'title' => 'Phản hồi từ giảng viên',
                    'message' => "Giảng viên đã phản hồi yêu cầu hỗ trợ '{$supportRequest->title}' của bạn.",
                    'type' => 'info',
                    'related_id' => $supportRequest->id,
                    'related_type' => 'support_request',
                    'is_read' => false
                ]);

                $successMessage = 'Đã gửi phản hồi thành công!';
            }

            return redirect()->route('lecturer.support.show', $id)
                            ->with('success', $successMessage);

        } catch (\Exception $e) {
            \Log::error("Error adding lecturer message: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi gửi tin nhắn: ' . $e->getMessage()]);
        }
    }
}