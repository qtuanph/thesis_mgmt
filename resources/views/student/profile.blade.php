{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\student\profile.blade.php --}}
@extends('layouts.student_layout')

@section('page-title', 'Profile - Sinh viên')
@section('nav-profile', 'active')

@section('dashboard-content')

<!-- Page Title -->
<div class="page-header">
    <h1>
        <i class="bi bi-person-circle me-2 text-brand"></i>Thông tin cá nhân
    </h1>
    <div class="breadcrumb-text">Xem thông tin tài khoản và đồ án của bạn</div>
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
        <div class="card-clean">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-person-gear me-2"></i>Thông tin sinh viên</div>
            </div>
            <div class="card-body">
                
                <div class="row g-4">
                    <!-- Basic Information -->
                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted small">TÊN ĐĂNG NHẬP / MÃ SINH VIÊN</label>
                        <div class="p-3 bg-light rounded-3 border">
                            <i class="bi bi-person me-2 text-primary"></i>
                            <strong>{{ $user->username }}</strong>
                            <small class="d-block text-muted mt-1">Vừa là tên đăng nhập, vừa là mã sinh viên</small>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted small">EMAIL</label>
                        <div class="p-3 bg-light rounded-3 border">
                            <i class="bi bi-envelope me-2 text-primary"></i>
                            {{ $user->email ?? 'Chưa cập nhật' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted small">TÊN HIỂN THỊ</label>
                        <div class="p-3 bg-light rounded-3 border">
                            <i class="bi bi-card-text me-2 text-primary"></i>
                            {{ $user->display_name ?? 'Chưa cập nhật' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted small">SỐ ĐIỆN THOẠI</label>
                        <div class="p-3 bg-light rounded-3 border">
                            <i class="bi bi-telephone me-2 text-primary"></i>
                            {{ $user->phone ?? 'Chưa cập nhật' }}
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted small">VAI TRÒ</label>
                        <div class="p-3 bg-light rounded-3 border">
                            <i class="bi bi-shield-check me-2 text-success"></i>
                            <span class="badge-simple">{{ ucfirst($profileData['role_name']) }}</span>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold text-muted small">LỚP - NGÀNH</label>
                        <div class="p-3 bg-light rounded-3 border">
                            <i class="bi bi-building me-2 text-primary"></i>
                            {{ $user->formatted_department }}
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-4 pt-3 border-top">
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('auth.change-password') }}" class="btn btn-primary-clean">
                            <i class="bi bi-key me-1"></i>Đổi mật khẩu
                        </a>
                        <a href="{{ route('student.dashboard') }}" class="btn btn-secondary-clean">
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
        <!-- Project Information -->
        @if($profileData['project_info'])
            <div class="card-clean mb-4">
                <div class="card-header-clean">
                    <div class="section-title"><i class="bi bi-diagram-3 me-2"></i>Thông tin đồ án</div>
                </div>
                <div class="card-body">
                    <h6 class="fw-bold text-primary">{{ $profileData['project_info']->title }}</h6>
                    <p class="text-muted small mb-2">Mã đồ án: {{ $profileData['project_info']->code }}</p>
                    
                    <!-- HIỂN THỊ CẢ 2 GIẢNG VIÊN HƯỚNG DẪN -->
                    <div class="mb-2">
                        <strong>GVHD 1:</strong> 
                        @if($profileData['project_info']->supervisor1)
                            {{ $profileData['project_info']->supervisor1->display_name ?? $profileData['project_info']->supervisor1->username }}
                        @else
                            <span class="text-muted">Chưa phân công</span>
                        @endif
                    </div>
                    
                    <div class="mb-2">
                        <strong>GVHD 2:</strong> 
                        @if($profileData['project_info']->supervisor2)
                            {{ $profileData['project_info']->supervisor2->display_name ?? $profileData['project_info']->supervisor2->username }}
                        @else
                            <span class="text-muted">Không có</span>
                        @endif
                    </div>
                    
                    @if($profileData['semester_info'])
                        <p class="mb-2"><strong>Học kỳ:</strong> {{ $profileData['semester_info']->name }}</p>
                    @endif
                    
                    <span class="badge bg-{{ $profileData['project_info']->status == 'in_progress' ? 'primary' : 'secondary' }}">
                        {{ ucfirst($profileData['project_info']->status) }}
                    </span>
                    
                    <div class="mt-3">
                        <a href="{{ route('student.project') }}" class="btn btn-secondary-clean btn-sm w-100">
                            <i class="bi bi-eye me-1"></i>Xem chi tiết đồ án
                        </a>
                    </div>
                </div>
            </div>
        @else
            <div class="card-clean mb-4">
                <div class="card-body text-center py-5">
                    <i class="bi bi-diagram-3 text-muted icon-3rem"></i>
                    <h6 class="text-muted mt-3">Chưa có đồ án</h6>
                    <p class="text-muted small">Bạn chưa được phân công đồ án nào</p>
                </div>
            </div>
        @endif

        <!-- Quick Stats -->
        <div class="card-clean mb-4">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-bar-chart me-2"></i>Thống kê nhanh</div>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span>Đồ án hiện tại:</span>
                    <strong>{{ $profileData['project_info'] ? 1 : 0 }}</strong>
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
                    <a href="{{ route('student.notifications.index') }}" class="btn btn-secondary-clean btn-sm w-100">
                        <i class="bi bi-bell me-1"></i>Xem thông báo
                    </a>
                </div>
            </div>
        </div>

        <!-- Account Info -->
        <div class="card-clean">
            <div class="card-header-clean">
                <div class="section-title"><i class="bi bi-info-circle me-2"></i>Thông tin tài khoản</div>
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