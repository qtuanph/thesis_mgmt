@extends('layouts.admin_layout')

@section('page-title', 'Báo cáo Điểm số')
@section('nav-reports-grades', 'active')

@section('dashboard-content')

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-1"><i class="bi bi-award me-2 text-success"></i>Báo cáo Điểm số</h1>
            <div class="breadcrumb-text">Thống kê và phân tích điểm đồ án</div>
        </div>
    </div>
</div>

<!-- Statistics -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="icon-3rem text-primary"><i class="bi bi-files"></i></div>
            <div class="h4 fw-bold mt-2 mb-0">{{ $stats['total'] }}</div>
            <div class="text-muted">Đã chấm điểm</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="icon-3rem text-success"><i class="bi bi-graph-up"></i></div>
            <div class="h4 fw-bold mt-2 mb-0">{{ number_format($stats['avg_grade'], 2) }}</div>
            <div class="text-muted">Điểm TB</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="icon-3rem text-warning"><i class="bi bi-star"></i></div>
            <div class="h4 fw-bold mt-2 mb-0">{{ number_format($stats['max_grade'], 2) }}</div>
            <div class="text-muted">Điểm cao nhất</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="icon-3rem text-danger"><i class="bi bi-dash-circle"></i></div>
            <div class="h4 fw-bold mt-2 mb-0">{{ number_format($stats['min_grade'], 2) }}</div>
            <div class="text-muted">Điểm thấp nhất</div>
        </div>
    </div>
</div>

<!-- Classification Chart -->
<div class="card-clean mb-4">
    <div class="card-header-clean">
        <div class="section-title"><i class="bi bi-pie-chart me-2"></i>Phân loại Điểm số</div>
    </div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col">
                <div class="p-3">
                    <i class="bi bi-trophy-fill text-warning icon-2rem"></i>
                    <h4 class="fw-bold mt-2">{{ $stats['classifications']['excellent'] }}</h4>
                    <small class="text-muted">Xuất sắc (≥9.0)</small>
                </div>
            </div>
            <div class="col">
                <div class="p-3">
                    <i class="bi bi-award-fill text-success icon-2rem"></i>
                    <h4 class="fw-bold mt-2">{{ $stats['classifications']['good'] }}</h4>
                    <small class="text-muted">Giỏi (8.0-8.9)</small>
                </div>
            </div>
            <div class="col">
                <div class="p-3">
                    <i class="bi bi-hand-thumbs-up-fill text-primary icon-2rem"></i>
                    <h4 class="fw-bold mt-2">{{ $stats['classifications']['fair'] }}</h4>
                    <small class="text-muted">Khá (7.0-7.9)</small>
                </div>
            </div>
            <div class="col">
                <div class="p-3">
                    <i class="bi bi-dash-circle-fill text-info icon-2rem"></i>
                    <h4 class="fw-bold mt-2">{{ $stats['classifications']['average'] }}</h4>
                    <small class="text-muted">TB (5.5-6.9)</small>
                </div>
            </div>
            <div class="col">
                <div class="p-3">
                    <i class="bi bi-x-circle-fill text-danger icon-2rem"></i>
                    <h4 class="fw-bold mt-2">{{ $stats['classifications']['weak'] }}</h4>
                    <small class="text-muted">Yếu (<5.5)</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card-clean mb-4">
    <div class="card-header-clean">
        <div class="section-title"><i class="bi bi-funnel me-2"></i>Bộ lọc</div>
    </div>
    <div class="card-body">
        <form method="GET">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small">Đợt đồ án</label>
                    <select name="batch_id" class="form-select form-select-sm">
                        <option value="">Tất cả</option>
                        @foreach($batches as $batch)
                            <option value="{{ $batch->id }}" {{ request('batch_id') == $batch->id ? 'selected' : '' }}>
                                {{ $batch->code }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Điểm từ</label>
                    <input type="number" name="grade_from" step="0.1" min="0" max="10" 
                           class="form-control form-control-sm" value="{{ request('grade_from') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Điểm đến</label>
                    <input type="number" name="grade_to" step="0.1" min="0" max="10" 
                           class="form-control form-control-sm" value="{{ request('grade_to') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Xếp loại</label>
                    <select name="classification" class="form-select form-select-sm">
                        <option value="">Tất cả</option>
                        <option value="excellent" {{ request('classification') == 'excellent' ? 'selected' : '' }}>Xuất sắc</option>
                        <option value="good" {{ request('classification') == 'good' ? 'selected' : '' }}>Giỏi</option>
                        <option value="fair" {{ request('classification') == 'fair' ? 'selected' : '' }}>Khá</option>
                        <option value="average" {{ request('classification') == 'average' ? 'selected' : '' }}>Trung bình</option>
                        <option value="weak" {{ request('classification') == 'weak' ? 'selected' : '' }}>Yếu</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary-clean btn-sm flex-fill">
                            <i class="bi bi-search me-1"></i>Lọc
                        </button>
                        <a href="{{ route('admin.reports.grades') }}" class="btn btn-secondary-clean btn-sm">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Projects Table -->
<div class="card-clean">
    <div class="card-header-clean">
        <div class="section-title"><i class="bi bi-list me-2"></i>Danh sách Điểm ({{ $projects->total() }})</div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-clean mb-0">
                <thead>
                    <tr>
                        <th width="15%">Sinh viên</th>
                        <th width="30%">Đồ án</th>
                        <th width="15%">GVHD</th>
                        <th width="10%">Điểm</th>
                        <th width="15%">Xếp loại</th>
                        <th width="15%">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $project->student->display_name ?? $project->student->username }}</div>
                                <small class="text-muted">{{ $project->student->username }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ Str::limit($project->title, 40) }}</div>
                                <small class="text-muted">{{ $project->code }}</small>
                            </td>
                            <td>
                                <small>{{ $project->supervisor1->display_name ?? $project->supervisor1->username ?? 'N/A' }}</small>
                            </td>
                            <td>
                                <h5 class="mb-0">
                                    <span class="badge bg-primary">{{ number_format($project->final_grade, 2) }}</span>
                                </h5>
                            </td>
                            <td>
                                @php
                                    $grade = $project->final_grade;
                                    if ($grade >= 9.0) {
                                        $class = 'excellent';
                                        $label = 'Xuất sắc';
                                        $color = 'warning';
                                    } elseif ($grade >= 8.0) {
                                        $class = 'good';
                                        $label = 'Giỏi';
                                        $color = 'success';
                                    } elseif ($grade >= 7.0) {
                                        $class = 'fair';
                                        $label = 'Khá';
                                        $color = 'primary';
                                    } elseif ($grade >= 5.5) {
                                        $class = 'average';
                                        $label = 'Trung bình';
                                        $color = 'info';
                                    } else {
                                        $class = 'weak';
                                        $label = 'Yếu';
                                        $color = 'danger';
                                    }
                                @endphp
                                <span class="badge bg-{{ $color }}">{{ $label }}</span>
                            </td>
                            <td>
                                <a href="{{ route('admin.projects.show', $project->id) }}" 
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-eye me-1"></i>Chi tiết
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-inbox icon-3rem"></i>
                                <p class="mt-3">Không có dữ liệu</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($projects->hasPages())
        <div class="card-footer bg-light">
            <div class="d-flex justify-content-center">
                {{ $projects->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>

@endsection
