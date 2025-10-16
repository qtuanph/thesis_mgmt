<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\SupportRequest;
use App\Models\SupportMessage;
use App\Models\User;

class SupportController extends Controller
{
    /**
     * Display admin support requests - CHỈ HIỂN THỊ PENDING VÀ CHƯA ASSIGN
     */
    public function index(Request $request)
    {
        // CHỈ HIỂN THỊ: pending requests CHƯA được assign
        $query = SupportRequest::with(['student', 'assignedTo'])
                              ->where(function($q) {
                                  // Pending và chưa assign hoặc đã assign cho admin khác
                                  $q->where('status', 'pending')
                                    ->whereNull('assigned_to');
                              });

        // Filter by priority
        if ($request->has('priority') && $request->priority) {
            $query->where('priority', $request->priority);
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

        // Statistics - CHỈ TÍNH PENDING CHƯA ASSIGN
        $stats = [
            'pending' => SupportRequest::where('status', 'pending')->whereNull('assigned_to')->count(),
            'total_system' => SupportRequest::count(),
            'resolved_system' => SupportRequest::where('status', 'resolved')->count(),
            'assigned_to_lecturers' => SupportRequest::whereNotNull('assigned_to')
                                                   ->whereHas('assignedTo.roles', function($q) {
                                                       $q->where('name', 'lecturer');
                                                   })->count()
        ];

        return view('admin.support.index', compact('supportRequests', 'stats'));
    }

    /**
     * Show support request details
     */
    public function show($id)
    {
        $supportRequest = SupportRequest::with([
            'student',
            'assignedTo',
            'assignedBy',
            'resolvedBy'
        ])->findOrFail($id);

        // Get messages
        $messages = SupportMessage::with('sender')
                                 ->where('support_request_id', $id)
                                 ->orderBy('created_at', 'asc')
                                 ->get();

        // Get available staff cho assignment
        $availableStaff = User::whereHas('roles', function($q) {
                                $q->whereIn('name', ['lecturer', 'admin']);
                            })
                            ->where('id', '!=', Auth::id())
                            ->orderBy('display_name', 'asc')
                            ->get();

        return view('admin.support.show', compact('supportRequest', 'messages', 'availableStaff'));
    }

    /**
     * Add message with resolve functionality - CẬP NHẬT LOGIC
     */
    public function addMessage(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'is_internal' => 'boolean',
            'resolve' => 'boolean'
        ]);

        $supportRequest = SupportRequest::findOrFail($id);
        $currentAdmin = Auth::user();

        try {
            $shouldResolve = $request->boolean('resolve', false);
            
            SupportMessage::create([
                'support_request_id' => $supportRequest->id,
                'sender_id' => $currentAdmin->id,
                'sender_type' => 'admin',
                'message' => $request->message,
                'is_internal' => $request->boolean('is_internal', false),
                'is_solution' => $shouldResolve, // ĐÁNH DẤU LÀ SOLUTION KHI RESOLVE
                'created_at' => now()
            ]);

            // NẾU CLICK "GIẢI QUYẾT XONG"
            if ($shouldResolve) {
                $supportRequest->update([
                    'status' => 'resolved',
                    'resolved_at' => now(),
                    'resolved_by' => $currentAdmin->id,
                    'resolution_summary' => $request->message,
                    'last_activity_at' => now()
                ]);

                // Thông báo cho sinh viên
                \App\Models\Notification::create([
                    'user_id' => $supportRequest->student_id,
                    'title' => '✅ Yêu cầu hỗ trợ đã được giải quyết',
                    'message' => "Admin đã giải quyết thành công yêu cầu '{$supportRequest->title}'. Cảm ơn bạn đã sử dụng dịch vụ hỗ trợ!",
                    'type' => 'success',
                    'related_id' => $supportRequest->id,
                    'related_type' => 'support_request',
                    'is_read' => false
                ]);

                $successMessage = '✅ Đã giải quyết yêu cầu thành công! Chat đã được khóa.';
            } else {
                // Chỉ gửi tin nhắn thường
                $supportRequest->update([
                    'last_activity_at' => now()
                ]);

                if (!$request->boolean('is_internal', false)) {
                    \App\Models\Notification::create([
                        'user_id' => $supportRequest->student_id,
                        'title' => 'Phản hồi từ admin',
                        'message' => "Admin đã phản hồi yêu cầu hỗ trợ '{$supportRequest->title}' của bạn.",
                        'type' => 'info',
                        'related_id' => $supportRequest->id,
                        'related_type' => 'support_request',
                        'is_read' => false
                    ]);
                }

                $successMessage = 'Đã gửi phản hồi thành công!';
            }

            return redirect()->route('admin.support.show', $id)
                            ->with('success', $successMessage);

        } catch (\Exception $e) {
            Log::error("Error adding admin message: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi gửi tin nhắn: ' . $e->getMessage()]);
        }
    }

    /**
     * Assign support request - REQUEST SẼ BIẾN MẤT KHỎI ADMIN LIST
     */
    public function assign(Request $request, $id)
    {
        $request->validate([
            'assigned_to' => 'required|exists:users,id',
            'assignment_reason' => 'nullable|string|max:500'
        ]);

        $supportRequest = SupportRequest::findOrFail($id);
        $currentAdmin = Auth::user();

        // Verify assigned user is lecturer/admin
        $assignedUser = User::whereHas('roles', function($q) {
                             $q->whereIn('name', ['lecturer', 'admin']);
                         })
                         ->findOrFail($request->assigned_to);

        try {
            $supportRequest->update([
                'assigned_to' => $assignedUser->id,
                'assigned_by' => $currentAdmin->id,
                'status' => 'assigned',
                'last_activity_at' => now()
            ]);

            // Add system message
            $assignmentMessage = "🔄 **Admin đã chuyển yêu cầu này**\n\n";
            $assignmentMessage .= "**Được chuyển cho:** " . ($assignedUser->display_name ? $assignedUser->display_name : $assignedUser->username) . "\n";
            if ($request->assignment_reason) {
                $assignmentMessage .= "**Lý do:** " . $request->assignment_reason . "\n";
            }
            $assignmentMessage .= "\n✅ *Người được phân công sẽ tiếp tục hỗ trợ bạn.*";

            SupportMessage::create([
                'support_request_id' => $supportRequest->id,
                'sender_id' => $currentAdmin->id,
                'sender_type' => 'admin',
                'message' => $assignmentMessage,
                'is_internal' => false,
                'is_solution' => false,
                'created_at' => now()
            ]);

            // Notify assigned user
            \App\Models\Notification::create([
                'user_id' => $assignedUser->id,
                'title' => 'Được phân công hỗ trợ sinh viên mới',
                'message' => "Admin đã phân công cho bạn hỗ trợ sinh viên " . ($supportRequest->student->display_name ?? $supportRequest->student->username) . ": " . $supportRequest->title,
                'type' => 'info',
                'related_id' => $supportRequest->id,
                'related_type' => 'support_request',
                'is_read' => false
            ]);

            // Notify student
            \App\Models\Notification::create([
                'user_id' => $supportRequest->student_id,
                'title' => 'Yêu cầu hỗ trợ đã được chuyển',
                'message' => "Yêu cầu của bạn đã được chuyển cho " . ($assignedUser->display_name ? $assignedUser->display_name : $assignedUser->username) . " để hỗ trợ.",
                'type' => 'info',
                'related_id' => $supportRequest->id,
                'related_type' => 'support_request',
                'is_read' => false
            ]);

            $assignedUserName = $assignedUser->display_name ? $assignedUser->display_name : $assignedUser->username;

            return redirect()->route('admin.support.index')
                            ->with('success', '✅ Đã chuyển yêu cầu thành công cho ' . $assignedUserName . '! 
                                              
                                              📝 Yêu cầu này sẽ biến mất khỏi danh sách admin và chuyển sang người được phân công xử lý.');

        } catch (\Exception $e) {
            Log::error("Error assigning support request: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi phân công: ' . $e->getMessage()]);
        }
    }
}