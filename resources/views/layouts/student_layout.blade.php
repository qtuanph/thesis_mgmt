@extends('layouts.layout')

@section('title', View::yieldContent('page-title', 'Dashboard - Sinh viên'))

@section('extra-styles')
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
@endsection


@section('content')

<!-- Student Sidebar (Component) -->
<x-student-sidebar />

<!-- Main Content -->
<div class="app-main-content" id="studentMainContent">
    <!-- Top Header -->
    <div class="app-top-header">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <h5 class="mb-0">Xin chào,
                    {{ (isset($user) && $user) ? ($user->display_name ?? $user->username) : (Auth::user()->display_name ?? Auth::user()->username) }}
                </h5>
                <small class="text-muted">
                    Sinh viên - {{ (isset($user) && $user) ? ($user->formatted_department) : (Auth::user()->formatted_department) }}
                </small>
            </div>
            <div class="app-user-info">
                <div class="text-end">
                    <div class="fw-bold">
                        {{ (isset($user) && $user) ? ($user->display_name ?? $user->username) : (Auth::user()->display_name ?? Auth::user()->username) }}
                    </div>
                    <small class="text-muted">
                        #{{ (isset($user) && $user) ? $user->username : Auth::user()->username }}
                    </small>
                </div>
                <div class="app-user-avatar">
                    {{ strtoupper(substr((isset($user) && $user) ? ($user->display_name ?? $user->username) : (Auth::user()->display_name ?? Auth::user()->username), 0, 1)) }}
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
    <div class="app-dashboard-container">
        @yield('dashboard-content')
    </div>
</div>

@if(!empty(trim($__env->yieldContent('show-fab'))))
<button class="app-fab" title="@yield('fab-title', 'Thông báo')">
    <i class="@yield('fab-icon', 'bi bi-bell')"></i>
    </button>
@endif

@endsection
