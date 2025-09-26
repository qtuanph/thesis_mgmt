@extends('layouts.admin_dashboard')

@section('page-title', 'Danh sách Dự án - Admin')
@section('nav-projects', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #dc3545;">
        <i class="bi bi-folder-fill me-3"></i>DANH SÁCH DỰ ÁN
    </h1>
    <p class="lead text-muted">Quản lý tất cả đồ án tốt nghiệp trong hệ thống</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body text-center">
                <div class="display-4 text-primary mb-2">
                    <i class="bi bi-folder"></i>
                </div>
                <h3 class="fw-bold">{{ number_format($stats['total']) }}</h3>
                <p class="text-muted mb-0">Tổng dự án</p>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body text-center">
                <div class="display-4 text-warning mb-2">
                    <i class="bi bi-gear-fill"></i>
                </div>
                <h3 class="fw-bold">{{ number_format($stats['in_progress']) }}</h3>
                <p class="text-muted mb-0">Đang thực hiện</p>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body text-center">
                <div class="display-4 text-success mb-2">
                    <i class="bi bi-check-circle"></i>
                </div>
                <h3 class="fw-bold">{{ number_format($stats['completed']) }}</h3>
                <p class="text-muted mb-0">Hoàn thành</p>
            </div>
        </div>
    </div>
    
    <div class="col-lg-3 col-md-6">
        <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
            <div class="card-body text-center">
                <div class="display-4 text-info mb-2">
                    <i class="bi bi-award"></i>
                </div>
                <h3 class="fw-bold">{{ number_format($stats['graded']) }}</h3>
                <p class="text-muted mb-0">Đã chấm điểm</p>
            </div>
        </div>
    </div>
</div>

<!-- Filter Card -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-funnel me-2"></i>Bộ lọc và Tìm kiếm
        </h5>
    </div>
    <div class="card-body p-4">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <select name="batch_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Tất cả đợt</option>
                    @foreach($batches as $batch)
                        <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>
                            {{ $batch->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Tất cả trạng thái</option>
                    @foreach($statuses as $value => $label)
                        <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="supervisor_id" class="form-select" onchange="this.form.submit()">
                    <option value="">Tất cả GVHD</option>
                    @foreach($supervisors as $supervisor)
                        <option value="{{ $supervisor->id }}" {{ request('supervisor_id') == $supervisor->id ? 'selected' : '' }}>
                            {{ $supervisor->display_name ?? $supervisor->username }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" 
                           placeholder="Tìm kiếm..." value="{{ request('search') }}">
                    <button class="btn btn-outline-secondary" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Projects Table -->
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-list-ul me-2"></i>Danh sách dự án ({{ $projects->total() }})
        </h5>
    </div>
    <div class="card-body p-0">
        @if($projects->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="12%">Mã dự án</th>
                            <th width="15%">Sinh viên</th>
                            <th width="25%">Đề tài</th>
                            <th width="15%">GVHD</th>
                            <th width="8%">Bài nộp</th>
                            <th width="10%">Trạng thái</th>
                            <th width="8%">Điểm</th>
                            <th width="7%">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($projects as $project)
                            <tr>
                                <td>
                                    <div class="fw-bold text-primary">{{ $project->code }}</div>
                                    <small class="text-muted">{{ $project->batch->name }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $project->student->display_name ?? $project->student->username }}</div>
                                    <small class="text-muted">{{ $project->student->username }}</small>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ Str::limit($project->title, 40) }}</div>
                                    <small class="text-muted">
                                        @if($project->is_public)
                                            <span class="badge bg-info">Public</span>
                                        @else
                                            <span class="badge bg-secondary">Private</span>
                                        @endif
                                    </small>
                                </td>
                                <td>
                                    <div class="small">
                                        @if($project->supervisor1)
                                            <i class="bi bi-person me-1"></i>{{ Str::limit($project->supervisor1->display_name ?? $project->supervisor1->username, 20) }}
                                        @endif
                                        @if($project->supervisor2)
                                            <br><i class="bi bi-person me-1"></i>{{ Str::limit($project->supervisor2->display_name ?? $project->supervisor2->username, 20) }}
                                        @endif
                                    </div>
                                </td>
                                <td class="text-center">
                                    @php
                                        $totalSubmissions = $project->submissions->count();
                                        $requiredSubmissions = 3; // Đề cương, Báo cáo, Đồ án cuối
                                        $missingSubmissions = $requiredSubmissions - $totalSubmissions;
                                    @endphp
                                    <span class="fw-bold {{ $totalSubmissions >= $requiredSubmissions ? 'text-success' : 'text-danger' }}">
                                        {{ $totalSubmissions }}/{{ $requiredSubmissions }}
                                    </span>
                                    @if($missingSubmissions > 0)
                                        <br><small class="text-danger">Thiếu {{ $missingSubmissions }} bài</small>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $statusColors = [
                                            'draft' => 'secondary',
                                            'in_progress' => 'primary', 
                                            'submitted' => 'info',
                                            'graded' => 'success',
                                            'completed' => 'success',
                                            'archived' => 'dark'
                                        ];
                                        $statusLabels = [
                                            'draft' => 'Nháp',
                                            'in_progress' => 'Đang thực hiện',
                                            'submitted' => 'Đã nộp',
                                            'graded' => 'Đã chấm',
                                            'completed' => 'Hoàn thành',
                                            'archived' => 'Lưu trữ'
                                        ];
                                    @endphp
                                    <span class="badge bg-{{ $statusColors[$project->status] ?? 'secondary' }}">
                                        {{ $statusLabels[$project->status] ?? $project->status }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($project->final_grade !== null)
                                        @php
                                            $gradeColor = 'success';
                                            if($project->final_grade < 5.0) $gradeColor = 'danger';
                                            elseif($project->final_grade < 7.0) $gradeColor = 'warning';
                                        @endphp
                                        <span class="badge bg-{{ $gradeColor }}">
                                            {{ number_format($project->final_grade, 1) }}/10
                                        </span>
                                    @else
                                        <span class="text-muted">Chưa đủ bài</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('admin.projects.show', $project->id) }}" 
                                           class="btn btn-sm btn-outline-primary" title="Xem chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center p-3">
                <div class="text-muted">
                    Hiển thị {{ $projects->firstItem() }} - {{ $projects->lastItem() }} 
                    trong tổng số {{ $projects->total() }} dự án
                </div>
                {{ $projects->appends(request()->query())->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="bi bi-folder-x text-muted" style="font-size: 3rem;"></i>
                <h5 class="mt-3 text-muted">Không có dự án nào</h5>
                <p class="text-muted">Không tìm thấy dự án nào phù hợp với bộ lọc</p>
            </div>
        @endif
    </div>
</div>

@endsection
    