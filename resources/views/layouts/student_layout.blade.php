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
                        Sinh viên -
                        {{ (isset($user) && $user) ? ($user->formatted_department) : (Auth::user()->formatted_department) }}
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
                                    <form action="{{ route('student.notifications.destroy-all') }}" method="POST"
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
                                    <form action="{{ route('student.notifications.mark-all-read') }}" method="POST"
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
                                    <div class="dropdown-item p-3 border-bottom {{ !$notification->read_at ? 'bg-primary-subtle' : '' }}"
                                        style="white-space: normal;">
                                        <div class="d-flex justify-content-between align-items-start gap-2">
                                            <a href="{{ route('student.notifications.show', $notification->id) }}"
                                                class="text-decoration-none text-dark flex-grow-1">
                                                <div class="fw-bold small mb-1">{{ $notification->title }}</div>
                                                <div class="text-muted small text-truncate" style="max-width: 220px;">
                                                    {{ $notification->message }}
                                                </div>
                                                <div class="text-muted mt-1" style="font-size: 0.7rem;">
                                                    {{ $notification->created_at->diffForHumans() }}
                                                </div>
                                            </a>
                                            <form action="{{ route('student.notifications.destroy', $notification->id) }}"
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
                                <a href="{{ route('student.notifications.index') }}"
                                    class="small fw-bold text-decoration-none text-primary">Xem tất cả thông báo <i
                                        class="bi bi-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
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
                            <li>
                                <hr class="dropdown-divider">
                            </li>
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