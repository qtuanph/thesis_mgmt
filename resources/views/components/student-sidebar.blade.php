<!-- Student Sidebar Component (shared app-* classes) -->
<div class="app-sidebar" id="studentSidebar">
    <div class="app-sidebar-header">
        <div class="d-flex align-items-center justify-content-between w-100">
            <div class="app-logo-icon">CSE</div>
            <button class="app-toggle-btn" id="studentToggleBtn" onclick="toggleStudentSidebar()">
                <i class="bi bi-list" id="studentToggleIcon"></i>
            </button>
        </div>
    </div>

    <nav class="app-nav-menu">
        <div class="app-nav-item">
            <a href="{{ route('student.dashboard') }}" class="app-nav-link @yield('nav-dashboard', '')">
                <i class="bi bi-house-door"></i>
                <span>Trang chủ</span>
            </a>
        </div>

        <div class="app-nav-item">
            <a href="{{ route('student.batches.index') }}" class="app-nav-link @yield('nav-batches', '')">
                <i class="bi bi-calendar-event"></i>
                <span>Thông tin các đợt</span>
            </a>
        </div>

        <div class="app-nav-item">
            <a href="{{ route('student.register.index') }}" class="app-nav-link @yield('nav-register', '')">
                <i class="bi bi-pen"></i>
                <span>Đăng ký làm đồ án</span>
            </a>
        </div>

        <!-- Project submenu -->
        <div class="app-nav-item">
            <div class="app-nav-link cursor-pointer" onclick="toggleStudentSubmenu('studentProjectSubmenu')">
                <i class="bi bi-file-earmark-text"></i>
                <span>Quản lý Đồ án</span>
                <i class="bi bi-chevron-right ms-auto app-nav-toggle" id="studentProjectToggle"></i>
            </div>
            <div class="app-nav-submenu" id="studentProjectSubmenu">
                <a href="{{ route('student.submissions.index', ['type' => 'proposal']) }}" class="app-nav-link @yield('nav-proposals', '')">
                    <i class="bi bi-file-earmark-word"></i>
                    <span>Nộp Đề cương</span>
                </a>
                <a href="{{ route('student.submissions.index', ['type' => 'progress']) }}" class="app-nav-link @yield('nav-progress', '')">
                    <i class="bi bi-graph-up"></i>
                    <span>Nộp Báo cáo Tiến độ</span>
                </a>
                <a href="{{ route('student.submissions.index', ['type' => 'final']) }}" class="app-nav-link @yield('nav-final', '')">
                    <i class="bi bi-file-earmark-arrow-up"></i>
                    <span>Nộp Đồ án</span>
                </a>
            </div>
        </div>

        <div class="app-nav-item">
            <a href="{{ route('student.project') }}" class="app-nav-link @yield('nav-project', '')">
                <i class="bi bi-diagram-3"></i>
                <span>Đồ án của tôi</span>
            </a>
        </div>

        <div class="app-nav-item">
            <a href="{{ route('student.search.topics') }}" class="app-nav-link @yield('nav-topics', '')">
                <i class="bi bi-search"></i>
                <span>Tìm kiếm đề tài</span>
            </a>
        </div>

        <div class="app-nav-item">
            <a href="{{ route('student.supervisors.index') }}" class="app-nav-link @yield('nav-supervisors', '')">
                <i class="bi bi-person-video2"></i>
                <span>Giảng viên hướng dẫn</span>
            </a>
        </div>

        <div class="app-nav-item">
            <a href="{{ route('student.support.index') }}" class="app-nav-link @yield('nav-support', '')">
                <i class="bi bi-question-circle"></i>
                <span>Yêu cầu hỗ trợ</span>
            </a>
        </div>

        <div class="app-nav-item">
            <a href="{{ route('student.notifications.index') }}" class="app-nav-link @yield('nav-notifications', '')">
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

        <div class="app-nav-item">
            <a href="{{ route('student.profile') }}" class="app-nav-link @yield('nav-profile', '')">
                <i class="bi bi-person-gear"></i>
                <span>Cài đặt</span>
            </a>
        </div>
        <div class="app-nav-item">
            <a href="{{ route('auth.logout') }}" class="app-nav-link">
                <i class="bi bi-box-arrow-right"></i>
                <span>Đăng xuất</span>
            </a>
        </div>
    </nav>
</div>

<script>
function toggleStudentSidebar(){
  const sidebar=document.getElementById('studentSidebar');
  const main=document.getElementById('studentMainContent');
  const icon=document.getElementById('studentToggleIcon');
  sidebar.classList.toggle('collapsed');
  main.classList.toggle('expanded');
  icon.className = sidebar.classList.contains('collapsed') ? 'bi bi-chevron-right' : 'bi bi-list';
}
function toggleStudentSubmenu(id){
  const submenu=document.getElementById(id);
  const toggle=document.getElementById('studentProjectToggle');
  submenu.classList.toggle('show');
  toggle.classList.toggle('rotated');
}
</script>
