<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web\Lecturer;

use App\Http\Controllers\Controller;
use App\Models\{SupportRequest, SupportMessage, Notification};
use Illuminate\Http\{Request, RedirectResponse};
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class SupportController extends Controller
{
    /**
     * Display support requests assigned to lecturer
     */
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = SupportRequest::with(['student:id,username,display_name', 'project:id,code,title'])
                               ->where('assigned_to', $user->id);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhereHas('student', function ($q2) use ($search) {
                      $q2->where('display_name', 'LIKE', "%{$search}%")
                         ->orWhere('username', 'LIKE', "%{$search}%");
                  });
            });
        }

        $supportRequests = $query->latest()->paginate(15);

        // Statistics (gộp chung tránh lặp query)
        $statsQuery = SupportRequest::where('assigned_to', $user->id);
        $stats = [
            'total'       => $statsQuery->count(),
            'pending'     => (clone $statsQuery)->where('status', 'assigned')->count(),
            'in_progress' => (clone $statsQuery)->where('status', 'in_progress')->count(),
            'resolved'    => (clone $statsQuery)->where('status', 'resolved')->count(),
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
        ])->where('assigned_to', $user->id)->findOrFail($id);

        $messages = SupportMessage::with('sender:id,username,display_name')
                                  ->where('support_request_id', $id)
                                  ->where('is_internal', false)
                                  ->orderBy('created_at')
                                  ->get();

        return view('lecturer.support.show', compact('supportRequest', 'messages', 'user'));
    }

    /**
     * Add message or resolve request
     */
    public function addMessage(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string|max:1000',
            'resolve' => 'boolean'
        ]);

        $user = Auth::user();
        $supportRequest = SupportRequest::where('assigned_to', $user->id)->findOrFail($id);

        $shouldResolve = $request->boolean('resolve');

        SupportMessage::create([
            'support_request_id' => $supportRequest->id,
            'sender_id'          => $user->id,
            'sender_type'        => 'lecturer',
            'message'            => $request->message,
            'is_internal'        => false,
            'is_solution'        => $shouldResolve,
            'created_at'         => now(),
        ]);

        if ($shouldResolve) {
            // Mark request as resolved
            $supportRequest->update([
                'status'              => 'resolved',
                'resolved_at'         => now(),
                'resolved_by'         => $user->id,
                'resolution_summary'  => $request->message,
                'last_activity_at'    => now(),
            ]);

            Notification::create([
                'user_id'       => $supportRequest->student_id,
                'title'         => 'Yêu cầu hỗ trợ đã được xử lý',
                'message'       => "Giảng viên đã hoàn tất xử lý yêu cầu hỗ trợ: <strong>{$supportRequest->title}</strong>.",
                'type'          => 'success',
                'related_id'    => $supportRequest->id,
                'related_type'  => 'support_request',
                'is_read'       => false,
            ]);

            $successMessage = 'Yêu cầu hỗ trợ đã được xử lý thành công. Phiên trao đổi đã kết thúc.';
        } else {
            // Just send feedback
            $supportRequest->update([
                'status'           => 'in_progress',
                'last_activity_at' => now(),
            ]);

            Notification::create([
                'user_id'       => $supportRequest->student_id,
                'title'         => 'Phản hồi từ giảng viên',
                'message'       => "Giảng viên đã phản hồi yêu cầu hỗ trợ: <strong>{$supportRequest->title}</strong>.",
                'type'          => 'info',
                'related_id'    => $supportRequest->id,
                'related_type'  => 'support_request',
                'is_read'       => false,
            ]);

            $successMessage = 'Phản hồi đã được gửi thành công.';
        }

        return redirect()->route('lecturer.support.show', $id)
                         ->with('success', $successMessage);
    }
}
