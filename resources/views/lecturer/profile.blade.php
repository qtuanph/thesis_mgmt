{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\lecturer\profile.blade.php --}}
@extends('layouts.lecturer_dashboard')

@section('page-title', 'Profile - Giảng viên')
@section('nav-profile', 'active')

@section('dashboard-content')

<!-- Page Title -->
<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #28a745;">
        <i class="bi bi-person-circle me-3"></i>THÔNG TIN CÁ NHÂN
    </h1>
    <p class="lead text-muted">Xem thông tin tài khoản và dự án giám sát</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <!-- Main Profile Info -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); border-radius: 15px 15px 0 0;">
                <h5 class="card-title text-white mb-0">
                    <i class="bi bi-person-gear me-2"></i>Thông tin giảng viên
                </h5>
            </div>
            <div class="card-body p-4">
                
                <div class="row g-4">
                    <!-- Basic Information -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted small">TÊN ĐĂNG NHẬP</label>
                        <div class="p-3 bg-light rounded-3 border">
                            <i class="bi bi-person me-2 text-success"></i>
                            <strong>{{ $user->username }}</strong>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted small">EMAIL</label>
                        <div class="p-3 bg-light rounded-3 border">
                            <i class="bi bi-envelope me-2 text-success"></i>
                            {{ $user->email ?? 'Chưa cập nhật' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted small">TÊN HIỂN THỊ</label>
                        <div class="p-3 bg-light rounded-3 border">
                            <i class="bi bi-card-text me-2 text-success"></i>
                            {{ $user->display_name ?? 'Chưa cập nhật' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted small">SỐ ĐIỆN THOẠI</label>
                        <div class="p-3 bg-light rounded-3 border">
                            <i class="bi bi-telephone me-2 text-success"></i>
                            {{ $user->phone ?? 'Chưa cập nhật' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted small">VAI TRÒ</label>
                        <div class="p-3 bg-light rounded-3 border">
                            <i class="bi bi-shield-check me-2 text-warning"></i>
                            <span class="badge" style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); font-size: 12px;">
                                {{ ucfirst($profileData['role_name']) }}
                            </span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted small">KHOA/PHÒNG BAN</label>
                        <div class="p-3 bg-light rounded-3 border">
                            <i class="bi bi-building me-2 text-success"></i>
                            {{ $user->department ?? 'Chưa cập nhật' }}
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-4 pt-3 border-top">
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('auth.change-password') }}" class="btn btn-outline-primary">
                            <i class="bi bi-key me-1"></i>Đổi mật khẩu
                        </a>
                        <a href="{{ route('lecturer.dashboard') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left me-1"></i>Quay lại Dashboard
                        </a>
                    </div>
                    
                    <div class="alert alert-info mt-3">
                        <i class="bi bi-info-circle me-2"></i>
                        <strong>Lưu ý:</strong> Để cập nhật thông tin cá nhân, vui lòng liên hệ quản trị viên hệ thống.
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Supervised Projects Summary -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); border-radius: 15px 15px 0 0;">
                <h6 class="card-title text-white mb-0">
                    <i class="bi bi-diagram-3 me-2"></i>Dự án giám sát
                </h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Tổng số dự án:</span>
                    <strong>{{ $profileData['total_students'] }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Đang thực hiện:</span>
                    <strong>{{ $profileData['supervised_projects']->where('status', 'in_progress')->count() }}</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Hoàn thành:</span>
                    <strong>{{ $profileData['supervised_projects']->where('status', 'completed')->count() }}</strong>
                </div>
                
                @if($profileData['total_students'] > 0)
                    <div class="mt-3">
                        <a href="{{ route('lecturer.students') }}" class="btn btn-outline-success btn-sm w-100">
                            <i class="bi bi-eye me-1"></i>Xem danh sách sinh viên
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); border-radius: 15px 15px 0 0;">
                <h6 class="card-title text-white mb-0">
                    <i class="bi bi-bar-chart me-2"></i>Thống kê nhanh
                </h6>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Sinh viên giám sát:</span>
                    <strong>{{ $profileData['total_students'] }}</strong>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span>Thông báo chưa đọc:</span>
                    <strong>{{ $user->notifications->count() }}</strong>
                </div>
                <div class="d-flex justify-content-between">
                    <span>Ngày tham gia:</span>
                    <strong>{{ $user->created_at->format('d/m/Y') }}</strong>
                </div>
                
                <div class="mt-3">
                    <a href="{{ route('lecturer.notifications.index') }}" class="btn btn-outline-info btn-sm w-100">
                        <i class="bi bi-bell me-1"></i>Xem thông báo
                    </a>
                </div>
            </div>
        </div>

        <!-- Account Info -->
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #218838 100%); border-radius: 15px 15px 0 0;">
                <h6 class="card-title text-white mb-0">
                    <i class="bi bi-info-circle me-2"></i>Thông tin tài khoản
                </h6>
            </div>
            <div class="card-body">
                <div class="small text-muted">
                    <div class="d-flex justify-content-between mb-2">
                        <span>ID tài khoản:</span>
                        <strong>#{{ str_pad($user->id, 6, '0', STR_PAD_LEFT) }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Ngày tạo:</span>
                        <strong>{{ $user->created_at->format('d/m/Y') }}</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Cập nhật cuối:</span>
                        <strong>{{ $user->updated_at ? $user->updated_at->format('d/m/Y H:i') : 'Chưa có' }}</strong>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Trạng thái:</span>
                        <span class="badge bg-success">Active</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection