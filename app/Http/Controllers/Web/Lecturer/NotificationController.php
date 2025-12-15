<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\{Request, RedirectResponse};
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /**
     * Hiển thị danh sách thông báo của giảng viên
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        
        $query = $user->notifications();
        
        // Filter by read status
        if ($request->has('status') && $request->status !== '') {
            $isRead = $request->status === 'read';
            $query->where('is_read', $isRead);
        }
        
        // Filter by type
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }
        
        // Search by title or message
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('message', 'LIKE', "%{$search}%");
            });
        }
        
        $notifications = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Statistics
        $stats = [
            'total' => $user->notifications->count(),
            'unread' => $user->notifications->where('is_read', false)->count(),
            'read' => $user->notifications->where('is_read', true)->count(),
        ];
        
        return view('lecturer.notifications.index', compact('notifications', 'stats', 'user'));
    }

    /**
     * Hiển thị chi tiết thông báo - FIX: AUTO MARK AS READ
     */
    public function show($id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->findOrFail($id);
        
        // FIX: TỰ ĐỘNG MARK AS READ KHI XEM
        if (!$notification->is_read) {
            $notification->update(['is_read' => true]);
        }
        
        return view('lecturer.notifications.show', compact('notification', 'user'));
    }

    /**
     * Đánh dấu thông báo đã đọc - CLEANED
     */
    public function markAsRead($id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->findOrFail($id);
        
        $notification->update(['is_read' => true]);
        
        return response()->json([
            'success' => true,
            'message' => 'Đã đánh dấu thông báo đã đọc'
        ]);
    }

    /**
     * Đánh dấu nhiều thông báo đã đọc - CLEANED
     */
    public function markMultipleAsRead(Request $request)
    {
        $request->validate([
            'notification_ids' => 'required|array',
            'notification_ids.*' => 'exists:notifications,id'
        ]);

        $user = Auth::user();
        
        $count = $user->notifications()
                     ->whereIn('id', $request->notification_ids)
                     ->where('is_read', false)
                     ->update(['is_read' => true]);

        return back()->with('success', "Đã đánh dấu {$count} thông báo đã đọc!");
    }

    /**
     * Đánh dấu tất cả thông báo đã đọc
     */
    public function markAllAsRead()
    {
        $user = Auth::user();
        
        $count = $user->notifications()
                     ->where('is_read', false)
                     ->update(['is_read' => true]);

        return back()->with('success', "Đã đánh dấu tất cả {$count} thông báo đã đọc!");
    }

    /**
     * Xóa thông báo
     */
    public function destroy($id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->findOrFail($id);
        
        $notification->delete();
        
        return back()->with('success', 'Đã xóa thông báo!');
    }

    /**
     * Xóa nhiều thông báo
     */
    public function destroyMultiple(Request $request)
    {
        $request->validate([
            'notification_ids' => 'required|array',
            'notification_ids.*' => 'exists:notifications,id'
        ]);

        $user = Auth::user();
        
        $count = $user->notifications()
                     ->whereIn('id', $request->notification_ids)
                     ->delete();

        return back()->with('success', "Đã xóa {$count} thông báo!");
    }

    /**
     * Xóa tất cả thông báo
     */
    public function destroyAll()
    {
        $user = Auth::user();
        
        $count = $user->notifications()->count();
        $user->notifications()->delete();

        return back()->with('success', "Đã xóa tất cả {$count} thông báo!");
    }

    /**
     * Get unread notifications count for AJAX - CLEANED
     */
    public function getUnreadCount()
    {
        $user = Auth::user();
        $count = $user->notifications()->where('is_read', false)->count();
        
        return response()->json([
            'success' => true,
            'count' => $count
        ]);
    }
}
