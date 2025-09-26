<?php

namespace App\Http\Controllers\Web\Lecturer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Dashboard giảng viên với DUAL SUPERVISION - CLEANED
     */
    public function dashboard()
    {
        $user = Auth::user();
        
        // Load relationships với cả 2 loại supervision + defensive loading
        $user->load([
            'roles',
            'superviseProjects1' => function($query) {
                $query->with(['student', 'batch.semester']);
            },
            'superviseProjects2' => function($query) {
                $query->with(['student', 'batch.semester']);
            },
            'notifications' => function($query) {
                $query->where('is_read', false)->latest()->limit(5);
            }
        ]);

        // DEFENSIVE: Ensure relationships always return collections
        if (!$user->superviseProjects1) {
            $user->setRelation('superviseProjects1', collect());
        }
        if (!$user->superviseProjects2) {
            $user->setRelation('superviseProjects2', collect());
        }

        // Thống kê cơ bản với combined projects và null safety
        $allSupervisedProjects = $user->getAllSupervisedProjectsAttribute();
        
        $stats = [
            'supervised_projects' => $allSupervisedProjects->count(),
            'pending_submissions' => 0, // TODO: implement với submissions table
            'unread_notifications' => $user->notifications ? $user->notifications->count() : 0,
            'completed_projects' => $allSupervisedProjects->where('status', 'completed')->count(),
            'in_progress_projects' => $allSupervisedProjects->where('status', 'in_progress')->count(),
        ];

        return view('lecturer.dashboard', compact('user', 'stats', 'allSupervisedProjects'));
    }

    /**
     * Xem danh sách sinh viên được giám sát với DUAL SUPERVISION - CLEANED
     */
    public function viewStudents()
    {
        $user = Auth::user();
        
        // Load với defensive null checking
        $user->load([
            'superviseProjects1' => function($query) {
                $query->with(['student', 'batch.semester', 'supervisor1', 'supervisor2']);
            },
            'superviseProjects2' => function($query) {
                $query->with(['student', 'batch.semester', 'supervisor1', 'supervisor2']);
            }
        ]);

        // DEFENSIVE: Ensure relationships always return collections
        if (!$user->superviseProjects1) {
            $user->setRelation('superviseProjects1', collect());
        }
        if (!$user->superviseProjects2) {
            $user->setRelation('superviseProjects2', collect());
        }
        
        // Lấy tất cả projects mà user giám sát (cả supervisor1 và supervisor2)
        $allSupervisedProjects = $user->getAllSupervisedProjectsAttribute();

        return view('lecturer.students', compact('allSupervisedProjects', 'user'));
    }

    /**
     * Hiển thị profile giảng viên với DUAL SUPERVISION stats
     */
    public function profile()
    {
        $user = Auth::user();
        
        // Load đầy đủ thông tin với dual supervision
        $user->load([
            'roles',
            'superviseProjects1.student',
            'superviseProjects1.batch.semester',
            'superviseProjects2.student', 
            'superviseProjects2.batch.semester',
        ]);

        // Thông tin bổ sung với combined supervision
        $allSupervisedProjects = $user->getAllSupervisedProjectsAttribute();
        
        $profileData = [
            'role_name' => $user->roles()->first()?->name ?? 'lecturer',
            'supervised_projects' => $allSupervisedProjects,
            'total_students' => $allSupervisedProjects->count(),
        ];

        return view('lecturer.profile', compact('user', 'profileData'));
    }

    /**
     * Lecturer KHÔNG thể cập nhật thông tin cá nhân
     * Chỉ admin mới có quyền này
     */
    public function updateProfile(Request $request)
    {
        abort(403, 'Chỉ quản trị viên mới có quyền cập nhật thông tin người dùng.');
    }

    // CHUYỂN notifications() SANG NotificationController

    // Standard RESTful methods (không sử dụng)
    public function index() { return redirect()->route('lecturer.dashboard'); }
    public function create() { abort(403); }
    public function store(Request $request) { abort(403); }
    public function show(string $id) { abort(403); }
    public function edit(string $id) { abort(403); }
    public function update(Request $request, string $id) { abort(403); }
    public function destroy(string $id) { abort(403); }
}
