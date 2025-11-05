@extends('layouts.layout')

@section('title', View::yieldContent('page-title', 'Dashboard - Giảng viên'))

@section('extra-styles')
    <link rel="stylesheet" href="{{ asset('css/lecturer.css') }}">
@endsection

@section('content')

<!-- Lecturer Sidebar (Component) -->
<x-lecturer-sidebar />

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
                        Giảng viên - {{ $user->department ?? 'Khoa Công nghệ thông tin' }}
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
                            #{{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}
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
        
        if (sidebar.classList.contains('collapsed')) {
            toggleIcon.className = 'bi bi-chevron-right';
        } else {
            toggleIcon.className = 'bi bi-list';
        }
    }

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
    handleLecturerResize();

    @yield('dashboard-scripts')
</script>

@endsection