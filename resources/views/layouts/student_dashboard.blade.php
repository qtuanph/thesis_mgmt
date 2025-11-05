@extends('layouts.layout')

@section('title', View::yieldContent('page-title', 'Dashboard - Sinh viên'))

@section('content')

<style>
    :root {
        --primary-blue: #003087;
        --secondary-blue: #0047b3;
        --light-blue: #cce0ff;
        --sidebar-width: 280px;
        --sidebar-collapsed-width: 70px;
    }

    body {
        background: #f8f9fa;
        overflow-x: hidden;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    }
    
    /* FIX TEXT TRANSFORM VÀ FONT CHO TITLES */
    h1, h2, h3, h4, h5, h6 {
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
    }
    
    /* FIX UPPERCASE TEXT RENDERING */
    .text-uppercase, .display-6 {
        text-transform: none !important; /* Tắt text-transform tự động */
        font-variant-caps: normal !important;
    }

    /* Sidebar */
    .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        width: var(--sidebar-width);
        background: linear-gradient(180deg, var(--primary-blue) 0%, var(--secondary-blue) 100%);
        color: white;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1000;
        overflow-y: auto;
    }

    .sidebar.collapsed {
        width: var(--sidebar-collapsed-width);
    }

    .sidebar-header {
        padding: 15px 15px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        min-height: 60px;
    }

    .sidebar.collapsed .sidebar-header .logo-icon {
        margin: 0 auto;
    }

    .logo-icon {
        width: 35px;
        height: 35px;
        background: white;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-blue);
        font-weight: bold;
        font-size: 14px;
        flex-shrink: 0;
    }

    .toggle-btn {
        background: none;
        border: none;
        color: white;
        font-size: 18px;
        cursor: pointer;
        padding: 8px;
        border-radius: 6px;
        transition: background 0.2s ease;
        flex-shrink: 0;
    }

    .toggle-btn:hover {
        background: rgba(255,255,255,0.1);
    }

    /* Navigation */
    .nav-menu {
        padding: 5px 0;
    }

    .nav-item {
        margin: 2px 15px;
    }

    .nav-link {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 12px 15px;
        color: rgba(255,255,255,0.8);
        text-decoration: none;
        border-radius: 10px;
        transition: all 0.2s ease;
        font-size: 14px;
    }

    .nav-link:hover {
        background: rgba(255,255,255,0.1);
        color: white;
    }

    .nav-link.active {
        background: rgba(255,255,255,0.15);
        color: white;
    }

    .nav-link i {
        font-size: 18px;
        width: 20px;
        flex-shrink: 0;
        text-align: center;
    }

    /* Collapsed sidebar styles */
    .sidebar.collapsed .nav-menu {
        padding: 5px 0;
    }

    .sidebar.collapsed .nav-item {
        margin: 1px 5px;
    }

    .sidebar.collapsed .nav-link {
        padding: 10px 5px;
        justify-content: center;
        gap: 0;
    }

    .sidebar.collapsed .nav-link span {
        opacity: 0;
        width: 0;
        overflow: hidden;
        transition: all 0.15s ease;
        display: none;
    }

    .sidebar.collapsed .nav-link i {
        width: auto;
    }

    /* Main Content */
    .main-content {
        margin-left: var(--sidebar-width);
        transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        min-height: 100vh;
        background: #f8f9fa;
    }

    .main-content.expanded {
        margin-left: var(--sidebar-collapsed-width);
    }

    .top-header {
        background: white;
        padding: 20px 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-left: auto;
    }

    .user-avatar {
        width: 40px;
        height: 40px;
        background: var(--light-blue);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary-blue);
        font-weight: bold;
    }

    /* Dashboard Content */
    .dashboard-container {
        padding: 0 30px 30px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .sidebar {
            width: var(--sidebar-collapsed-width);
        }

        .main-content {
            margin-left: var(--sidebar-collapsed-width);
        }

        .dashboard-container {
            padding: 0 15px 15px;
        }

        .top-header {
            padding: 15px;
        }
    }

    /* Ultra-small devices (smaller than iPhone XR, <=414px) */
    @media (max-width: 414px) {
        .top-header { padding: 10px 12px; }
        .dashboard-container { padding: 0 12px 12px; }
        .user-info .text-end { display: none; }
        .user-avatar { width: 32px; height: 32px; font-size: .9rem; }
        .nav-link { padding: 10px 8px; gap: 10px; font-size: 12px; }
        .nav-link span { max-width: 120px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .display-6, h5 { font-size: 1rem; }
        .badge { font-size: .7rem; }
    }

    /* Floating Action Button */
    .fab {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 56px;
        height: 56px;
        background: var(--primary-blue);
        color: white;
        border: none;
        border-radius: 50%;
        font-size: 24px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        cursor: pointer;
        transition: all 0.3s ease;
        z-index: 999;
    }

    .fab:hover {
        background: var(--secondary-blue);
        transform: translateY(-2px);
        box-shadow: 0 12px 35px rgba(0,0,0,0.2);
    }

    /* Submenu styles - THÊM VÀO CSS */
    .nav-submenu {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        background: rgba(0,0,0,0.1);
        margin: 2px 0;
        border-radius: 8px;
    }

    .nav-submenu.show {
        max-height: 500px;
    }

    .nav-submenu .nav-link {
        padding: 8px 15px 8px 45px;
        font-size: 13px;
        margin: 1px 0;
    }

    .nav-toggle {
        transition: transform 0.3s ease;
    }

    .nav-toggle.rotated {
        transform: rotate(90deg);
    }

    .sidebar.collapsed .nav-submenu {
        display: none;
    }

    .sidebar.collapsed .nav-toggle {
        display: none;
    }

    /* Badge styles cho notification - CẬP NHẬT TO HƠN VÀ TRẮNG */
    .nav-link .badge {
        font-size: 0.75rem !important;
        padding: 0.35em 0.6em !important;
        min-width: 1.5em !important;
        font-weight: 600 !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1) !important;
    }
</style>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="d-flex align-items-center justify-content-between w-100">
            <div class="logo-icon">CSE</div>
            <button class="toggle-btn" id="toggleBtn" onclick="toggleSidebar()">
                <i class="bi bi-list" id="toggleIcon"></i>
            </button>
        </div>
    </div>

    <nav class="nav-menu">
        <div class="nav-item">
            <a href="{{ route('student.dashboard') }}" class="nav-link @yield('nav-dashboard', '')">
                <i class="bi bi-house-door"></i>
                <span>Trang chủ</span>
            </a>
        </div>
        
        <!-- THÊM MỤC XEM THÔNG TIN ĐỢT -->
        <div class="nav-item">
            <a href="{{ route('student.batches.index') }}" class="nav-link @yield('nav-batches', '')">
                <i class="bi bi-calendar-event"></i>
                <span>Thông tin các đợt</span>
            </a>
        </div>
        
        <!-- THÊM MỤC ĐĂNG KÝ ĐỒ ÁN -->
        <div class="nav-item">
            <a href="{{ route('student.register.index') }}" class="nav-link @yield('nav-register', '')">
                <i class="bi bi-pen"></i>
                <span>Đăng ký làm đồ án</span>
            </a>
        </div>
        
        <!-- Project Management - CẬP NHẬT BỎ "TẤT CẢ BÀI NỘP" -->
        <div class="nav-item">
            <div class="nav-link" onclick="toggleStudentSubmenu('projectSubmenu')" style="cursor: pointer;">
                <i class="bi bi-file-earmark-text"></i>
                <span>Quản lý Đồ án</span>
                <i class="bi bi-chevron-right ms-auto nav-toggle" id="projectToggle"></i>
            </div>
            <div class="nav-submenu" id="projectSubmenu">
                <a href="{{ route('student.submissions.index', ['type' => 'proposal']) }}" class="nav-link @yield('nav-proposals', '')">
                    <i class="bi bi-file-earmark-word"></i>
                    <span>Nộp Đề cương</span>
                </a>
                <a href="{{ route('student.submissions.index', ['type' => 'progress']) }}" class="nav-link @yield('nav-progress', '')">
                    <i class="bi bi-graph-up"></i>
                    <span>Nộp Báo cáo Tiến độ</span>
                </a>
                <a href="{{ route('student.submissions.index', ['type' => 'final']) }}" class="nav-link @yield('nav-final', '')">
                    <i class="bi bi-file-earmark-arrow-up"></i>
                    <span>Nộp Đồ án</span>
                </a>
            </div>
        </div>
        
        <div class="nav-item">
            <a href="{{ route('student.project') }}" class="nav-link @yield('nav-project', '')">
                <i class="bi bi-diagram-3"></i>
                <span>Đồ án của tôi</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('student.search.topics') }}" class="nav-link @yield('nav-topics', '')">
                <i class="bi bi-search"></i>
                <span>Tìm kiếm đề tài</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('student.supervisors.index') }}" class="nav-link @yield('nav-supervisors', '')">
                <i class="bi bi-person-video2"></i>
                <span>Giảng viên hướng dẫn</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('student.support.index') }}" class="nav-link @yield('nav-support', '')">
                <i class="bi bi-question-circle"></i>
                <span>Yêu cầu hỗ trợ</span>
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('student.notifications.index') }}" class="nav-link @yield('nav-notifications', '')">
                <i class="bi bi-bell"></i>
                <span>Thông báo</span>
                @php
                    $unreadCount = Auth::user()->notifications()->where('is_read', false)->count();
                @endphp
                @if($unreadCount > 0)
                    <span class="badge bg-white text-dark rounded-pill ms-auto" style="font-size: 0.75rem; padding: 0.35em 0.6em; min-width: 1.5em; font-weight: 600; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                    </span>
                @endif
            </a>
        </div>

        <div class="nav-item">
            <a href="{{ route('student.profile') }}" class="nav-link @yield('nav-profile', '')">
                <i class="bi bi-person-gear"></i>
                <span>Cài đặt</span>
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('auth.logout') }}" class="nav-link">
                <i class="bi bi-box-arrow-right"></i>
                <span>Đăng xuất</span>
            </a>
        </div>
    </nav>
</div>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <!-- Top Header -->
    <div class="top-header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Xin chào, 
                    @if(isset($user) && $user)
                        {{ $user->display_name ?? $user->username }}
                    @else
                        {{ Auth::user()->display_name ?? Auth::user()->username }}
                    @endif
                </h5>
                <small class="text-muted">
                    @if(isset($user) && $user)
                        Sinh viên - {{ $user->formatted_department }}
                    @else
                        Sinh viên - {{ Auth::user()->formatted_department }}
                    @endif
                </small>
            </div>
            <div class="user-info">
                <div class="text-end">
                    <div class="fw-bold">
                        @if(isset($user) && $user)
                            {{ $user->display_name ?? $user->username }}
                        @else
                            {{ Auth::user()->display_name ?? Auth::user()->username }}
                        @endif
                    </div>
                    <small class="text-muted">
                        @if(isset($user) && $user)
                            #{{ $user->username }}
                        @else
                            #{{ Auth::user()->username }}
                        @endif
                    </small>
                </div>
                <div class="user-avatar">
                    @if(isset($user) && $user)
                        {{ strtoupper(substr($user->display_name ?? $user->username, 0, 1)) }}
                    @else
                        {{ strtoupper(substr(Auth::user()->display_name ?? Auth::user()->username, 0, 1)) }}
                    @endif
                </div>
                <div class="dropdown">
                    <button class="btn btn-link text-decoration-none p-0" data-bs-toggle="dropdown">
                        <i class="bi bi-chevron-down text-muted"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('student.profile') }}">Thông tin cá nhân</a></li>
                        <li><a class="dropdown-item" href="{{ route('auth.change-password') }}">Đổi mật khẩu</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('auth.logout') }}">Đăng xuất</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Dashboard Content -->
    <div class="dashboard-container">
        @yield('dashboard-content')
    </div>
</div>

<!-- Floating Action Button (optional) -->
@if(!empty(trim($__env->yieldContent('show-fab'))))
<button class="fab" title="@yield('fab-title', 'Thông báo')">
    <i class="@yield('fab-icon', 'bi bi-bell')"></i>
</button>
@endif

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const toggleIcon = document.getElementById('toggleIcon');
        
        sidebar.classList.toggle('collapsed');
        mainContent.classList.toggle('expanded');
        
        // Change icon based on sidebar state
        if (sidebar.classList.contains('collapsed')) {
            toggleIcon.className = 'bi bi-chevron-right';
        } else {
            toggleIcon.className = 'bi bi-list';
        }
    }

    // Submenu toggle functionality - THÊM FUNCTION MỚI
    function toggleStudentSubmenu(submenuId) {
        const submenu = document.getElementById(submenuId);
        const toggle = document.getElementById(submenuId.replace('Submenu', 'Toggle'));
        
        submenu.classList.toggle('show');
        toggle.classList.toggle('rotated');
        
        // Close other submenus
        const allSubmenus = document.querySelectorAll('.nav-submenu');
        const allToggles = document.querySelectorAll('.nav-toggle');
        
        allSubmenus.forEach(menu => {
            if (menu.id !== submenuId && menu.classList.contains('show')) {
                menu.classList.remove('show');
            }
        });
        
        allToggles.forEach(toggleIcon => {
            if (toggleIcon.id !== toggle.id && toggleIcon.classList.contains('rotated')) {
                toggleIcon.classList.remove('rotated');
            }
        });
    }

    // Auto-collapse sidebar on mobile
    function handleResize() {
        const sidebar = document.getElementById('sidebar');
        const mainContent = document.getElementById('mainContent');
        const toggleIcon = document.getElementById('toggleIcon');
        
        if (window.innerWidth <= 768) {
            sidebar.classList.add('collapsed');
            mainContent.classList.add('expanded');
            toggleIcon.className = 'bi bi-chevron-right';
        } else {
            sidebar.classList.remove('collapsed');
            mainContent.classList.remove('expanded');
            toggleIcon.className = 'bi bi-list';
        }
    }

    window.addEventListener('resize', handleResize);
    handleResize(); // Call on load

    // Additional scripts can be added here
    @yield('dashboard-scripts')

    // Auto-open submenu if current page is in that section
    document.addEventListener('DOMContentLoaded', function() {
        const currentPath = window.location.pathname;
        
        if (currentPath.includes('/submissions')) {
            toggleStudentSubmenu('projectSubmenu');
        }
        
        // Auto-collapse all submenus when sidebar is collapsed
        document.getElementById('toggleBtn').addEventListener('click', function() {
            const sidebar = document.getElementById('sidebar');
            if (sidebar.classList.contains('collapsed')) {
                document.querySelectorAll('.nav-submenu.show').forEach(submenu => {
                    submenu.classList.remove('show');
                });
                document.querySelectorAll('.nav-toggle.rotated').forEach(toggle => {
                    toggle.classList.remove('rotated');
                });
            }
        });
    });
</script>

@endsection