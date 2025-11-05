@extends('layouts.layout')

@section('title', View::yieldContent('page-title', 'Dashboard - Giảng viên'))

@section('content')

<style>
    :root {
        --lecturer-green: #28a745;
        --lecturer-dark-green: #218838;
        --light-green: #d4edda;
        --sidebar-width: 280px;
        --sidebar-collapsed-width: 70px;
    }

    body {
        background: #f8f9fa;
        overflow-x: hidden;
    }

    /* Lecturer Sidebar */
    .lecturer-sidebar {
        position: fixed;
        top: 0;
        left: 0;
        height: 100vh;
        width: var(--sidebar-width);
        background: linear-gradient(180deg, var(--lecturer-green) 0%, var(--lecturer-dark-green) 100%);
        color: white;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1000;
        overflow-y: auto;
    }

    .lecturer-sidebar.collapsed {
        width: var(--sidebar-collapsed-width);
    }

    .lecturer-sidebar-header {
        padding: 15px 15px;
        border-bottom: 1px solid rgba(255,255,255,0.1);
        min-height: 60px;
    }

    .lecturer-sidebar.collapsed .lecturer-sidebar-header .lecturer-logo-icon {
        margin: 0 auto;
    }

    .lecturer-logo-icon {
        width: 35px;
        height: 35px;
        background: white;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--lecturer-green);
        font-weight: bold;
        font-size: 14px;
        flex-shrink: 0;
    }

    .lecturer-toggle-btn {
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

    .lecturer-toggle-btn:hover {
        background: rgba(255,255,255,0.1);
    }

    /* Lecturer Navigation */
    .lecturer-nav-menu {
        padding: 5px 0;
    }

    .lecturer-nav-item {
        margin: 2px 15px;
    }

    .lecturer-nav-link {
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

    .lecturer-nav-link:hover {
        background: rgba(255,255,255,0.1);
        color: white;
    }

    .lecturer-nav-link.active {
        background: rgba(255,255,255,0.15);
        color: white;
    }

    .lecturer-nav-link i {
        font-size: 18px;
        width: 20px;
        flex-shrink: 0;
        text-align: center;
    }

    /* Collapsed lecturer sidebar styles */
    .lecturer-sidebar.collapsed .lecturer-nav-menu {
        padding: 5px 0;
    }

    .lecturer-sidebar.collapsed .lecturer-nav-item {
        margin: 1px 5px;
    }

    .lecturer-sidebar.collapsed .lecturer-nav-link {
        padding: 10px 5px;
        justify-content: center;
        gap: 0;
    }

    .lecturer-sidebar.collapsed .lecturer-nav-link span {
        opacity: 0;
        width: 0;
        overflow: hidden;
        transition: all 0.15s ease;
        display: none;
    }

    .lecturer-sidebar.collapsed .lecturer-nav-link i {
        width: auto;
    }

    /* Lecturer Main Content */
    .lecturer-main-content {
        margin-left: var(--sidebar-width);
        transition: margin-left 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        min-height: 100vh;
        background: #f8f9fa;
    }

    .lecturer-main-content.expanded {
        margin-left: var(--sidebar-collapsed-width);
    }

    .lecturer-top-header {
        background: white;
        padding: 20px 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        margin-bottom: 30px;
    }

    .lecturer-user-info {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-left: auto;
    }

    .lecturer-user-avatar {
        width: 40px;
        height: 40px;
        background: linear-gradient(135deg, var(--lecturer-green) 0%, var(--lecturer-dark-green) 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
    }

    /* Lecturer Dashboard Content */
    .lecturer-dashboard-container {
        padding: 0 30px 30px;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .lecturer-sidebar {
            width: var(--sidebar-collapsed-width);
        }

        .lecturer-main-content {
            margin-left: var(--sidebar-collapsed-width);
        }

        .lecturer-dashboard-container {
            padding: 0 15px 15px;
        }

        .lecturer-top-header {
            padding: 15px;
        }
    }

    /* Lecturer Floating Action Button */
    .lecturer-fab {
        position: fixed;
        bottom: 30px;
        right: 30px;
        width: 56px;
        height: 56px;
        background: var(--lecturer-green);
        color: white;
        border: none;
        border-radius: 50%;
        font-size: 24px;
        box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
        cursor: pointer;
        transition: all 0.3s ease;
        z-index: 999;
    }

    .lecturer-fab:hover {
        background: #218838;
        transform: translateY(-2px);
        box-shadow: 0 12px 35px rgba(40, 167, 69, 0.4);
    }

    /* Badge styles cho notification - CẬP NHẬT TO HƠN VÀ TRẮNG */
    .lecturer-nav-link .badge {
        font-size: 0.75rem !important;
        padding: 0.35em 0.6em !important;
        min-width: 1.5em !important;
        font-weight: 600 !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }
</style>

<!-- Lecturer Sidebar -->
<div class="lecturer-sidebar" id="lecturerSidebar">
    <div class="lecturer-sidebar-header">
        <div class="d-flex align-items-center justify-content-between w-100">
            <div class="lecturer-logo-icon">LEC</div>
            <button class="lecturer-toggle-btn" id="lecturerToggleBtn" onclick="toggleLecturerSidebar()">
                <i class="bi bi-list" id="lecturerToggleIcon"></i>
            </button>
        </div>
    </div>

    <nav class="lecturer-nav-menu">
        <div class="lecturer-nav-item">
            <a href="{{ route('lecturer.dashboard') }}" class="lecturer-nav-link @yield('nav-dashboard', '')">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </div>

        <div class="lecturer-nav-item">
            <a href="{{ route('lecturer.students') }}" class="lecturer-nav-link @yield('nav-students', '')">
                <i class="bi bi-people"></i>
                <span>Sinh viên được giám sát</span>
            </a>
        </div>

        <div class="lecturer-nav-item">
            <a href="{{ route('lecturer.support.index') }}" class="lecturer-nav-link @yield('nav-support', '')">
                <i class="bi bi-question-circle"></i>
                <span>Hỗ trợ sinh viên</span>
            </a>
        </div>

        <div class="lecturer-nav-item">
            <a href="{{ route('lecturer.notifications.index') }}" class="lecturer-nav-link @yield('nav-notifications', '')">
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

        <div class="lecturer-nav-item">
            <a href="{{ route('lecturer.profile') }}" class="lecturer-nav-link @yield('nav-profile', '')">
                <i class="bi bi-person-gear"></i>
                <span>Cài đặt Tài khoản</span>
            </a>
        </div>

        <div class="lecturer-nav-item">
            <a href="{{ route('auth.logout') }}" class="lecturer-nav-link">
                <i class="bi bi-box-arrow-right"></i>
                <span>Đăng xuất</span>
            </a>
        </div>
    </nav>
</div>

<!-- Lecturer Main Content -->
<div class="lecturer-main-content" id="lecturerMainContent">
    <!-- Lecturer Top Header -->
    <div class="lecturer-top-header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Xin chào, 
                    @if(isset($user))
                        {{ $user->display_name ?? $user->username }}
                    @else
                        @yield('user-name', 'Giảng viên')
                    @endif
                </h5>
                <small class="text-muted">
                    @if(isset($user))
                        Giảng viên - {{ $user->department ?? "Khoa Công nghệ thông tin" }}
                    @else
                        @yield('user-role', 'Giảng viên - Khoa Công nghệ thông tin')
                    @endif
                </small>
            </div>
            <div class="lecturer-user-info">
                <div class="text-end">
                    <div class="fw-bold">
                        @if(isset($user))
                            {{ $user->display_name ?? $user->username }}
                        @else
                            @yield('user-name', 'LECTURER')
                        @endif
                    </div>
                    <small class="text-muted">
                        @if(isset($user))
                            #{{ str_pad($user->id, 6, "0", STR_PAD_LEFT) }}
                        @else
                            @yield('user-id', 'LEC001')
                        @endif
                    </small>
                </div>
                <div class="lecturer-user-avatar">
                    @if(isset($user))
                        {{ strtoupper(substr($user->display_name ?? $user->username, 0, 1)) }}
                    @else
                        @yield('user-avatar', 'L')
                    @endif
                </div>
                <div class="dropdown">
                    <button class="btn btn-link text-decoration-none p-0" data-bs-toggle="dropdown">
                        <i class="bi bi-chevron-down text-muted"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('lecturer.profile') }}">Thông tin cá nhân</a></li>
                        <li><a class="dropdown-item" href="{{ route('auth.change-password') }}">Đổi mật khẩu</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('auth.logout') }}">Đăng xuất</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- Lecturer Dashboard Content -->
    <div class="lecturer-dashboard-container">
        @yield('dashboard-content')
    </div>
</div>

<!-- Lecturer Floating Action Button (optional) -->
@if(!empty(trim($__env->yieldContent('show-fab'))))
<button class="lecturer-fab" title="@yield('fab-title', 'Thao tác nhanh')">
    <i class="@yield('fab-icon', 'bi bi-plus')"></i>
</button>
@endif

<script>
    function toggleLecturerSidebar() {
        const sidebar = document.getElementById('lecturerSidebar');
        const mainContent = document.getElementById('lecturerMainContent');
        const toggleIcon = document.getElementById('lecturerToggleIcon');
        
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
    function handleLecturerResize() {
        const sidebar = document.getElementById('lecturerSidebar');
        const mainContent = document.getElementById('lecturerMainContent');
        const toggleIcon = document.getElementById('lecturerToggleIcon');
        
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

    window.addEventListener('resize', handleLecturerResize);
    handleLecturerResize(); // Call on load

    // Additional lecturer scripts
    @yield('dashboard-scripts')
</script>

@endsection

