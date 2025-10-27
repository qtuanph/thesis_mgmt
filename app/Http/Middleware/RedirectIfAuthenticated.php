<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request - Redirect to dashboard if authenticated
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            // Nếu đã đăng nhập, redirect về dashboard tương ứng với role
            $role = session('role') ?? Auth::user()->roles()->first()?->name;
            
            return match($role) {
                'student' => redirect()->route('student.dashboard'),
                'lecturer' => redirect()->route('lecturer.dashboard'),
                'admin' => redirect()->route('admin.dashboard'),
                default => redirect()->route('dashboard')
            };
        }
        
        return $next($request);
    }
}
