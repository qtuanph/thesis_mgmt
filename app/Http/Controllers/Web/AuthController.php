<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $user = User::where('username', $request->username)->first();
        
        if (!$user) {
            return back()->withErrors(['login' => 'Tài khoản không tồn tại']);
        }

        // Từ chối đăng nhập nếu tài khoản bị khóa
        if (isset($user->active) && $user->active === false) {
            return back()->withErrors(['login' => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.']);
        }

        // Sử dụng Hash::check() thay vì password_verify()
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['login' => 'Sai mật khẩu']);
        }

        Auth::login($user);
        $request->session()->regenerate();

        $user->load('roles');
        $role = $user->roles()->first()?->name;

        if (!$role) {
            Auth::logout();
            return back()->withErrors(['role' => 'Tài khoản chưa được gán quyền']);
        }

        session(['role' => $role]);

        return match ($role) {
            'student'  => redirect()->route('student.dashboard'),
            'lecturer' => redirect()->route('lecturer.dashboard'),
            'admin'    => redirect()->route('admin.dashboard'),
            default    => redirect()->route('home'),
        };
    }

    public function logout(Request $request)
    {
        // Kiểm tra xem user có đang đăng nhập không
        if (!Auth::check()) {
            return redirect()->route('auth.login')->with('info', 'Bạn chưa đăng nhập');
        }

        // Lưu lại role trước khi logout (để redirect đúng)
        $role = session('role');
        
        // Logout process
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Success message
        $message = 'Đăng xuất thành công';

        return redirect()->route('auth.login')->with('success', $message);
    }

    /**
     * Handle GET logout (for convenience links)
     */
    public function logoutGet(Request $request)
    {
        return $this->logout($request);
    }

    /**
     * Show change password form
     */
    public function showChangePassword()
    {
        return view('auth.change_password');
    }

    /**
     * Change password (universal for all roles)
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|confirmed|min:6',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng']);
        }

        $user->update([
            'password' => Hash::make($request->new_password),
        ]);

        // Redirect based on role
        $role = session('role');
        return match ($role) {
            'student' => redirect()->route('student.profile')->with('success', 'Đổi mật khẩu thành công'),
            'lecturer' => redirect()->route('lecturer.profile')->with('success', 'Đổi mật khẩu thành công'),
            'admin' => redirect()->route('admin.profile')->with('success', 'Đổi mật khẩu thành công'),
            default => redirect()->route('home')->with('success', 'Đổi mật khẩu thành công'),
        };
    }
}