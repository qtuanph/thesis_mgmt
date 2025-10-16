<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class UserController extends Controller
{
    /**
     * Dashboard admin với academic calendar integration
     */
    public function dashboard()
    {
        $user = Auth::user();
        $user->load('roles');
        
        // Thống kê tổng quan
        $stats = [
            'total_users' => User::count(),
            'total_students' => User::whereHas('roles', function($q) { 
                $q->where('name', 'student'); 
            })->count(),
            'total_lecturers' => User::whereHas('roles', function($q) { 
                $q->where('name', 'lecturer'); 
            })->count(),
            'total_admins' => User::whereHas('roles', function($q) { 
                $q->where('name', 'admin'); 
            })->count(),
        ];

        // THỐNG KÊ ĐIỂM SỐ - SỬ DỤNG FIELD final_grade CÓ SẴN
        $gradeStats = [
            'total_graded' => \App\Models\Project::whereNotNull('final_grade')->count(),
            'grade_a' => \App\Models\Project::whereNotNull('final_grade')->where('final_grade', '>=', 8.5)->count(),
            'grade_b' => \App\Models\Project::whereNotNull('final_grade')->where('final_grade', '>=', 7.0)->where('final_grade', '<', 8.5)->count(),
            'grade_c' => \App\Models\Project::whereNotNull('final_grade')->where('final_grade', '>=', 5.0)->where('final_grade', '<', 7.0)->count(),
            'grade_d' => \App\Models\Project::whereNotNull('final_grade')->where('final_grade', '>', 0)->where('final_grade', '<', 5.0)->count(),
            'grade_f' => \App\Models\Project::where('final_grade', 0)->count(),
            'passing_rate' => 0
        ];

        // Tính tỷ lệ đậu
        if ($gradeStats['total_graded'] > 0) {
            $passing = $gradeStats['grade_a'] + $gradeStats['grade_b'] + $gradeStats['grade_c'];
            $gradeStats['passing_rate'] = round(($passing / $gradeStats['total_graded']) * 100, 1);
        }

        return view('admin.dashboard', compact('user', 'stats', 'gradeStats'));
    }

    /**
     * Hiển thị profile admin
     */
    public function profile()
    {
        $user = Auth::user();
        $user->load('roles');
        
        $profileData = [
            'role_name' => $user->roles()->first()?->name ?? 'admin',
        ];

        return view('admin.profile', compact('user', 'profileData'));
    }

    /**
     * Cập nhật thông tin cá nhân
     */
    public function updateProfile(Request $request)
    {
        $request->validate([
            'display_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20|regex:/^[\d\s\-\+\(\)]+$/',
            'email' => 'required|email|max:255|unique:users,email,' . Auth::id(),
            'department' => 'nullable|string|max:100',
        ], [
            'email.unique' => 'Email này đã được sử dụng bởi tài khoản khác',
            'phone.regex' => 'Số điện thoại không đúng định dạng',
        ]);

        $user = Auth::user();
        
        // Admin có thể update thêm department
        $allowedFields = ['display_name', 'phone', 'email', 'department'];
        $updateData = $request->only($allowedFields);

        $user->update($updateData);

        return redirect()->route('admin.profile')
                        ->with('success', 'Cập nhật thông tin thành công!');
    }

    /**
     * Delete user với COMPLETE FILE CLEANUP
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $username = $user->username;
        
        try {
            Log::info("Admin deleting user: {$username} (ID: {$id})");
            
            // User model sẽ tự động cleanup files qua boot method
            $user->delete();
            
            Log::info("Successfully deleted user and all files: {$username}");
            
            return redirect()->route('admin.users.index')
                            ->with('success', "Xóa người dùng {$username} thành công! Tất cả files đã được dọn dẹp.");
                            
        } catch (\Exception $e) {
            Log::error("Error deleting user {$username}: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi xóa người dùng: ' . $e->getMessage()]);
        }
    }

    /**
     * Bulk delete users với file cleanup
     */
    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id'
        ]);

        $deletedCount = 0;
        $errors = [];

        foreach ($request->user_ids as $userId) {
            try {
                $user = User::findOrFail($userId);
                $username = $user->username;
                
                Log::info("Bulk deleting user: {$username}");
                
                // Auto cleanup files via model boot
                $user->delete();
                $deletedCount++;
                
            } catch (\Exception $e) {
                $errors[] = "Lỗi xóa user ID {$userId}: " . $e->getMessage();
            }
        }

        if ($deletedCount > 0) {
            Log::info("Bulk deleted {$deletedCount} users with file cleanup");
        }

        if (empty($errors)) {
            return back()->with('success', "Xóa thành công {$deletedCount} người dùng và tất cả files!");
        } else {
            return back()->with('warning', "Xóa {$deletedCount} người dùng thành công. Lỗi: " . implode(', ', $errors));
        }
    }

    // Standard RESTful methods (không sử dụng cho profile)
    public function index() { return redirect()->route('admin.dashboard'); }
    public function create() { abort(403); }
    public function store(Request $request) { abort(403); }
    public function show(string $id) { abort(403); }
    public function edit(string $id) { abort(403); }
    public function update(Request $request, string $id) { abort(403); }
}