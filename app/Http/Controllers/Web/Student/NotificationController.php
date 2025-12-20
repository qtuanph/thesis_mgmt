<?php

namespace App\Http\Controllers\Web\Student;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    /**
     * Display all notifications for student
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = $user->notifications();

        // Filter by read status
        if ($request->has('status') && $request->status !== '') {
            if ($request->status === 'unread') {
                $query->where('is_read', false);
            } elseif ($request->status === 'read') {
                $query->where('is_read', true);
            }
        }

        // Filter by type
        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        }

        // Search by title or message
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                    ->orWhere('message', 'LIKE', "%{$search}%");
            });
        }

        $notifications = $query->orderBy('created_at', 'desc')->paginate(15);

        // Statistics
        $stats = [
            'total' => $user->notifications->count(),
            'unread' => $user->notifications->where('is_read', false)->count(),
            'read' => $user->notifications->where('is_read', true)->count(),
        ];

        return view('student.notifications.index', compact('notifications', 'stats', 'user'));
    }

    /**
     * Hiển thị chi tiết thông báo - FIX: AUTO MARK AS READ
     */
    public function show($id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->findOrFail($id);

        // FIX: TỰ ĐỘNG MARK AS READ KHI XEM
        if (! $notification->is_read) {
            $notification->update(['is_read' => true]);
        }

        // REDIRECTION LOGIC
        if ($notification->related_id && $notification->related_type) {
            switch ($notification->related_type) {
                case 'support_request':
                    return redirect()->route('student.support.show', $notification->related_id);

                case 'project':
                case 'project_approval':
                    return redirect()->route('student.project'); // Student has single project view

                case 'submission':
                case 'submission_feedback':
                    return redirect()->route('student.submissions.show', $notification->related_id);

                case 'topic_registration':
                case 'topic':
                    // If related_id is project/topic id
                    return redirect()->route('student.register.topic', $notification->related_id);

                case 'change_request':
                    return redirect()->route('student.change-requests.show', $notification->related_id);

                case 'batch':
                case 'registration':
                    return redirect()->route('student.register.index');
            }
        }

        // Default view if no redirection logic matches or no related_id
        // Load data needed for index view
        $notifications = $user->notifications()->orderBy('created_at', 'desc')->paginate(15);
        $stats = [
            'total' => $user->notifications->count(),
            'unread' => $user->notifications->where('is_read', false)->count(),
            'read' => $user->notifications->where('is_read', true)->count(),
        ];

        return view('student.notifications.index', compact('notification', 'notifications', 'stats', 'user'));
    }

    /**
     * Mark notification as read
     */
    public function markAsRead($id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->findOrFail($id);

        $notification->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Đã đánh dấu thông báo đã đọc',
        ]);
    }

    /**
     * Mark multiple notifications as read
     */
    public function markMultipleAsRead(Request $request)
    {
        $request->validate([
            'notification_ids' => 'required|array',
            'notification_ids.*' => 'exists:notifications,id',
        ]);

        $user = Auth::user();

        $count = $user->notifications()
            ->whereIn('id', $request->notification_ids)
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return back()->with('success', "Đã đánh dấu {$count} thông báo đã đọc!");
    }

    /**
     * Mark all notifications as read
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
     * Delete notification
     */
    public function destroy($id)
    {
        $user = Auth::user();
        $notification = $user->notifications()->findOrFail($id);

        $notification->delete();

        return back()->with('success', 'Đã xóa thông báo!');
    }

    /**
     * Delete multiple notifications
     */
    public function destroyMultiple(Request $request)
    {
        $request->validate([
            'notification_ids' => 'required|array',
            'notification_ids.*' => 'exists:notifications,id',
        ]);

        $user = Auth::user();

        $count = $user->notifications()
            ->whereIn('id', $request->notification_ids)
            ->delete();

        return back()->with('success', "Đã xóa {$count} thông báo!");
    }

    /**
     * Delete all notifications
     */
    public function destroyAll()
    {
        $user = Auth::user();

        $count = $user->notifications()->count();
        $user->notifications()->delete();

        return back()->with('success', "Đã xóa tất cả {$count} thông báo!");
    }

    /**
     * Get unread notifications count for AJAX
     */
    public function getUnreadCount()
    {
        $user = Auth::user();
        $count = $user->notifications()->where('is_read', false)->count();

        return response()->json([
            'success' => true,
            'count' => $count,
        ]);
    }
}
