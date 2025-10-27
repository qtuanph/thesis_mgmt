@extends('layouts.layout')

@section('title', '@yield("page-title", "Dashboard - Quản trị viên")')

@section('content')

<style>
    :root {
        --primary-blue: #003087;
        --secondary-blue: #0047b3;
        --light-blue: #cce0ff;
        --admin-red: #dc3545;
        --admin-orange: #fd7e14;
        --sidebar-width: 280px;
        --sidebar-collapsed-width: 70px;
    }

    body {
        background: #f8f9fa;
        overflow-x: hidden;
    }

    /* Admin Sidebar */
    .admin-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        width: var(--sidebar-width);
        background: linear-gradient(180deg, var(--admin-red) 0%, #b02a37 100%);
        color: white;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1000;
        overflow-y: auto;
    }

    .admin-sidebar.collapsed {
        width: var(--sidebar-collapsed-width);
    }

    .admin-sidebar-header {
        padding: 15px 15px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        min-height: 60px;
    }

    .admin-sidebar.collapsed .admin-sidebar-header .admin-logo-icon {
        margin: 0 auto;
    }

    .admin-logo-icon {
        width: 35px;
        height: 35px;
        background: white;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--admin-red);
        font-weight: bold;
        font-size: 14px;
        flex-shrink: 0;
    }

    .admin-toggle-btn {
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

    .admin-toggle-btn:hover {
        background: rgba(255,255,255,0.1);
    }

    /* Admin Navigation */
    .admin-nav-menu {
        padding: 5px 0;
    }

    .admin-nav-item {
        margin: 2px 15px;
    }

    .admin-nav-link {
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

    .admin-nav-link:hover {
        background: rgba(255,255,255,0.1);
        color: white;
    }

    .admin-nav-link.active {
        background: rgba(255,255,255,0.15);
        color: white;
    }

    .admin-nav-link i {
        font-size: 18px;
        width: 20px;
        flex-shrink: 0;
        text-align: center;
    }

    /* Collapsed admin sidebar styles */
    .admin-sidebar.collapsed .admin-nav-menu {
        padding: 5px 0;
    }

    .admin-sidebar.collapsed .admin-nav-item {
        margin: 1px 5px;
    }

    .admin-sidebar.collapsed .admin-nav-link {
        padding: 10px 5px;
        justify-content: center;
        gap: 0;
    }

    .admin-sidebar.collapsed .admin-nav-link span {
        opacity: 0;
        width: 0;
        overflow: hidden;
        transition: all 0.15s ease;
        display: none;
    }

    .admin-sidebar.collapsed .admin-nav-link i {
        width: auto;
    }

    /* Admin Main Content */
    .admin-main-content {
        margin-left: var(--sidebar-width);
        transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        min-height: 100vh;
        background: #f8f9fa;
    }

    .admin-main-content.expanded {
        margin-left: var(--sidebar-collapsed-width);
    }

    .admin-top-header {
        background: white;
        padding: 20px 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }

    .admin-user-info {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-left: auto;
    }

    .admin-user-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--admin-red) 0%, #b02a37 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
    }

    /* Admin Dashboard Content */
    .admin-dashboard-container {
        padding: 0 30px 30px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .admin-sidebar {
            width: var(--sidebar-collapsed-width);
        }

        .admin-main-content {
            margin-left: var(--sidebar-collapsed-width);
        }

        .admin-dashboard-container {
            padding: 0 15px 15px;
        }

        .admin-top-header {
            padding: 15px;
        }
    }

    /* Admin Floating Action Button */
    .admin-fab {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 56px;
        height: 56px;
        background: var(--admin-red);
        color: white;
        border: none;
        border-radius: 50%;
        font-size: 24px;
        box-shadow: 0 8px 25px rgba(220, 53, 69, 0.3);
        cursor: pointer;
        transition: all 0.3s ease;
        z-index: 999;
    }

    .admin-fab:hover {
        background: #b02a37;
        transform: translateY(-2px);
        box-shadow: 0 12px 35px rgba(220, 53, 69, 0.4);
    }

    /* Submenu styles */
    .admin-nav-submenu {
        max-height: 0;
        overflow: hidden;
        transition: max-height 0.3s ease;
        background: rgba(0,0,0,0.1);
        margin: 2px 0;
        border-radius: 8px;
    }

    .admin-nav-submenu.show {
        max-height: 500px;
    }

    .admin-nav-submenu .admin-nav-link {
        padding: 8px 15px 8px 45px;
        font-size: 13px;
        margin: 1px 0;
    }

    .admin-nav-toggle {
        transition: transform 0.3s ease;
    }

    .admin-nav-toggle.rotated {
        transform: rotate(90deg);
    }

    .admin-sidebar.collapsed .admin-nav-submenu {
        display: none;
    }

    .admin-sidebar.collapsed .admin-nav-toggle {
        display: none;
    }

    /* Badge styles cho notification - CẬP NHẬT TO HƠN VÀ TRẮNG */
    .admin-nav-link .badge {
        font-size: 0.75rem !important;
        padding: 0.35em 0.6em !important;
        min-width: 1.5em !important;
        font-weight: 600 !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
</style>

<!-- Admin Sidebar -->
<div class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar-header">
        <div class="d-flex align-items-center justify-content-between w-100">
            <div class="admin-logo-icon">ADM</div>
            <button class="admin-toggle-btn" id="adminToggleBtn" onclick="toggleAdminSidebar()">
                <i class="bi bi-list" id="adminToggleIcon"></i>
            </button>
        </div>
    </div>

    <nav class="admin-nav-menu">
        <div class="admin-nav-item">
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-link @yield('nav-dashboard', '')">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </div>

        <!-- Academic Management System -> Time Management System -->
        <div class="admin-nav-item">
            <div class="admin-nav-link" onclick="toggleSubmenu('timeSubmenu')" style="cursor: pointer;">
                <i class="bi bi-clock"></i>
                <span>Quản lý Thời gian</span>
                <i class="bi bi-chevron-right ms-auto admin-nav-toggle" id="timeToggle"></i>
            </div>
            <div class="admin-nav-submenu" id="timeSubmenu">
                <a href="{{ route('admin.semesters.index') }}" class="admin-nav-link @yield('nav-semesters', '')">
                    <i class="bi bi-calendar3"></i>
                    <span>Quản lý Học kỳ</span>
                </a>
                <a href="{{ route('admin.batches.index') }}" class="admin-nav-link @yield('nav-batches', '')">
                    <i class="bi bi-diagram-3"></i>
                    <span>Quản lý Đợt đồ án</span>
                </a>
                <a href="{{ route('admin.milestones.index-all') }}" class="admin-nav-link @yield('nav-milestones', '')">
                    <i class="bi bi-flag"></i>
                    <span>Quản lý Milestones</span>
                </a>
            </div>
        </div>

        <!-- Project Management System - CẬP NHẬT ĐÚNG -->
        <div class="admin-nav-item">
            <div class="admin-nav-link" onclick="toggleSubmenu('projectSubmenu')" style="cursor: pointer;">
                <i class="bi bi-file-earmark-text"></i>
                <span>Quản lý Đồ án</span>
                <i class="bi bi-chevron-right ms-auto admin-nav-toggle" id="projectToggle"></i>
            </div>
            <div class="admin-nav-submenu" id="projectSubmenu">
                <a href="{{ route('admin.projects.index') }}" class="admin-nav-link @yield('nav-projects', '')">
                    <i class="bi bi-folder"></i>
                    <span>Danh sách Đồ án</span>
                </a>
                <a href="{{ route('admin.submissions.index') }}" class="admin-nav-link @yield('nav-submissions', '')">
                    <i class="bi bi-file-earmark-arrow-up"></i>
                    <span>Quản lý Nộp bài</span>
                </a>
                <a href="{{ route('admin.public-library.index') }}" class="admin-nav-link @yield('nav-public-library', '')">
                    <i class="bi bi-globe"></i>
                    <span>Thư viện Công khai</span>
                </a>
            </div>
        </div>

        <!-- User Management System -->
        <div class="admin-nav-item">
            <div class="admin-nav-link" onclick="toggleSubmenu('userSubmenu')" style="cursor: pointer;">
                <i class="bi bi-people"></i>
                <span>Quản lý Người dùng</span>
                <i class="bi bi-chevron-right ms-auto admin-nav-toggle" id="userToggle"></i>
            </div>
            <div class="admin-nav-submenu" id="userSubmenu">
                <a href="{{ route('admin.users.index') }}" class="admin-nav-link @yield('nav-users-list', '')">
                    <i class="bi bi-person-lines-fill"></i>
                    <span>Danh sách Users</span>
                </a>
                <a href="{{ route('admin.users.create') }}" class="admin-nav-link @yield('nav-users-create', '')">
                    <i class="bi bi-person-plus"></i>
                    <span>Tạo User mới</span>
                </a>
            </div>
        </div>

        <!-- NOTIFICATIONS - MỤC CHÍNH VỚI BADGE TRẮNG TO HỚN -->
        <div class="admin-nav-item">
            <a href="{{ route('admin.notifications.index') }}" class="admin-nav-link @yield('nav-notifications', '')">
                <i class="bi bi-bell"></i>
                <span>Thông báo hệ thống</span>
                @php
                    $unreadCount = \App\Models\Notification::where('is_read', false)->count();
                @endphp
                @if($unreadCount > 0)
                    <span class="badge bg-white text-dark rounded-pill ms-auto" style="font-size: 0.75rem; padding: 0.35em 0.6em; min-width: 1.5em; font-weight: 600;">
                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                    </span>
                @endif
            </a>
        </div>

        <!-- Communication System - CẬP NHẬT BỎ NOTIFICATIONS -->
        <div class="admin-nav-item">
            <div class="admin-nav-link" onclick="toggleSubmenu('commSubmenu')" style="cursor: pointer;">
                <i class="bi bi-chat-dots"></i>
                <span>Hệ thống Giao tiếp</span>
                <i class="bi bi-chevron-right ms-auto admin-nav-toggle" id="commToggle"></i>
            </div>
            <div class="admin-nav-submenu" id="commSubmenu">
                <a href="{{ route('admin.support.index') }}" class="admin-nav-link @yield('nav-support', '')">
                    <i class="bi bi-question-circle"></i>
                    <span>Yêu cầu Hỗ trợ</span>
                </a>
                <a href="{{ route('admin.change-requests.index') }}" class="admin-nav-link @yield('nav-change-requests', '')">
                    <i class="bi bi-arrow-left-right"></i>
                    <span>Yêu cầu Đổi GVHD</span>
                </a>
            </div>
        </div>

        <!-- Reports & Analytics -->
        <div class="admin-nav-item">
            <div class="admin-nav-link" onclick="toggleSubmenu('reportSubmenu')" style="cursor: pointer;">
                <i class="bi bi-bar-chart"></i>
                <span>Báo cáo & Thống kê</span>
                <i class="bi bi-chevron-right ms-auto admin-nav-toggle" id="reportToggle"></i>
            </div>
            <div class="admin-nav-submenu" id="reportSubmenu">
                <a href="{{ route('admin.reports.index') }}" class="admin-nav-link @yield('nav-reports-overview', '')">
                    <i class="bi bi-speedometer2"></i>
                    <span>Tổng quan</span>
                </a>
                <a href="{{ route('admin.reports.submissions') }}" class="admin-nav-link @yield('nav-reports-submissions', '')">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Báo cáo Nộp bài</span>
                </a>
                <a href="{{ route('admin.reports.grades') }}" class="admin-nav-link @yield('nav-reports-grades', '')">
                    <i class="bi bi-award"></i>
                    <span>Báo cáo Điểm số</span>
                </a>
                <a href="{{ route('admin.reports.students') }}" class="admin-nav-link @yield('nav-reports-students', '')">
                    <i class="bi bi-people"></i>
                    <span>Báo cáo Sinh viên</span>
                </a>
                <a href="{{ route('admin.reports.public-library') }}" class="admin-nav-link @yield('nav-reports-public', '')">
                    <i class="bi bi-building"></i>
                    <span>Thư viện Công khai</span>
                </a>
            </div>
        </div>

        <!-- Settings & Profile -->
        <div class="admin-nav-item">
            <a href="{{ route('admin.profile') }}" class="admin-nav-link @yield('nav-profile', '')">
                <i class="bi bi-person-gear"></i>
                <span>Cài đặt Tài khoản</span>
            </a>
        </div>

        <div class="admin-nav-item">
            <a href="{{ route('auth.logout') }}" class="admin-nav-link">
                <i class="bi bi-box-arrow-right"></i>
                <span>Đăng xuất</span>
            </a>
        </div>
    </nav>
</div>

<!-- Admin Main Content -->
<div class="admin-main-content" id="adminMainContent">
    <!-- Admin Top Header -->
    <div class="admin-top-header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Xin chào, 
                    @if(isset($user))
                        {{ $user->display_name ?? $user->username }}
                    @else
                        @yield('user-name', 'Quản trị viên')
                    @endif
                </h5>
                <small class="text-muted">
                    @if(isset($user))
                        Quản trị viên - {{ $user->department ?? "Khoa Công nghệ thông tin" }}
                    @else
                        @yield('user-role', 'Quản trị viên - Khoa Công nghệ thông tin')
                    @endif
                </small>
            </div>
            <div class="admin-user-info">
                <div class="text-end">
                    <div class="fw-bold">
                        @if(isset($user))
                            {{ str($user->display_name ?? $user->username) }}
                        @else
                            @yield('user-name', 'ADMIN')
                        @endif
                    </div>
                    <small class="text-muted">
                        @if(isset($user))
                            #{{ str_pad($user->id, 6, "0", STR_PAD_LEFT) }}
                        @else
                            @yield('user-id', 'ADM001')
                        @endif
                    </small>
                </div>
                <div class="admin-user-avatar">
                    @if(isset($user))
                        {{ strtoupper(substr($user->display_name ?? $user->username, 0, 1)) }}
                    @else
                        @yield('user-avatar', 'A')
                    @endif
                </div>
                <div class="dropdown">
                    <button class="btn btn-link text-decoration-none p-0" data-bs-toggle="dropdown">
                        <i class="bi bi-chevron-down text-muted"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('admin.profile') }}">Thông tin cá nhân</a></li>
                        <li><a class="dropdown-item" href="{{ route('auth.change-password') }}">Đổi mật khẩu</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('auth.logout') }}">Đăng xuất</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Admin Dashboard Content -->
    <div class="admin-dashboard-container">
        @yield('dashboard-content')
    </div>
</div>

<!-- Admin Floating Action Button (optional) -->
@if(!empty(trim($__env->yieldContent('show-fab'))))
<button class="admin-fab" title="@yield('fab-title', 'Thao tác nhanh')">
    <i class="@yield('fab-icon', 'bi bi-plus')"></i>
</button>
@endif

<script>
    function toggleAdminSidebar() {
        const sidebar = document.getElementById('adminSidebar');
        const mainContent = document.getElementById('adminMainContent');
        const toggleIcon = document.getElementById('adminToggleIcon');
        
        sidebar.classList.toggle('collapsed');
        mainContent.classList.toggle('expanded');
        
        // Change icon based on sidebar state
        if (sidebar.classList.contains('collapsed')) {
            toggleIcon.className = 'bi bi-chevron-right';
        } else {
            toggleIcon.className = 'bi bi-list';
        }
    }

    // Auto-collapse sidebar on mobile
    function handleAdminResize() {
        const sidebar = document.getElementById('adminSidebar');
        const mainContent = document.getElementById('adminMainContent');
        const toggleIcon = document.getElementById('adminToggleIcon');
        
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

    window.addEventListener('resize', handleAdminResize);
    handleAdminResize(); // Call on load

    // Submenu toggle functionality
    function toggleSubmenu(submenuId) {
        const submenu = document.getElementById(submenuId);
        const toggle = document.getElementById(submenuId.replace('Submenu', 'Toggle'));
        
        submenu.classList.toggle('show');
        toggle.classList.toggle('rotated');
        
        // Close other submenus
        const allSubmenus = document.querySelectorAll('.admin-nav-submenu');
        const allToggles = document.querySelectorAll('.admin-nav-toggle');
        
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

    // Auto-open submenu if current page is in that section
    document.addEventListener('DOMContentLoaded', function() {
        // Check if we're on time management pages
        const currentPath = window.location.pathname;
        
        if (currentPath.includes('/semesters') || currentPath.includes('/batches') || currentPath.includes('/milestones')) {
            toggleSubmenu('timeSubmenu');
        }
        
        // Auto-collapse all submenus when sidebar is collapsed
        document.getElementById('adminToggleBtn').addEventListener('click', function() {
            const sidebar = document.getElementById('adminSidebar');
            if (sidebar.classList.contains('collapsed')) {
                // Close all submenus when collapsing
                document.querySelectorAll('.admin-nav-submenu.show').forEach(submenu => {
                    submenu.classList.remove('show');
                });
                document.querySelectorAll('.admin-nav-toggle.rotated').forEach(toggle => {
                    toggle.classList.remove('rotated');
                });
            }
        });
    });

    // Additional admin scripts
    @yield('dashboard-scripts')
</script>

@endsection
