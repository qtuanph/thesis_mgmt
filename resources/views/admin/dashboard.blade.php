{{-- filepath: d:\Dev\MyProject\GraduationProject\thesis_mgmt\resources\views\admin\dashboard.blade.php --}}
@extends('layouts.admin_layout')

@section('page-title', 'Dashboard')
@section('nav-dashboard', 'active')

@section('dashboard-content')

    <!-- Page Header -->
    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1>Dashboard quản trị</h1>
                <div class="breadcrumb-text">Tổng quan hệ thống • {{ now()->format('d/m/Y H:i') }}</div>
            </div>
            <a href="{{ route('admin.profile') }}" class="btn btn-secondary-clean">Hồ sơ</a>
        </div>
    </div>

    <!-- Stats -->
    <div class="row g-2 mb-3">
        <div class="col-6 col-md-3">
            <div class="card-clean">
                <div class="card-body text-center p-3">Người dùng<br><strong>{{ $stats['total_users'] }}</strong></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-clean">
                <div class="card-body text-center p-3">Sinh viên<br><strong>{{ $stats['total_students'] }}</strong></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-clean">
                <div class="card-body text-center p-3">Giảng viên<br><strong>{{ $stats['total_lecturers'] }}</strong></div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card-clean">
                <div class="card-body text-center p-3">Đồ án<br><strong>{{ \App\Models\Project::count() }}</strong></div>
            </div>
        </div>
    </div>

    <!-- Quick Links -->
    <div class="card-clean mb-3">
        <div class="card-header-clean">
            <div class="section-title">Liên kết nhanh</div>
        </div>
        <div class="card-body p-3">
            <div class="row g-2">
                <div class="col-6 col-md-4 col-lg-2"><a class="btn btn-secondary-clean w-100"
                        href="{{ route('admin.semesters.index') }}">Học kỳ</a></div>
                <div class="col-6 col-md-4 col-lg-2"><a class="btn btn-secondary-clean w-100"
                        href="{{ route('admin.batches.create') }}">Tạo đợt</a></div>
                <div class="col-6 col-md-4 col-lg-2"><a class="btn btn-secondary-clean w-100"
                        href="{{ route('admin.milestones.index-all') }}">Milestones</a></div>
                <div class="col-6 col-md-4 col-lg-2"><a class="btn btn-secondary-clean w-100"
                        href="{{ route('admin.projects.index') }}">Đồ án</a></div>
                <div class="col-6 col-md-4 col-lg-2"><a class="btn btn-secondary-clean w-100"
                        href="{{ route('admin.support.index') }}">Hỗ trợ</a></div>
            </div>
        </div>
    </div>

    <!-- Info -->
    <div class="row g-3">
        <div class="col-lg-6">
            <div class="card-clean h-100">
                <div class="card-header-clean">
                    <div class="section-title">Thông tin hệ thống</div>
                </div>
                <div class="card-body">
                    <div class="row text-center g-2">
                        <div class="col-6">
                            <div class="card-clean">
                                <div class="card-body p-2">Database<br><small class="text-success">Kết nối tốt</small></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card-clean">
                                <div class="card-body p-2">Server<br><small class="text-success">Ổn định</small></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card-clean h-100">
                <div class="card-header-clean">
                    <div class="section-title">Thông tin admin</div>
                </div>
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-danger text-white d-flex align-items-center justify-content-center"
                        style="width:48px;height:48px;">
                        {{ strtoupper(substr(($user->display_name ?? $user->username), 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-semibold">{{ $user->display_name ?? $user->username }}</div>
                        <small class="text-muted">Admin • từ {{ $user->created_at->format('Y') }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grade statistics (compact) -->
    <div class="col-xl-4 col-md-6 my-3">
        <div class="card-clean h-100">
            <div class="card-header-clean">
                <div class="section-title">Thống kê điểm</div>
            </div>
            <div class="card-body">
                @if(isset($gradeStats) && $gradeStats['total_graded'] > 0)
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h5 text-success mb-1">{{ $gradeStats['grade_a'] }}</div>
                                <div class="small text-muted">Loại A (8.5+)</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h5 text-primary mb-1">{{ $gradeStats['grade_b'] }}</div>
                                <div class="small text-muted">Loại B (7.0+)</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h5 text-warning mb-1">{{ $gradeStats['grade_c'] }}</div>
                                <div class="small text-muted">Loại C (5.0+)</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <div class="h5 text-danger mb-1">{{ $gradeStats['grade_d'] + $gradeStats['grade_f'] }}</div>
                                <div class="small text-muted">D & F (<5.0)< /div>
                                </div>
                            </div>
                        </div>
                        <div class="text-center mt-2">
                            <div class="h6 mb-1">{{ $gradeStats['passing_rate'] }}%</div>
                            <div class="small text-muted">Tỷ lệ đậu (≥5.0)</div>
                            <div class="progress mt-2" style="height: 6px;">
                                <div class="progress-bar bg-success" style="width: {{ $gradeStats['passing_rate'] }}%"></div>
                            </div>
                        </div>
                        <div class="mt-2 text-center">
                            <small class="text-muted">Tổng đã chấm: {{ $gradeStats['total_graded'] }} đồ án</small>
                        </div>
                @else
                        <div class="text-center text-muted py-3 small">Chưa có dữ liệu điểm</div>
                    @endif
                </div>
            </div>
        </div>

@endsection