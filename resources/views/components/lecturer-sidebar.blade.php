<!-- Lecturer Sidebar Component -->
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
                    <span class="badge bg-white text-dark rounded-pill ms-auto">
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
