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
                            Quản trị viên - {{ $user->major ?? "Khoa Công nghệ thông tin" }}
                        @else
                            @yield('user-role', 'Quản trị viên - Khoa Công nghệ thông tin')
                        @endif
                    </small>
                </div>
                <div class="app-user-info">
                    <!-- Notification Dropdown -->
                    <div class="dropdown">
                        <button class="btn btn-link text-secondary position-relative p-2 me-3" data-bs-toggle="dropdown"
                            aria-expanded="false">
                            <i class="bi bi-bell fs-5"></i>
                            @if(Auth::user()->unreadNotifications->count() > 0)
                                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                    style="font-size: 0.65rem;">
                                    {{ Auth::user()->unreadNotifications->count() > 9 ? '9+' : Auth::user()->unreadNotifications->count() }}
                                </span>
                            @endif
                        </button>
                        <div class="dropdown-menu dropdown-menu-end shadow-sm border border-light p-0"
                            style="width: 340px;">
                            <div class="d-flex justify-content-between align-items-center p-3 border-bottom bg-light">
                                <h6 class="mb-0 fw-bold">Thông báo</h6>
                                <div class="d-flex gap-2 align-items-center">
                                    <form action="{{ route('admin.notifications.destroy-all') }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="btn btn-link text-danger p-0 text-decoration-none fw-semibold"
                                            style="font-size: 0.8rem;"
                                            onclick="return confirm('Bạn chắc chắn muốn xóa tất cả thông báo?')">Xóa
                                            hết</button>
                                    </form>
                                    <span class="text-muted opacity-50">|</span>
                                    <form action="{{ route('admin.notifications.mark-all-read') }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-link text-primary p-0 text-decoration-none fw-semibold"
                                            style="font-size: 0.8rem;">Đọc hết</button>
                                    </form>
                                </div>
                            </div>
                            <div style="max-height: 400px; overflow-y: auto;">
                                @forelse(Auth::user()->notifications()->latest()->take(5)->get() as $notification)
                                    <div class="dropdown-item p-3 border-bottom {{ !$notification->is_read ? 'bg-primary-subtle' : '' }}"
                                        style="white-space: normal;">
                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                            <a href="{{ route('admin.notifications.show', $notification->id) }}"
                                                class="text-decoration-none text-dark flex-grow-1">
                                                <div class="fw-bold small mb-1">{{ $notification->title }}</div>
                                                <div class="text-muted small text-truncate" style="max-width: 220px;">
                                                    {{ $notification->message }}
                                                </div>
                                                <div class="text-muted mt-1" style="font-size: 0.7rem;">
                                                    {{ $notification->created_at->diffForHumans() }}
                                                </div>
                                            </a>
                                            <form action="{{ route('admin.notifications.destroy', $notification->id) }}"
                                                method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="btn btn-sm btn-light text-danger border-0 rounded-circle text-center p-0"
                                                    style="width: 24px; height: 24px; line-height: 24px;"
                                                    onclick="return confirm('Xóa thông báo này?')" title="Xóa">
                                                    <i class="bi bi-x"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-5 text-muted">
                                        <i class="bi bi-bell-slash fs-2 mb-2 d-block opacity-50"></i>
                                        <span class="small">Không có thông báo mới</span>
                                    </div>
                                @endforelse
                            </div>
                            <div class="text-center p-2 bg-light border-top">
                                <a href="{{ route('admin.notifications.index') }}"
                                    class="small fw-bold text-decoration-none text-primary">Xem tất cả thông báo <i
                                        class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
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
                            <li>
                                <hr class="dropdown-divider">
                            </li>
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
        window.toggleAdminSidebar = function () {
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

        window.toggleSubmenu = function (submenuId) {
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
        document.addEventListener('DOMContentLoaded', function () {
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
                toggleBtn.addEventListener('click', function () {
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