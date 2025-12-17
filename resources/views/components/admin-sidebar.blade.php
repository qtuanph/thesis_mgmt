<!-- Admin Sidebar Component -->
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
            <div class="admin-nav-link" onclick="toggleSubmenu('timeSubmenu')">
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
            <div class="admin-nav-link" onclick="toggleSubmenu('projectSubmenu')">
                <i class="bi bi-file-earmark-text"></i>
                <span>Quản lý Đồ án</span>
                <i class="bi bi-chevron-right ms-auto admin-nav-toggle" id="projectToggle"></i>
            </div>
            <div class="admin-nav-submenu" id="projectSubmenu">
                <a href="{{ route('admin.projects.index') }}" class="admin-nav-link @yield('nav-projects', '')">
                    <i class="bi bi-folder"></i>
                    <span>Danh sách Đồ án</span>
                </a>
                <a href="{{ route('admin.public-library.index') }}"
                    class="admin-nav-link @yield('nav-public-library', '')">
                    <i class="bi bi-globe"></i>
                    <span>Thư viện Công khai</span>
                </a>
                <a href="{{ route('admin.allocation.index') }}" class="admin-nav-link @yield('nav-allocation', '')">
                    <i class="bi bi-diagram-3-fill"></i>
                    <span>Phân công đồ án</span>
                </a>
            </div>
        </div>

        <!-- User Management System -->
        <div class="admin-nav-item">
            <div class="admin-nav-link" onclick="toggleSubmenu('userSubmenu')">
                <i class="bi bi-people"></i>
                <span>Quản lý Người dùng</span>
                <i class="bi bi-chevron-right ms-auto admin-nav-toggle" id="userToggle"></i>
            </div>
            <div class="admin-nav-submenu" id="userSubmenu">
                <a href="{{ route('admin.users.index') }}" class="admin-nav-link @yield('nav-users-list', '')">
                    <i class="bi bi-person-lines-fill"></i>
                    <span>Danh sách Users</span>
                </a>
                <a href="{{ route('admin.users.import') }}" class="admin-nav-link @yield('nav-users-import', '')">
                    <i class="bi bi-file-earmark-spreadsheet"></i>
                    <span>Import danh sách</span>
                </a>
            </div>
        </div>

        <!-- NOTIFICATIONS - MỤC CHÍNH VỚI BADGE TRẮNG TO HỚN -->
        <div class="admin-nav-item">
            <a href="{{ route('admin.notifications.index') }}" class="admin-nav-link @yield('nav-notifications', '')">
                <i class="bi bi-bell"></i>
                <span>Thông báo hệ thống</span>
                @php
                    $unreadCount = \App\Models\Notification::where('user_id', Auth::id())->where('is_read', false)->count();
                @endphp
                @if($unreadCount > 0)
                    <span class="badge bg-white text-dark rounded-pill ms-auto admin-nav-badge">
                        {{ $unreadCount > 99 ? '99+' : $unreadCount }}
                    </span>
                @endif
            </a>
        </div>

        <!-- Communication System - CẬP NHẬT BỎ NOTIFICATIONS -->
        <div class="admin-nav-item">
            <div class="admin-nav-link" onclick="toggleSubmenu('commSubmenu')">
                <i class="bi bi-chat-dots"></i>
                <span>Hệ thống Giao tiếp</span>
                <i class="bi bi-chevron-right ms-auto admin-nav-toggle" id="commToggle"></i>
            </div>
            <div class="admin-nav-submenu" id="commSubmenu">
                <a href="{{ route('admin.support.index') }}" class="admin-nav-link @yield('nav-support', '')">
                    <i class="bi bi-question-circle"></i>
                    <span>Yêu cầu Hỗ trợ</span>
                </a>
                <a href="{{ route('admin.change-requests.index') }}"
                    class="admin-nav-link @yield('nav-change-requests', '')">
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
                <a href="{{ route('admin.reports.submissions') }}"
                    class="admin-nav-link @yield('nav-reports-submissions', '')">
                    <i class="bi bi-file-earmark-bar-graph"></i>
                    <span>Báo cáo Nộp bài</span>
                </a>
                <a href="{{ route('admin.reports.grades') }}" class="admin-nav-link @yield('nav-reports-grades', '')">
                    <i class="bi bi-award"></i>
                    <span>Báo cáo Điểm số</span>
                </a>
                <a href="{{ route('admin.reports.students') }}"
                    class="admin-nav-link @yield('nav-reports-students', '')">
                    <i class="bi bi-people"></i>
                    <span>Báo cáo Sinh viên</span>
                </a>
                <a href="{{ route('admin.reports.public-library') }}"
                    class="admin-nav-link @yield('nav-reports-public', '')">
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