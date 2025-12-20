<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display a listing of all notifications - ADMIN VIEW
     */
    public function index(Request $request)
    {
        // ONLY SHOW NOTIFICATIONS FOR CURRENT ADMIN USER
        $query = Notification::with('user.roles')
            ->where('user_id', Auth::id());

        // Filter by status
        if ($request->has('status') && $request->status !== '') {
            $isRead = $request->status === 'read';
            $query->where('is_read', $isRead);
        }

        // Filter by type
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }

        // Search
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('message', 'LIKE', "%{$search}%");
            });
        }

        $notifications = $query->orderBy('created_at', 'desc')->paginate(20);

        // Stats - ONLY FOR CURRENT ADMIN
        $adminId = Auth::id();
        $stats = [
            'total' => Notification::where('user_id', $adminId)->count(),
            'unread' => Notification::where('user_id', $adminId)->where('is_read', false)->count(),
            'read' => Notification::where('user_id', $adminId)->where('is_read', true)->count(),
            'today' => Notification::where('user_id', $adminId)->whereDate('created_at', today())->count(),
            'this_week' => Notification::where('user_id', $adminId)->whereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek(),
            ])->count(),
        ];

        // FIX: THÊM FULL notificationTypes ARRAY - BỔ SUNG 'danger'
        $notificationTypes = [
            'info' => 'Thông tin',
            'success' => 'Thành công',
            'warning' => 'Cảnh báo',
            'error' => 'Lỗi',
            'danger' => 'Nguy hiểm', // THÊM TYPE NÀY
            'system' => 'Hệ thống',
        ];

        $userRoles = [
            'student' => 'Sinh viên',
            'lecturer' => 'Giảng viên',
            'admin' => 'Quản trị viên',
        ];

        return view('admin.notifications.index', compact('notifications', 'stats', 'notificationTypes', 'userRoles'));
    }

    /**
     * Display the specified notification - ONLY FOR CURRENT ADMIN
     */
    public function show($id)
    {
        $notification = Notification::with('user')
            ->where('user_id', Auth::id())
            ->findOrFail($id);

        // FIX: TỰ ĐỘNG MARK AS READ KHI XEM - KHÔNG CẦN BUTTON
        if (! $notification->is_read) {
            $notification->update(['is_read' => true]);
        }

        // REDIRECTION LOGIC
        if ($notification->related_id && $notification->related_type) {
            switch ($notification->related_type) {
                case 'support_request':
                    return redirect()->route('admin.support.show', $notification->related_id);

                case 'change_request':
                    return redirect()->route('admin.change-requests.show', $notification->related_id);

                case 'project':
                    return redirect()->route('admin.projects.show', $notification->related_id);

                case 'user':
                case 'student':
                case 'lecturer':
                    return redirect()->route('admin.users.show', $notification->related_id);

                case 'batch':
                    return redirect()->route('admin.batches.show', $notification->related_id);
            }
        }

        return redirect()->route('admin.notifications.index');
    }

    /**
     * Remove the specified notification from storage - ONLY FOR CURRENT ADMIN
     */
    public function destroy($id)
    {
        $notification = Notification::where('user_id', Auth::id())
            ->findOrFail($id);
        $notification->delete();

        return back()->with('success', 'Xóa thông báo thành công!');
    }

    /**
     * Bulk operations for notifications
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,mark_read,mark_unread',
            'notification_ids' => 'required|array',
            'notification_ids.*' => 'exists:notifications,id',
        ]);

        $count = 0;
        $adminId = Auth::id();

        switch ($request->action) {
            case 'delete':
                $count = Notification::whereIn('id', $request->notification_ids)
                    ->where('user_id', $adminId)
                    ->delete();
                $message = "Đã xóa {$count} thông báo!";
                break;

            case 'mark_read':
                $count = Notification::whereIn('id', $request->notification_ids)
                    ->where('user_id', $adminId)
                    ->update(['is_read' => true]);
                $message = "Đã đánh dấu {$count} thông báo đã đọc!";
                break;

            case 'mark_unread':
                $count = Notification::whereIn('id', $request->notification_ids)
                    ->where('user_id', $adminId)
                    ->update(['is_read' => false]);
                $message = "Đã đánh dấu {$count} thông báo chưa đọc!";
                break;
        }

        return back()->with('success', $message);
    }

    /**
     * Delete all notifications (with confirmation) - ONLY FOR CURRENT ADMIN
     */
    public function destroyAll()
    {
        $adminId = Auth::id();
        $count = Notification::where('user_id', $adminId)->count();
        Notification::where('user_id', $adminId)->delete();

        return back()->with('success', "Đã xóa tất cả {$count} thông báo của bạn!");
    }

    /**
     * Mark all notifications as read - ONLY FOR CURRENT ADMIN
     */
    public function markAllAsRead()
    {
        $adminId = Auth::id();
        $count = Notification::where('user_id', $adminId)->where('is_read', false)->count();
        Notification::where('user_id', $adminId)->where('is_read', false)->update(['is_read' => true]);

        return back()->with('success', "Đã đánh dấu tất cả {$count} thông báo là đã đọc!");
    }

    /**
     * Show the form for creating a new notification
     */
    public function create()
    {
        // Get all users for selection
        $users = User::with('roles')->orderBy('display_name', 'asc')->get();

        $notificationTypes = [
            'info' => 'Thông tin',
            'success' => 'Thành công',
            'warning' => 'Cảnh báo',
            'error' => 'Lỗi',
            'system' => 'Hệ thống',
        ];

        return view('admin.notifications.create', compact('users', 'notificationTypes'));
    }

    /**
     * Store a newly created notification
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:info,success,warning,error,danger,system',
            'recipient_type' => 'required|in:single,role,all',
            'user_id' => 'required_if:recipient_type,single|exists:users,id',
            'role_name' => 'required_if:recipient_type,role|in:student,lecturer,admin',
        ]);

        $userIds = [];
        $count = 0;

        // Determine recipients based on type
        switch ($request->recipient_type) {
            case 'single':
                $userIds = [$request->user_id];
                break;

            case 'role':
                $userIds = User::whereHas('roles', function ($q) use ($request) {
                    $q->where('name', $request->role_name);
                })->pluck('id')->toArray();
                break;

            case 'all':
                $userIds = User::pluck('id')->toArray();
                break;
        }

        // Create notifications
        foreach ($userIds as $userId) {
            Notification::create([
                'user_id' => $userId,
                'title' => $request->title,
                'message' => $request->message,
                'type' => $request->type,
                'is_read' => false,
            ]);
            $count++;
        }

        return redirect()->route('admin.notifications.index')
            ->with('success', "Đã gửi thông báo đến {$count} người dùng!");
    }

    /**
     * Bulk send notifications (from modal)
     */
    public function bulkSend(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:info,success,warning,error,danger,system',
            'specific_username' => 'nullable|string|exists:users,username',
        ], [
            'specific_username.exists' => 'Username người nhận không tồn tại trong hệ thống!',
        ]);

        $userIds = [];

        // 1. Gửi cụ thể cho User (nếu có nhập)
        if ($request->filled('specific_username')) {
             $user = User::where('username', $request->specific_username)->first();
             if ($user) {
                 $userIds[] = $user->id;
             }
        }

        // 2. Collect user IDs based on checkboxes
        if ($request->has('send_to_students') && $request->send_to_students) {
            $studentIds = User::whereHas('roles', function ($q) {
                $q->where('name', 'student');
            })->pluck('id')->toArray();
            $userIds = array_merge($userIds, $studentIds);
        }

        if ($request->has('send_to_lecturers') && $request->send_to_lecturers) {
            $lecturerIds = User::whereHas('roles', function ($q) {
                $q->where('name', 'lecturer');
            })->pluck('id')->toArray();
            $userIds = array_merge($userIds, $lecturerIds);
        }

        if ($request->has('send_to_admins') && $request->send_to_admins) {
            $adminIds = User::whereHas('roles', function ($q) {
                $q->where('name', 'admin');
            })->pluck('id')->toArray();
            $userIds = array_merge($userIds, $adminIds);
        }

        // Remove duplicates
        $userIds = array_unique($userIds);

        if (empty($userIds)) {
            return back()->with('error', 'Vui lòng chọn ít nhất một đối tượng nhận (nếu không chọn nhóm, hãy nhập Username)!');
        }

        // Create notifications
        $count = 0;
        foreach ($userIds as $userId) {
            Notification::create([
                'user_id' => $userId,
                'title' => $request->title,
                'message' => $request->message,
                'type' => $request->type,
                'is_read' => false,
            ]);
            $count++;
        }

        return back()->with('success', "Đã gửi thông báo đến {$count} người dùng!");
    }

    public function edit($id)
    {
        return redirect()->route('admin.notifications.show', $id);
    }

    public function update(Request $request, $id)
    {
        abort(403, 'Không thể chỉnh sửa thông báo đã gửi.');
    }
}
