@extends('layouts.layout')

@section('title', View::yieldContent('page-title', 'Dashboard - Quản trị viên'))

@section('extra-styles')
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
@endsection


@section('content')

<!-- Admin Sidebar (Component) -->
<x-admin-sidebar />

<!-- Admin Main Content -->
<div class="app-main-content" id="adminMainContent">
    <!-- Admin Top Header -->
    <div class="app-top-header">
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
            <div class="app-user-info">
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
                <div class="app-user-avatar">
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
    <div class="app-dashboard-container">
        @yield('dashboard-content')
    </div>
</div>

<!-- Admin Floating Action Button (optional) -->
@if(!empty(trim($__env->yieldContent('show-fab'))))
<button class="app-fab" title="@yield('fab-title', 'Thao tác nhanh')">
    <i class="@yield('fab-icon', 'bi bi-plus')"></i>
</button>
@endif

<!-- Admin rotate device overlay (mobile portrait) -->
<div class="rotate-overlay">
    <div>
        <div class="icon"><i class="bi bi-phone-landscape"></i></div>
        <div class="title">Vui lòng xoay ngang thiết bị</div>
        <div class="desc">Giao diện quản trị tối ưu cho màn hình ngang trên điện thoại.</div>
    </div>
    <div class="mt-3 text-muted fs-0875">Nếu vẫn thấy màn hình này, hãy tắt khóa xoay màn hình trên thiết bị.</div>
 </div>

<script>
    // ==================== GLOBAL SIDEBAR FUNCTIONS ====================
    // Define these functions immediately to ensure they're available when sidebar loads
    window.toggleAdminSidebar = function() {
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
    };

    window.toggleSubmenu = function(submenuId) {
        const submenu = document.getElementById(submenuId);
        const toggle = document.getElementById(submenuId.replace('Submenu', 'Toggle'));
        
        if (!submenu || !toggle) return;
        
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
    };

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

    // Initialize on DOM ready
    document.addEventListener('DOMContentLoaded', function() {
        // Auto-collapse sidebar check
        handleAdminResize();
        
        // Check if we're on time management pages
        const currentPath = window.location.pathname;
        
        if (currentPath.includes('/semesters') || currentPath.includes('/batches') || currentPath.includes('/milestones')) {
            window.toggleSubmenu('timeSubmenu');
        }
        
        if (currentPath.includes('/admin/projects')) {
            window.toggleSubmenu('projectSubmenu');
        }
        
        if (currentPath.includes('/admin/users') || currentPath.includes('/admin/roles')) {
            window.toggleSubmenu('userSubmenu');
        }
        
        // Auto-collapse all submenus when sidebar is collapsed
        const toggleBtn = document.getElementById('adminToggleBtn');
        if (toggleBtn) {
            toggleBtn.addEventListener('click', function() {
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
        }
    });

    // Additional admin scripts from individual pages
    @yield('dashboard-scripts')
</script>

@endsection
