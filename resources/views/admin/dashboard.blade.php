{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\admin\dashboard.blade.php --}}
@extends('layouts.admin_dashboard')

@section('page-title', 'Dashboard - Quản trị viên')
@section('nav-dashboard', 'active')

@section('dashboard-content')

<style>
    .stat-card {
        border-radius: 15px;
        border: none;
        transition: transform 0.2s ease;
    }
    
    .stat-card:hover {
        transform: translateY(-3px);
    }
    
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
        color: white;
    }
</style>

<!-- Welcome Header -->
<div class="text-center mb-5">
    <h1 class="display-5 fw-bold" style="color: #dc3545;">
        <i class="bi bi-speedometer2 me-3"></i>DASHBOARD QUẢN TRỊ VIÊN
    </h1>
    <p class="lead text-muted">Chào mừng bạn đến với hệ thống quản lý đồ án tốt nghiệp</p>
    <small class="text-muted">
        <i class="bi bi-calendar me-1"></i>{{ now()->format('l, d/m/Y H:i') }}
    </small>
</div>

<!-- Statistics Cards -->
<div class="row g-4 mb-5">
    <div class="col-lg-3 col-md-6">
        <div class="card stat-card shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body d-flex align-items-center text-white p-4">
                <div class="stat-icon me-3" style="background: rgba(255,255,255,0.2);">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $stats['total_users'] }}</h3>
                    <p class="mb-0">Tổng người dùng</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="card stat-card shadow-sm" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body d-flex align-items-center text-white p-4">
                <div class="stat-icon me-3" style="background: rgba(255,255,255,0.2);">
                    <i class="bi bi-mortarboard"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $stats['total_students'] }}</h3>
                    <p class="mb-0">Sinh viên</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="card stat-card shadow-sm" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="card-body d-flex align-items-center text-white p-4">
                <div class="stat-icon me-3" style="background: rgba(255,255,255,0.2);">
                    <i class="bi bi-person-workspace"></i>
                </div>
                <div>
                    <h3 class="mb-0 fw-bold">{{ $stats['total_lecturers'] }}</h3>
                    <p class="mb-0">Giảng viên</p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="card stat-card shadow-sm" style="background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
            <div class="card-body d-flex align-items-center text-white p-4">
                <div class="stat-icon me-3" style="background: rgba(255,255,255,0.2);">
                    <i class="bi bi-folder-fill"></i>
                </div>
                <div>
                    @php
                        $totalProjects = \App\Models\Project::count();
                    @endphp
                    <h3 class="mb-0 fw-bold">{{ $totalProjects }}</h3>
                    <p class="mb-0">Đồ án</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-4 mb-5">
    <div class="col-12">
        <div class="card shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
                <h5 class="card-title text-white mb-0">
                    <i class="bi bi-lightning-fill me-2"></i>Thao tác nhanh
                </h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-lg-2 col-md-4 col-6">
                        <a href="{{ route('admin.semesters.index') }}" class="btn btn-outline-primary w-100 py-3">
                            <i class="bi bi-calendar-plus fs-4 mb-2 d-block"></i>
                            <div class="fw-semibold">Quản lý học kỳ</div>
                        </a>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <a href="{{ route('admin.batches.create') }}" class="btn btn-outline-success w-100 py-3">
                            <i class="bi bi-diagram-3 fs-4 mb-2 d-block"></i>
                            <div class="fw-semibold">Tạo đợt đồ án</div>
                        </a>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <a href="{{ route('admin.milestones.index') }}" class="btn btn-outline-warning w-100 py-3">
                            <i class="bi bi-flag fs-4 mb-2 d-block"></i>
                            <div class="fw-semibold">Quản lý Milestones</div>
                        </a>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <a href="{{ route('admin.projects.index') }}" class="btn btn-outline-info w-100 py-3">
                            <i class="bi bi-folder fs-4 mb-2 d-block"></i>
                            <div class="fw-semibold">Quản lý Đồ án</div>
                        </a>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <a href="{{ route('admin.submissions.index') }}" class="btn btn-outline-secondary w-100 py-3">
                            <i class="bi bi-file-earmark-arrow-up fs-4 mb-2 d-block"></i>
                            <div class="fw-semibold">Quản lý Bài nộp</div>
                        </a>
                    </div>
                    <div class="col-lg-2 col-md-4 col-6">
                        <a href="{{ route('admin.support.index') }}" class="btn btn-outline-danger w-100 py-3">
                            <i class="bi bi-question-circle fs-4 mb-2 d-block"></i>
                            <div class="fw-semibold">Hỗ trợ</div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- System Info -->
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px 15px 0 0;">
                <h6 class="card-title text-white mb-0">
                    <i class="bi bi-info-circle me-2"></i>Thông tin hệ thống
                </h6>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-success bg-opacity-10 rounded">
                            <i class="bi bi-database-check text-success fs-3"></i>
                            <div class="fw-semibold text-success mt-2">Database</div>
                            <small class="text-muted">Kết nối tốt</small>
                        </div>
                    </div>
                    <div class="col-6 mb-3">
                        <div class="p-3 bg-info bg-opacity-10 rounded">
                            <i class="bi bi-server text-info fs-3"></i>
                            <div class="fw-semibold text-info mt-2">Server</div>
                            <small class="text-muted">Hoạt động bình thường</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-lg-6">
        <div class="card shadow-sm" style="border-radius: 15px;">
            <div class="card-header" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border-radius: 15px 15px 0 0;">
                <h6 class="card-title text-white mb-0">
                    <i class="bi bi-person-gear me-2"></i>Thông tin admin
                </h6>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="bg-danger rounded-circle d-flex align-items-center justify-content-center me-3" 
                         style="width: 50px; height: 50px;">
                        <i class="bi bi-shield-check text-white fs-4"></i>
                    </div>
                    <div>
                        <h6 class="mb-1">{{ $user->display_name ?? $user->username }}</h6>
                        <small class="text-muted">Super Administrator</small>
                        <div class="small text-success">
                            <i class="bi bi-circle-fill me-1"></i>Online
                        </div>
                    </div>
                </div>
                
                <hr class="my-3">
                
                <div class="row text-center">
                    <div class="col-4">
                        <div class="fw-bold">{{ $stats['total_admins'] }}</div>
                        <small class="text-muted">Admins</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold">{{ now()->format('d/m/Y') }}</div>
                        <small class="text-muted">Hôm nay</small>
                    </div>
                    <div class="col-4">
                        <div class="fw-bold">{{ $user->created_at->format('Y') }}</div>
                        <small class="text-muted">Từ năm</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- THÊM GRADE STATISTICS CARD -->
<div class="col-xl-4 col-md-6 mb-4">
    <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
        <div class="card-header" style="background: linear-gradient(135deg, #fd7e14 0%, #e8650e 100%); border-radius: 15px 15px 0 0;">
            <h6 class="card-title text-white mb-0">
                <i class="bi bi-bar-chart-fill me-2"></i>Thống kê điểm số
            </h6>
        </div>
        <div class="card-body p-4">
            @if(isset($gradeStats) && $gradeStats['total_graded'] > 0)
                <div class="row g-3">
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h4 text-success mb-1">{{ $gradeStats['grade_a'] }}</div>
                            <div class="small text-muted">Loại A (8.5+)</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h4 text-primary mb-1">{{ $gradeStats['grade_b'] }}</div>
                            <div class="small text-muted">Loại B (7.0+)</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h4 text-warning mb-1">{{ $gradeStats['grade_c'] }}</div>
                            <div class="small text-muted">Loại C (5.0+)</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="text-center">
                            <div class="h4 text-danger mb-1">{{ $gradeStats['grade_d'] + $gradeStats['grade_f'] }}</div>
                            <div class="small text-muted">D & F (<5.0)</div>
                        </div>
                    </div>
                </div>
                
                <hr class="my-3">
                
                <div class="text-center">
                    <div class="h5 mb-1">{{ $gradeStats['passing_rate'] }}%</div>
                    <div class="small text-muted">Tỷ lệ đậu (≥5.0)</div>
                    <div class="progress mt-2" style="height: 6px;">
                        <div class="progress-bar bg-success" style="width: {{ $gradeStats['passing_rate'] }}%"></div>
                    </div>
                </div>
                
                <div class="mt-3 text-center">
                    <small class="text-muted">Tổng đã chấm: {{ $gradeStats['total_graded'] }} dự án</small>
                </div>
            @else
                <div class="text-center text-muted py-3">
                    <i class="bi bi-graph-down fs-1 text-muted mb-3"></i>
                    <h6>Chưa có dữ liệu điểm</h6>
                    <p class="small mb-0">Chưa có dự án nào được chấm điểm</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection