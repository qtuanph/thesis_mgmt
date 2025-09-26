{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\admin\profile.blade.php --}}
@extends('layouts.admin_dashboard')

@section('page-title', 'Profile - Quản trị viên')
@section('nav-profile', 'active')

@section('dashboard-content')

<!-- Page Title -->
<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #dc3545;">
        <i class="bi bi-person-gear me-3"></i>QUẢN LÝ THÔNG TIN ADMIN
    </h1>
    <p class="lead text-muted">Cập nhật thông tin tài khoản quản trị viên</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <!-- Main Profile Form -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h5 class="card-title text-white mb-0">
                    <i class="bi bi-shield-gear me-2"></i>Thông tin quản trị viên
                </h5>
            </div>
            <div class="card-body p-4">
                
                <form action="{{ route('admin.profile.update') }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tên đăng nhập</label>
                            <input type="text" class="form-control" value="{{ $user->username }}" readonly>
                            <small class="text-muted">Tên đăng nhập không thể thay đổi</small>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="display_name" class="form-label fw-semibold">Tên hiển thị</label>
                            <input type="text" class="form-control @error('display_name') is-invalid @enderror" 
                                   id="display_name" name="display_name" value="{{ old('display_name', $user->display_name) }}">
                            @error('display_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label fw-semibold">Số điện thoại</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="department" class="form-label fw-semibold">Phòng ban/Khoa</label>
                            <input type="text" class="form-control @error('department') is-invalid @enderror" 
                                   id="department" name="department" value="{{ old('department', $user->department) }}">
                            @error('department')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Vai trò</label>
                            <input type="text" class="form-control" value="{{ ucfirst($profileData['role_name']) }}" readonly>
                            <small class="text-muted">Quyền quản trị viên cao nhất</small>
                        </div>
                    </div>

                    <div class="text-end">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary me-2">
                            <i class="bi bi-arrow-left me-1"></i>Quay lại
                        </a>
                        <a href="{{ route('auth.change-password') }}" class="btn btn-outline-primary me-2">
                            <i class="bi bi-key me-1"></i>Đổi mật khẩu
                        </a>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-floppy me-1"></i>Cập nhật thông tin
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Admin Privileges -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h6 class="card-title text-white mb-0">
                    <i class="bi bi-shield-check me-2"></i>Quyền quản trị viên
                </h6>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    <div class="me-3">
                        <div class="bg-danger rounded-circle d-flex align-items-center justify-content-center" 
                             style="width: 40px; height: 40px;">
                            <i class="bi bi-shield-fill-check text-white"></i>
                        </div>
                    </div>
                    <div>
                        <h6 class="mb-1 text-danger">Super Administrator</h6>
                        <small class="text-muted">Toàn quyền điều khiển hệ thống</small>
                    </div>
                </div>
                
                <hr class="my-3">
                
                <div class="small">
                    <div class="mb-2">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        Quản lý người dùng và phân quyền
                    </div>
                    <div class="mb-2">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        Quản lý dự án và đồ án
                    </div>
                    <div class="mb-2">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        Quản lý học kỳ và đợt đồ án
                    </div>
                    <div class="mb-2">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        Quản lý thông báo hệ thống
                    </div>
                    <div class="mb-2">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        Truy cập thư viện đồ án công khai
                    </div>
                    <div class="mb-2">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        Xem báo cáo và thống kê toàn hệ thống
                    </div>
                </div>
            </div>
        </div>

        <!-- System Management -->
        <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h6 class="card-title text-white mb-0">
                    <i class="bi bi-gear me-2"></i>Quản lý hệ thống
                </h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('admin.semesters.create') }}" class="btn btn-outline-danger btn-sm">
                        <i class="bi bi-calendar-plus me-1"></i>Tạo học kỳ mới
                    </a>
                    <a href="{{ route('admin.batches.create') }}" class="btn btn-outline-success btn-sm">
                        <i class="bi bi-plus-circle me-1"></i>Tạo đợt đồ án mới
                    </a>
                    <button class="btn btn-outline-warning btn-sm" disabled>
                        <i class="bi bi-person-plus me-1"></i>Tạo người dùng mới
                    </button>
                    <button class="btn btn-outline-info btn-sm" disabled>
                        <i class="bi bi-bell me-1"></i>Gửi thông báo
                    </button>
                    <button class="btn btn-outline-secondary btn-sm" disabled>
                        <i class="bi bi-bar-chart me-1"></i>Xem báo cáo
                    </button>
                </div>
            </div>
        </div>

        <!-- Account Info -->
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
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
                
                <hr class="my-3">
                
                <div class="text-center">
                    <div class="bg-success bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center mb-2" 
                         style="width: 40px; height: 40px;">
                        <i class="bi bi-shield-check text-success"></i>
                    </div>
                    <div class="small text-success fw-semibold">Tài khoản được bảo mật</div>
                    <div class="small text-muted">Đăng nhập an toàn với quyền cao nhất</div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection