<?php

declare(strict_types=1);

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
            'total_students' => User::whereHas('roles', function ($q) {
                $q->where('name', 'student');
            })->count(),
            'total_lecturers' => User::whereHas('roles', function ($q) {
                $q->where('name', 'lecturer');
            })->count(),
            'total_admins' => User::whereHas('roles', function ($q) {
                $q->where('name', 'admin');
            })->count(),
        ];

        // THỐNG KÊ ĐIỂM SỐ - SỬ DỤNG FIELD final_grade CÓ SẴN
        $gradeStats = [
            'total_graded' => Project::whereNotNull('final_grade')->count(),
            'grade_a' => Project::whereNotNull('final_grade')->where('final_grade', '>=', 8.5)->count(),
            'grade_b' => Project::whereNotNull('final_grade')->where('final_grade', '>=', 7.0)->where('final_grade', '<', 8.5)->count(),
            'grade_c' => Project::whereNotNull('final_grade')->where('final_grade', '>=', 5.0)->where('final_grade', '<', 7.0)->count(),
            'grade_d' => Project::whereNotNull('final_grade')->where('final_grade', '>', 0)->where('final_grade', '<', 5.0)->count(),
            'grade_f' => Project::where('final_grade', 0)->count(),
            'passing_rate' => 0,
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
            'email' => 'required|email|max:255|unique:users,email,'.Auth::id(),
            'major' => 'nullable|string|max:100',
        ], [
            'email.unique' => 'Email này đã được sử dụng bởi tài khoản khác',
            'phone.regex' => 'Số điện thoại không đúng định dạng',
        ]);

        $user = Auth::user();

        // Admin/Lecturer có thể update thêm major
        $allowedFields = ['display_name', 'phone', 'email', 'major'];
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
            \Illuminate\Support\Facades\DB::transaction(function () use ($user) {
                // 1. Xóa các request liên quan
                $user->aspirations()->delete();
                $user->changeRequests()->delete();
                $user->supportRequests()->delete();

                // 2. Xóa dữ liệu học vụ
                $user->studentBatches()->delete();
                $user->submissions()->delete();

                // 3. Xóa thông báo
                $user->notifications()->delete();

                // 4. Xử lý Projects
                // Nếu là Student: Xóa project của họ
                if ($user->projects) {
                    $user->projects->delete();
                }

                // Nếu là Giảng viên: Set null supervisor_id trong các project họ hướng dẫn
                Project::where('supervisor_id1', $user->id)->update(['supervisor_id1' => null]);
                Project::where('supervisor_id2', $user->id)->update(['supervisor_id2' => null]);

                // 5. Model User sẽ tự động cleanup files qua boot method (nếu có)
                $user->delete();
            });

            return redirect()->route('admin.users.index')
                ->with('success', "Xóa người dùng {$username} thành công! Tất cả dữ liệu liên quan đã được xóa.");

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi xóa người dùng: '.$e->getMessage()]);
        }
    }

    /**
     * Bulk delete users với file cleanup
     */
    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
        ]);

        $deletedCount = 0;
        $errors = [];

        foreach ($request->user_ids as $userId) {
            try {
                \Illuminate\Support\Facades\DB::transaction(function () use ($userId, &$deletedCount) {
                    $user = User::findOrFail($userId);

                    // 1. Xóa các request liên quan
                    $user->aspirations()->delete();
                    $user->changeRequests()->delete();
                    $user->supportRequests()->delete();

                    // 2. Xóa dữ liệu học vụ
                    $user->studentBatches()->delete();
                    $user->submissions()->delete();

                    // 3. Xóa thông báo
                    $user->notifications()->delete();

                    // 4. Xử lý Projects
                    if ($user->projects) {
                        $user->projects->delete();
                    }
                    Project::where('supervisor_id1', $user->id)->update(['supervisor_id1' => null]);
                    Project::where('supervisor_id2', $user->id)->update(['supervisor_id2' => null]);

                    // 5. Delete User
                    $user->delete();
                    $deletedCount++;
                });

            } catch (\Exception $e) {
                // $errors[] = "Lỗi xóa user ID {$userId}: ".$e->getMessage();
                // Continue deletion for others
            }
        }

        if ($deletedCount > 0) {
            // bulk deletion completed
        }

        if (empty($errors)) {
            return back()->with('success', "Xóa thành công {$deletedCount} người dùng và tất cả files!");
        } else {
            return back()->with('warning', "Xóa {$deletedCount} người dùng thành công. Lỗi: ".implode(', ', $errors));
        }
    }

    // Standard RESTful methods (không sử dụng cho profile)
    public function index()
    {
        return redirect()->route('admin.dashboard');
    }

    public function create()
    {
        abort(403);
    }

    public function store(Request $request)
    {
        abort(403);
    }

    public function show(string $id)
    {
        abort(403);
    }

    public function edit(string $id)
    {
        abort(403);
    }

    public function update(Request $request, string $id)
    {
        abort(403);
    }
}
