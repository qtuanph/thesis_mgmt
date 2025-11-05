<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Role;
use App\Models\UserRole;

class UserManagementController extends Controller
{
    /**
     * Display a listing of users với filtering và search
     */
    public function index(Request $request)
    {
        $query = User::with(['roles']);
        
        // Filter by role
        if ($request->filled('role')) {
            $query->whereHas('roles', function($q) use ($request) {
                $q->where('name', $request->role);
            });
        }
        
        // Filter by active state
        if ($request->filled('active')) {
            $active = $request->active;
            if ($active === '1' || $active === 1 || $active === true || $active === 'true') {
                $query->where('active', true);
            } elseif ($active === '0' || $active === 0 || $active === false || $active === 'false') {
                $query->where('active', false);
            }
        }

        // Search by username, display_name, email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('username', 'LIKE', "%{$search}%")
                  ->orWhere('display_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%")
                  ->orWhere('phone', 'LIKE', "%{$search}%");
            });
        }
        
        // Sort by creation date, newest first
        $users = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Fix pagination to preserve filters
    $users->appends($request->only(['role', 'search', 'active']));
        
        // Statistics
        $stats = [
            'total' => User::count(),
            'students' => User::whereHas('roles', function($q) { $q->where('name', 'student'); })->count(),
            'lecturers' => User::whereHas('roles', function($q) { $q->where('name', 'lecturer'); })->count(),
            'admins' => User::whereHas('roles', function($q) { $q->where('name', 'admin'); })->count(),
            'active' => User::where('active', true)->count(),
            'inactive' => User::where('active', false)->count(),
        ];
        
        // Available roles for filter
        $roles = Role::orderBy('name')->get();
        
        return view('admin.users.index', compact('users', 'stats', 'roles'));
    }

    /**
     * Activate a user (set active=true)
     */
    public function activate($id)
    {
        $user = User::with('roles')->findOrFail($id);
        
        if ($user->active) {
            return back()->with('info', 'Tài khoản đã ở trạng thái hoạt động.');
        }
        
        $user->active = true;
        $user->save();

        return back()->with('success', "Đã mở khóa tài khoản {$user->username}.");
    }

    /**
     * Deactivate a user (set active=false) with guards
     */
    public function deactivate($id)
    {
        $currentUserId = Auth::id();
        $user = User::with('roles')->findOrFail($id);

        // Prevent self-deactivation
        if ($user->id === $currentUserId) {
            return back()->withErrors(['error' => 'Không thể tự khóa tài khoản của chính mình.']);
        }

        // Prevent locking the last active admin
        $isAdmin = $user->roles->contains(fn($r) => $r->name === 'admin');
        if ($isAdmin) {
            $activeAdmins = User::where('active', true)->whereHas('roles', function($q){ $q->where('name','admin'); })->count();
            if ($activeAdmins <= 1) {
                return back()->withErrors(['error' => 'Không thể khóa quản trị viên cuối cùng còn hoạt động.']);
            }
        }

        $user->active = false;
        $user->save();

        return back()->with('success', "Đã khóa tài khoản {$user->username}.");
    }

    /**
     * Bulk set active status for multiple users
     */
    public function bulkSetActive(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id',
            'active' => 'required|boolean',
        ]);

        $currentUserId = Auth::id();
        $targetActive = (bool) $request->active;
        $updated = 0;
        $errors = [];

        foreach ($request->user_ids as $uid) {
            try {
                $user = User::with('roles')->findOrFail($uid);

                // Skip self
                if ($user->id === $currentUserId) {
                    $errors[] = "Bỏ qua {$user->username}: Không thể tự thay đổi trạng thái của mình.";
                    continue;
                }

                // Guard last active admin on deactivation
                if ($targetActive === false && $user->roles->contains(fn($r) => $r->name === 'admin')) {
                    $activeAdmins = User::where('active', true)->whereHas('roles', function($q){ $q->where('name','admin'); })->count();
                    if ($activeAdmins <= 1) {
                        $errors[] = "Bỏ qua {$user->username}: Không thể khóa quản trị viên cuối cùng.";
                        continue;
                    }
                }

                $user->active = $targetActive;
                $user->save();
                $updated++;
            } catch (\Throwable $e) {
                $errors[] = "Lỗi với user ID {$uid}: ".$e->getMessage();
            }
        }

        if (empty($errors)) {
            return back()->with('success', "Đã cập nhật trạng thái cho {$updated} tài khoản.");
        }
        $msg = "Đã cập nhật {$updated} tài khoản. Lỗi: ".implode('; ', $errors);
        return back()->with('warning', $msg);
    }

    /**
     * Show the form for creating a new user
     */
    public function create()
    {
        $roles = Role::orderBy('name')->get();
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created user
     */
    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:50|unique:users,username|regex:/^[a-zA-Z0-9_]+$/',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'display_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20|regex:/^[\d\s\-\+\(\)]+$/',
            'department' => 'nullable|string|max:100',
            'role' => 'required|exists:roles,name',
        ], [
            'username.required' => 'Tên đăng nhập là bắt buộc',
            'username.unique' => 'Tên đăng nhập đã tồn tại',
            'username.regex' => 'Tên đăng nhập chỉ được chứa chữ cái, số và dấu gạch dưới',
            'email.unique' => 'Email đã được sử dụng',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự',
            'role.required' => 'Vui lòng chọn vai trò',
        ]);

        try {
            // Create user
            $user = User::create([
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'display_name' => $request->display_name,
                'phone' => $request->phone,
                'department' => $request->department,
            ]);

            // Assign role
            $role = Role::where('name', $request->role)->first();
            if ($role) {
                UserRole::create([
                    'user_id' => $user->id,
                    'role_id' => $role->id,
                ]);
            }

            // Create welcome notification if Notification model exists
            if (class_exists('App\Models\Notification')) {
                \App\Models\Notification::create([
                    'user_id' => $user->id,
                    'title' => 'Chào mừng đến với hệ thống!',
                    'message' => "Tài khoản của bạn đã được tạo thành công. Tên đăng nhập: {$user->username}. Vui lòng đổi mật khẩu sau lần đăng nhập đầu tiên.",
                    'type' => 'info',
                    'is_read' => false
                ]);
            }

            Log::info("Admin created new user: {$user->username} with role: {$request->role}");

            return redirect()->route('admin.users.index')
                            ->with('success', "Tạo người dùng thành công! Tài khoản: {$user->username}, Email: {$user->email}, Vai trò: " . ucfirst($request->role));
            
        } catch (\Exception $e) {
            Log::error("Error creating user: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi tạo người dùng: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Display the specified user
     */
    public function show($id)
    {
        $user = User::with(['roles'])->findOrFail($id);
        
        // Load relationships only if they exist
        if (method_exists($user, 'projects') && $user->isStudent()) {
            $user->load('projects');
        }
        
        if (method_exists($user, 'superviseProjects1') && $user->isLecturer()) {
            $user->load(['superviseProjects1', 'superviseProjects2']);
        }
        
        if (method_exists($user, 'notifications')) {
            $user->load('notifications');
        }
        
        // Get all available roles
        $availableRoles = Role::orderBy('name')->get();
        
        // Get user statistics - safer approach
        $userStats = [
            'total_notifications' => 0,
            'unread_notifications' => 0,
            'total_projects' => 0,
            'supervised_projects' => 0,
        ];
        
        // Calculate stats safely
        if ($user->relationLoaded('notifications')) {
            $userStats['total_notifications'] = $user->notifications->count();
            $userStats['unread_notifications'] = $user->notifications->where('is_read', false)->count();
        }
        
        // Calculate project stats based on role
        if ($user->hasRole('student') && $user->relationLoaded('projects')) {
            $userStats['total_projects'] = $user->projects ? 1 : 0;
        } elseif ($user->hasRole('lecturer')) {
            $supervisedCount = 0;
            if ($user->relationLoaded('superviseProjects1')) {
                $supervisedCount += $user->superviseProjects1->count();
            }
            if ($user->relationLoaded('superviseProjects2')) {
                $supervisedCount += $user->superviseProjects2->count();
            }
            $userStats['supervised_projects'] = $supervisedCount;
        }
        
        return view('admin.users.show', compact('user', 'availableRoles', 'userStats'));
    }

    /**
     * Show the form for editing the specified user
     */
    public function edit($id)
    {
        $user = User::with('roles')->findOrFail($id);
        $roles = Role::orderBy('name')->get();
        
        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified user
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'username' => ['required', 'string', 'max:50', 'regex:/^[a-zA-Z0-9_]+$/', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:6|confirmed',
            'display_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20|regex:/^[\d\s\-\+\(\)]+$/',
            'department' => 'nullable|string|max:100',
            'role' => 'required|exists:roles,name',
        ], [
            'username.unique' => 'Tên đăng nhập đã tồn tại',
            'email.unique' => 'Email đã được sử dụng',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp',
        ]);

        try {
            // Update user info
            $updateData = [
                'username' => $request->username,
                'email' => $request->email,
                'display_name' => $request->display_name,
                'phone' => $request->phone,
                'department' => $request->department,
            ];
            
            // Update password if provided
            if ($request->filled('password')) {
                $updateData['password'] = Hash::make($request->password);
            }
            
            $user->update($updateData);

            // Update role if changed
            $currentRole = $user->roles->first();
            if (!$currentRole || $currentRole->name !== $request->role) {
                // Remove old roles
                $user->roles()->detach();
                
                // Add new role
                $role = Role::where('name', $request->role)->first();
                if ($role) {
                    UserRole::create([
                        'user_id' => $user->id,
                        'role_id' => $role->id,
                    ]);
                }
                
                // Notify user about role change if Notification exists
                if (class_exists('App\Models\Notification')) {
                    \App\Models\Notification::create([
                        'user_id' => $user->id,
                        'title' => 'Vai trò tài khoản đã được cập nhật',
                        'message' => "Vai trò của bạn đã được thay đổi thành: " . ucfirst($request->role) . ". Vui lòng đăng nhập lại để cập nhật quyền hạn.",
                        'type' => 'info',
                        'is_read' => false
                    ]);
                }
            }

            Log::info("Admin updated user {$user->username}", [
                'updated_fields' => array_keys($updateData),
                'role_changed' => !$currentRole || $currentRole->name !== $request->role
            ]);

            return redirect()->route('admin.users.show', $user->id)
                            ->with('success', 'Cập nhật thông tin người dùng thành công!');
            
        } catch (\Exception $e) {
            Log::error("Error updating user {$user->username}: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi cập nhật: ' . $e->getMessage()])->withInput();
        }
    }

    /**
     * Update user role - AJAX endpoint
     */
    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|exists:roles,name'
        ]);
        
        $user = User::findOrFail($id);
        
        try {
            // Remove old roles
            $user->roles()->detach();
            
            // Add new role
            $role = Role::where('name', $request->role)->first();
            if ($role) {
                UserRole::create([
                    'user_id' => $user->id,
                    'role_id' => $role->id,
                ]);
            }
            
            // Create notification if available
            if (class_exists('App\Models\Notification')) {
                \App\Models\Notification::create([
                    'user_id' => $user->id,
                    'title' => 'Vai trò tài khoản đã được cập nhật',
                    'message' => "Vai trò của bạn đã được thay đổi thành: " . ucfirst($request->role) . ". Vui lòng đăng nhập lại để cập nhật quyền hạn.",
                    'type' => 'warning',
                    'is_read' => false
                ]);
            }
            
            return response()->json([
                'success' => true,
                'message' => "Đã cập nhật vai trò thành: " . ucfirst($request->role),
                'new_role' => ucfirst($request->role)
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Lỗi cập nhật vai trò: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified user
     */
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $username = $user->username;
        
        // Prevent self-deletion
        if ($user && $user instanceof User && $user->id === Auth::id()) {
            return back()->withErrors(['error' => 'Không thể xóa tài khoản của chính mình!']);
        }
        
        try {
            Log::info("Admin deleting user: {$username} (ID: {$id})");
            
            // User model will automatically cleanup files via boot method
            $user->delete();
            
            Log::info("Successfully deleted user: {$username}");
            
            return redirect()->route('admin.users.index')
                            ->with('success', "Xóa người dùng {$username} thành công!");
                            
        } catch (\Exception $e) {
            Log::error("Error deleting user {$username}: " . $e->getMessage());
            return back()->withErrors(['error' => 'Lỗi xóa người dùng: ' . $e->getMessage()]);
        }
    }

    /**
     * Bulk delete users
     */
    public function bulkDestroy(Request $request)
    {
        $request->validate([
            'user_ids' => 'required|array',
            'user_ids.*' => 'exists:users,id'
        ]);

        $deletedCount = 0;
        $errors = [];
        $currentUserId = Auth::id();

        foreach ($request->user_ids as $userId) {
            // Skip current user
            if ($userId == $currentUserId) {
                $errors[] = "Bỏ qua: Không thể xóa tài khoản của chính mình";
                continue;
            }
            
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
            Log::info("Bulk deleted {$deletedCount} users");
        }

        if (empty($errors)) {
            return back()->with('success', "Xóa thành công {$deletedCount} người dùng!");
        } else {
            $message = "Xóa {$deletedCount} người dùng thành công.";
            if (!empty($errors)) {
                $message .= " Lỗi: " . implode(', ', $errors);
            }
            return back()->with('warning', $message);
        }
    }

    /**
     * Reset user password
     */
    public function resetPassword(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $request->validate([
            'new_password' => 'required|string|min:6|confirmed'
        ], [
            'new_password.confirmed' => 'Xác nhận mật khẩu không khớp'
        ]);
        
        try {
            $user->update([
                'password' => Hash::make($request->new_password)
            ]);
            
            // Notify user if Notification exists
            if (class_exists('App\Models\Notification')) {
                \App\Models\Notification::create([
                    'user_id' => $user->id,
                    'title' => 'Mật khẩu đã được reset',
                    'message' => 'Mật khẩu của bạn đã được admin reset. Vui lòng đăng nhập bằng mật khẩu mới và đổi mật khẩu ngay lập tức.',
                    'type' => 'warning',
                    'is_read' => false
                ]);
            }
            
            return back()->with('success', 'Reset mật khẩu thành công! Đã gửi thông báo cho người dùng.');
            
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Lỗi reset mật khẩu: ' . $e->getMessage()]);
        }
    }
}