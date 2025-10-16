<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Notification;
use App\Models\User;

class NotificationController extends Controller
{
    /**
     * Display a listing of all notifications - ADMIN VIEW
     */
    public function index(Request $request)
    {
        $query = Notification::with('user');
        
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
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('message', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', function($q2) use ($search) {
                      $q2->where('username', 'LIKE', "%{$search}%")
                         ->orWhere('display_name', 'LIKE', "%{$search}%");
                  });
            });
        }
        
        $notifications = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Stats
        $stats = [
            'total' => Notification::count(),
            'unread' => Notification::where('is_read', false)->count(),
            'read' => Notification::where('is_read', true)->count(),
            'today' => Notification::whereDate('created_at', today())->count(),
            'this_week' => Notification::whereBetween('created_at', [
                now()->startOfWeek(),
                now()->endOfWeek()
            ])->count()
        ];
        
        // FIX: THÊM FULL notificationTypes ARRAY - BỔ SUNG 'danger'
        $notificationTypes = [
            'info' => 'Thông tin',
            'success' => 'Thành công', 
            'warning' => 'Cảnh báo',
            'error' => 'Lỗi',
            'danger' => 'Nguy hiểm', // THÊM TYPE NÀY
            'system' => 'Hệ thống'
        ];

        $userRoles = [
            'student' => 'Sinh viên',
            'lecturer' => 'Giảng viên',
            'admin' => 'Quản trị viên'
        ];
        
        return view('admin.notifications.index', compact('notifications', 'stats', 'notificationTypes', 'userRoles'));
    }

    /**
     * Display the specified notification
     */
    public function show($id)
    {
        $notification = Notification::with('user')->findOrFail($id);
        
        // FIX: TỰ ĐỘNG MARK AS READ KHI XEM - KHÔNG CẦN BUTTON
        if (!$notification->is_read) {
            $notification->update(['is_read' => true]);
        }
        
        return view('admin.notifications.show', compact('notification'));
    }

    /**
     * Remove the specified notification from storage
     */
    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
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
            'notification_ids.*' => 'exists:notifications,id'
        ]);

        $count = 0;
        
        switch ($request->action) {
            case 'delete':
                $count = Notification::whereIn('id', $request->notification_ids)->delete();
                $message = "Đã xóa {$count} thông báo!";
                break;
                
            case 'mark_read':
                $count = Notification::whereIn('id', $request->notification_ids)
                                   ->update(['is_read' => true]);
                $message = "Đã đánh dấu {$count} thông báo đã đọc!";
                break;
                
            case 'mark_unread':
                $count = Notification::whereIn('id', $request->notification_ids)
                                   ->update(['is_read' => false]);
                $message = "Đã đánh dấu {$count} thông báo chưa đọc!";
                break;
        }
        
        return back()->with('success', $message);
    }

    /**
     * Delete all notifications (with confirmation)
     */
    public function destroyAll()
    {
        $count = Notification::count();
        Notification::truncate();
        
        return back()->with('success', "Đã xóa tất cả {$count} thông báo!");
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
            'system' => 'Hệ thống'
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
            'type' => 'required|in:info,success,warning,error,system',
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id'
        ]);

        foreach ($request->user_ids as $userId) {
            Notification::create([
                'user_id' => $userId,
                'title' => $request->title,
                'message' => $request->message,
                'type' => $request->type,
                'is_read' => false
            ]);
        }

        return redirect()->route('admin.notifications.index')
                        ->with('success', 'Gửi thông báo thành công!');
    }

    public function edit($id) { return redirect()->route('admin.notifications.show', $id); }
    public function update(Request $request, $id) { abort(403, 'Không thể chỉnh sửa thông báo đã gửi.'); }
}
