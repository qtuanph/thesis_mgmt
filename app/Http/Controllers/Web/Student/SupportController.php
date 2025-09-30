<?php

namespace App\Http\Controllers\Web\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\SupportRequest;
use App\Models\SupportMessage;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class SupportController extends Controller
{
    /**
     * Display support requests for student - SIMPLIFIED
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $supportRequests = SupportRequest::select('id', 'title', 'description', 'priority', 'status', 'assigned_to', 'created_at')
                                        ->with('assignedTo:id,username,display_name')
                                        ->where('student_id', $user->id)
                                        ->orderBy('created_at', 'desc')
                                        ->paginate(10);
        
        $stats = [
            'total' => SupportRequest::where('student_id', $user->id)->count(),
            'pending' => SupportRequest::where('student_id', $user->id)->whereIn('status', ['pending', 'assigned'])->count(),
            'resolved' => SupportRequest::where('student_id', $user->id)->where('status', 'resolved')->count()
        ];
        
        return view('student.support.index', compact('supportRequests', 'stats', 'user'));
    }

    /**
     * Show support request details - FIX UPDATED_AT ISSUE
     */
    public function show($id)
    {
        $user = Auth::user();
        
        // LOAD SUPPORT REQUEST với EXPLICIT FIELDS
        $supportRequest = SupportRequest::select('id', 'student_id', 'title', 'description', 'priority', 'category', 'status', 'assigned_to', 'created_at', 'last_activity_at', 'is_urgent', 'resolution_summary')
                                       ->with('assignedTo:id,username,display_name')
                                       ->where('student_id', $user->id)
                                       ->findOrFail($id);

        // LOAD MESSAGES SEPARATELY để tránh infinite loop
        $messages = SupportMessage::select('id', 'sender_id', 'sender_type', 'message', 'is_solution', 'created_at')
                                 ->with('sender:id,username,display_name')
                                 ->where('support_request_id', $id)
                                 ->where('is_internal', false) // Student can't see internal messages
                                 ->orderBy('created_at', 'asc')
                                 ->get();

        return view('student.support.show', compact('supportRequest', 'messages', 'user'));
    }

    /**
     * Store new support request - FIX: TẤT CẢ ADMIN NHẬN THÔNG BÁO
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:2000',
            'priority' => 'required|in:low,medium,high,urgent',
            'category' => 'required|in:technical,academic,project,administrative,other',
            'target_type' => 'required|in:lecturer,admin',
            'target_id' => 'nullable|exists:users,id'
        ]);

        $user = Auth::user();

        try {
            $targetType = $request->target_type;
            $targetId = $request->target_id;
            $assignedTo = null;
            $assignedBy = null;
            $status = 'pending';

            // LOGIC MỚI: NẾU CHỌN LECTURER CỤ THỂ → DIRECT ASSIGN
            if ($targetType === 'lecturer' && $targetId) {
                $assignedTo = $targetId;
                $assignedBy = null; // Sinh viên tự chọn
                $status = 'assigned';
            }
            // NẾU CHỌN ADMIN → PENDING, CHƯA ASSIGN CHO AI
            else {
                $targetType = 'admin';
                $targetId = null;
                $assignedTo = null; // QUAN TRỌNG: NULL để hiển thị ở tất cả admin
                $status = 'pending';
            }

            $supportRequest = SupportRequest::create([
                'student_id' => $user->id,
                'project_id' => $user->projects ? $user->projects->id : null,
                'title' => $request->title,
                'description' => $request->description,
                'priority' => $request->priority,
                'category' => $request->category,
                'status' => $status,
                'target_type' => $targetType,
                'target_id' => $targetId,
                'assigned_to' => $assignedTo,
                'assigned_by' => $assignedBy,
                'is_urgent' => $request->priority === 'urgent',
                'last_activity_at' => now()
            ]);

            // NOTIFICATION LOGIC
            if ($assignedTo) {
                // GỬI TRỰC TIẾP ĐẾN LECTURER ĐƯỢC CHỌN
                $userName = $user->display_name ? $user->display_name : $user->username;
                
                \App\Models\Notification::create([
                    'user_id' => $assignedTo,
                    'title' => 'Yêu cầu hỗ trợ mới từ sinh viên',
                    'message' => "Sinh viên {$userName} đã gửi yêu cầu hỗ trợ trực tiếp: {$request->title}",
                    'type' => 'info',
                    'related_id' => $supportRequest->id,
                    'related_type' => 'support_request',
                    'is_read' => false
                ]);
            } else {
                // FIX: GỬI CHO TẤT CẢ ADMIN - AI CŨNG THẤY ĐƯỢC
                $adminUsers = \App\Models\User::whereHas('roles', function($q) {
                    $q->where('name', 'admin');
                })->get();

                $userName = $user->display_name ? $user->display_name : $user->username;

                foreach ($adminUsers as $admin) {
                    \App\Models\Notification::create([
                        'user_id' => $admin->id,
                        'title' => 'Yêu cầu hỗ trợ mới cần xử lý',
                        'message' => "Sinh viên {$userName} đã gửi yêu cầu hỗ trợ: {$request->title}. Bạn có thể xử lý trực tiếp hoặc phân công cho giảng viên.",
                        'type' => 'warning',
                        'related_id' => $supportRequest->id,
                        'related_type' => 'support_request',
                        'is_read' => false
                    ]);
                }
            }

            $successMessage = $assignedTo 
                ? 'Đã gửi yêu cầu hỗ trợ trực tiếp đến giảng viên!' 
                : 'Đã gửi yêu cầu hỗ trợ đến hệ thống. Tất cả admin sẽ nhận được thông báo và xử lý.';

            return redirect()->route('student.support.index')
                            ->with('success', $successMessage);

        } catch (\Exception $e) {
            Log::error("Error creating support request: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi gửi yêu cầu: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Add message to support thread - FIX SYNTAX ERROR
     */
    public function addMessage(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        $user = Auth::user();
        $supportRequest = SupportRequest::where('student_id', $user->id)
                                       ->findOrFail($id);

        try {
            SupportMessage::create([
                'support_request_id' => $supportRequest->id,
                'sender_id' => $user->id,
                'sender_type' => 'student',
                'message' => $request->message,
                'is_internal' => false,
                'is_solution' => false,
                'created_at' => now()
            ]);

            // Update last activity
            $supportRequest->update(['last_activity_at' => now()]);

            // Notify assigned user if exists
            if ($supportRequest->assigned_to) {
                $userName = $user->display_name ? $user->display_name : $user->username;
                
                \App\Models\Notification::create([
                    'user_id' => $supportRequest->assigned_to,
                    'title' => 'Tin nhắn mới trong yêu cầu hỗ trợ',
                    'message' => "Sinh viên {$userName} đã gửi tin nhắn mới.",
                    'type' => 'info',
                    'related_id' => $supportRequest->id,
                    'related_type' => 'support_request',
                    'is_read' => false
                ]);
            }

            return redirect()->route('student.support.show', $id)
                            ->with('success', 'Đã gửi tin nhắn thành công!');

        } catch (\Exception $e) {
            Log::error("Error adding student message: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi gửi tin nhắn: ' . $e->getMessage()]);
        }
    }

    /**
     * Show form for creating new support request - FIX LECTURERS VARIABLE
     */
    public function create()
    {
        $user = Auth::user();
        
        // Get user's project if exists
        $project = $user->projects;
        
        // FIX: Load lecturers for selection
        $lecturers = User::whereHas('roles', function($q) {
                           $q->where('name', 'lecturer');
                       })
                       ->select('id', 'username', 'display_name', 'department')
                       ->orderBy('display_name', 'asc')
                       ->get();
        
        return view('student.support.create', compact('user', 'project', 'lecturers'));
    }

    /**
     * CLOSE SUPPORT REQUEST - KHÔNG GỬI MESSAGE, CHỈ ĐÓNG PHIẾU
     */
    public function close(Request $request, $id)
    {
        $user = Auth::user();
        $supportRequest = SupportRequest::where('student_id', $user->id)
                                       ->findOrFail($id);

        // Chỉ cho phép đóng khi đã resolved
        if ($supportRequest->status !== 'resolved') {
            return back()->withErrors(['error' => 'Chỉ có thể đóng yêu cầu đã được giải quyết']);
        }

        try {
            // CHỈ UPDATE STATUS - KHÔNG GỬI MESSAGE
            $supportRequest->update([
                'status' => 'closed',
                'last_activity_at' => now()
            ]);

            // KHÔNG GỬI MESSAGE - CHỈ TẠO NOTIFICATION
            \App\Models\Notification::create([
                'user_id' => $supportRequest->assigned_to ?: 1, // Thông báo cho người xử lý hoặc admin
                'title' => 'Sinh viên đã đóng phiếu hỗ trợ',
                'message' => "Sinh viên {$user->display_name} đã đóng phiếu hỗ trợ '{$supportRequest->title}' với mức độ hài lòng.",
                'type' => 'success',
                'related_id' => $supportRequest->id,
                'related_type' => 'support_request',
                'is_read' => false
            ]);

            return redirect()->route('student.support.show', $id)
                            ->with('success', 'Đã đóng phiếu hỗ trợ thành công! Cảm ơn bạn đã sử dụng dịch vụ.');

        } catch (\Exception $e) {
            Log::error("Error closing support request: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi đóng phiếu: ' . $e->getMessage()]);
        }
    }
}