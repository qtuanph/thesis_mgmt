<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Notification;
use App\Models\User;

class NotificationController extends Controller
{
    /**
     * Display a listing of all notifications - ADMIN VIEW
     */
    public function index(Request $request)
    {
        $query = Notification::with(['user']);
        
        // Filter by read status
        if ($request->has('status') && $request->status !== '') {
            $isRead = $request->status === 'read';
            $query->where('is_read', $isRead);
        }
        
        // Filter by type
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }
        
        // Filter by user role
        if ($request->has('user_role') && $request->user_role) {
            $query->whereHas('user.roles', function($q) use ($request) {
                $q->where('name', $request->user_role);
            });
        }
        
        // Search by title or message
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
        
        // Statistics for admin
        $stats = [
            'total' => Notification::count(),
            'unread' => Notification::where('is_read', false)->count(),
            'read' => Notification::where('is_read', true)->count(),
            'today' => Notification::whereDate('created_at', today())->count(),
            'this_week' => Notification::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
        ];
        
        // Get filter options
        $notificationTypes = [
            'info' => 'Thông tin',
            'success' => 'Thành công',
            'warning' => 'Cảnh báo',
            'error' => 'Lỗi',
            'system' => 'Hệ thống'
        ];
        
        $userRoles = [
            'student' => 'Sinh viên',
            'lecturer' => 'Giảng viên',
            'admin' => 'Quản trị viên'
        ];
        
        return view('admin.notifications.index', compact(
            'notifications', 'stats', 'notificationTypes', 'userRoles'
        ));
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
            'recipient_type' => 'required|in:single,role,all',
            'user_id' => 'required_if:recipient_type,single|exists:users,id',
            'role_name' => 'required_if:recipient_type,role|in:student,lecturer,admin',
        ]);

        try {
            $createdCount = 0;

            if ($request->recipient_type === 'single') {
                // Send to single user
                Notification::create([
                    'user_id' => $request->user_id,
                    'title' => $request->title,
                    'message' => $request->message,
                    'type' => $request->type,
                    'related_id' => null,
                    'related_type' => 'admin_notification',
                    'is_read' => false
                ]);
                $createdCount = 1;
                
            } elseif ($request->recipient_type === 'role') {
                // Send to all users with specific role
                $users = User::whereHas('roles', function($q) use ($request) {
                    $q->where('name', $request->role_name);
                })->get();
                
                foreach ($users as $user) {
                    Notification::create([
                        'user_id' => $user->id,
                        'title' => $request->title,
                        'message' => $request->message,
                        'type' => $request->type,
                        'related_id' => null,
                        'related_type' => 'admin_notification',
                        'is_read' => false
                    ]);
                    $createdCount++;
                }
                
            } else {
                // Send to all users
                $users = User::all();
                
                foreach ($users as $user) {
                    Notification::create([
                        'user_id' => $user->id,
                        'title' => $request->title,
                        'message' => $request->message,
                        'type' => $request->type,
                        'related_id' => null,
                        'related_type' => 'admin_notification',
                        'is_read' => false
                    ]);
                    $createdCount++;
                }
            }

            \Log::info("Admin created {$createdCount} notifications", [
                'admin_id' => Auth::id(),
                'title' => $request->title,
                'recipient_type' => $request->recipient_type
            ]);

            return redirect()->route('admin.notifications.index')
                            ->with('success', "✅ Đã gửi thành công {$createdCount} thông báo!");

        } catch (\Exception $e) {
            \Log::error("Error creating notifications: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi tạo thông báo: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified notification
     */
    public function show($id)
    {
        $notification = Notification::with(['user.roles'])->findOrFail($id);
        
        return view('admin.notifications.show', compact('notification'));
    }

    /**
     * Show the form for editing the specified notification
     */
    public function edit($id)
    {
        $notification = Notification::with('user')->findOrFail($id);
        
        $notificationTypes = [
            'info' => 'Thông tin',
            'success' => 'Thành công',
            'warning' => 'Cảnh báo',
            'error' => 'Lỗi',
            'system' => 'Hệ thống'
        ];
        
        return view('admin.notifications.edit', compact('notification', 'notificationTypes'));
    }

    /**
     * Update the specified notification
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:info,success,warning,error,system',
            'is_read' => 'boolean'
        ]);

        $notification = Notification::findOrFail($id);
        
        $notification->update([
            'title' => $request->title,
            'message' => $request->message,
            'type' => $request->type,
            'is_read' => $request->has('is_read')
        ]);

        return redirect()->route('admin.notifications.index')
                        ->with('success', 'Cập nhật thông báo thành công!');
    }

    /**
     * Remove the specified notification from storage
     */
    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();

        return back()->with('success', 'Đã xóa thông báo!');
    }

    /**
     * Bulk operations for notifications
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:mark_read,mark_unread,delete',
            'notification_ids' => 'required|array',
            'notification_ids.*' => 'exists:notifications,id'
        ]);

        try {
            $count = 0;

            switch ($request->action) {
                case 'mark_read':
                    $count = Notification::whereIn('id', $request->notification_ids)
                                        ->where('is_read', false)
                                        ->update(['is_read' => true]);
                    $message = "Đã đánh dấu {$count} thông báo đã đọc!";
                    break;
                    
                case 'mark_unread':
                    $count = Notification::whereIn('id', $request->notification_ids)
                                        ->where('is_read', true)
                                        ->update(['is_read' => false]);
                    $message = "Đã đánh dấu {$count} thông báo chưa đọc!";
                    break;
                    
                case 'delete':
                    $count = Notification::whereIn('id', $request->notification_ids)->delete();
                    $message = "Đã xóa {$count} thông báo!";
                    break;
            }

            return back()->with('success', $message);

        } catch (\Exception $e) {
            \Log::error("Error in bulk notification action: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi thực hiện thao tác: ' . $e->getMessage()]);
        }
    }

    /**
     * Send bulk notifications to multiple users/roles
     */
    public function bulkSend(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:info,success,warning,error,system',
            'send_to_students' => 'boolean',
            'send_to_lecturers' => 'boolean',
            'send_to_admins' => 'boolean',
        ]);

        try {
            $createdCount = 0;
            $roles = [];
            
            if ($request->send_to_students) $roles[] = 'student';
            if ($request->send_to_lecturers) $roles[] = 'lecturer';
            if ($request->send_to_admins) $roles[] = 'admin';
            
            if (empty($roles)) {
                return back()->withErrors(['error' => 'Vui lòng chọn ít nhất một nhóm người dùng!']);
            }

            $users = User::whereHas('roles', function($q) use ($roles) {
                $q->whereIn('name', $roles);
            })->get();

            foreach ($users as $user) {
                Notification::create([
                    'user_id' => $user->id,
                    'title' => $request->title,
                    'message' => $request->message,
                    'type' => $request->type,
                    'related_id' => null,
                    'related_type' => 'admin_bulk_notification',
                    'is_read' => false
                ]);
                $createdCount++;
            }

            \Log::info("Admin sent bulk notifications", [
                'admin_id' => Auth::id(),
                'count' => $createdCount,
                'roles' => $roles,
                'title' => $request->title
            ]);

            return back()->with('success', "✅ Đã gửi thành công {$createdCount} thông báo đến các nhóm: " . implode(', ', $roles));

        } catch (\Exception $e) {
            \Log::error("Error sending bulk notifications: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi gửi thông báo: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete all notifications (with confirmation)
     */
    public function destroyAll(Request $request)
    {
        $request->validate([
            'confirm' => 'required|in:DELETE_ALL_NOTIFICATIONS'
        ]);

        try {
            $count = Notification::count();
            Notification::truncate(); // Delete all notifications

            \Log::warning("Admin deleted all notifications", [
                'admin_id' => Auth::id(),
                'deleted_count' => $count
            ]);

            return redirect()->route('admin.notifications.index')
                            ->with('success', "⚠️ Đã xóa tất cả {$count} thông báo khỏi hệ thống!");

        } catch (\Exception $e) {
            \Log::error("Error deleting all notifications: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi xóa thông báo: ' . $e->getMessage()]);
        }
    }

    /**
     * Get notification statistics for AJAX
     */
    public function getStats()
    {
        $stats = [
            'total' => Notification::count(),
            'unread' => Notification::where('is_read', false)->count(),
            'read' => Notification::where('is_read', true)->count(),
            'today' => Notification::whereDate('created_at', today())->count(),
            'by_type' => Notification::selectRaw('type, COUNT(*) as count')
                                   ->groupBy('type')
                                   ->pluck('count', 'type')
                                   ->toArray(),
            'by_role' => Notification::join('users', 'notifications.user_id', '=', 'users.id')
                                   ->join('user_roles', 'users.id', '=', 'user_roles.user_id')
                                   ->join('roles', 'user_roles.role_id', '=', 'roles.id')
                                   ->selectRaw('roles.name, COUNT(*) as count')
                                   ->groupBy('roles.name')
                                   ->pluck('count', 'roles.name')
                                   ->toArray()
        ];

        return response()->json([
            'success' => true,
            'stats' => $stats
        ]);
    }
}
