@extends('layouts.admin_dashboard')

@section('page-title', 'Báo cáo Điểm số')
@section('nav-reports-grades', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #198754;">
        <i class="bi bi-award me-3"></i>BÁO CÁO ĐIỂM SỐ
    </h1>
    <p class="lead text-muted">Thống kê và phân tích điểm đồ án</p>
</div>

<!-- Statistics -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-files text-primary" style="font-size: 2rem;"></i>
                <h3 class="fw-bold mt-2">{{ $stats['total'] }}</h3>
                <small class="text-muted">Đã chấm điểm</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-graph-up text-success" style="font-size: 2rem;"></i>
                <h3 class="fw-bold mt-2">{{ number_format($stats['avg_grade'], 2) }}</h3>
                <small class="text-muted">Điểm TB</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-star text-warning" style="font-size: 2rem;"></i>
                <h3 class="fw-bold mt-2">{{ number_format($stats['max_grade'], 2) }}</h3>
                <small class="text-muted">Điểm cao nhất</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-dash-circle text-danger" style="font-size: 2rem;"></i>
                <h3 class="fw-bold mt-2">{{ number_format($stats['min_grade'], 2) }}</h3>
                <small class="text-muted">Điểm thấp nhất</small>
            </div>
        </div>
    </div>
</div>

<!-- Classification Chart -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header bg-light">
        <h6 class="mb-0"><i class="bi bi-pie-chart me-2"></i>Phân loại Điểm số</h6>
    </div>
    <div class="card-body">
        <div class="row text-center">
            <div class="col">
                <div class="p-3">
                    <i class="bi bi-trophy-fill text-warning" style="font-size: 2rem;"></i>
                    <h4 class="fw-bold mt-2">{{ $stats['classifications']['excellent'] }}</h4>
                    <small class="text-muted">Xuất sắc (≥9.0)</small>
                </div>
            </div>
            <div class="col">
                <div class="p-3">
                    <i class="bi bi-award-fill text-success" style="font-size: 2rem;"></i>
                    <h4 class="fw-bold mt-2">{{ $stats['classifications']['good'] }}</h4>
                    <small class="text-muted">Giỏi (8.0-8.9)</small>
                </div>
            </div>
            <div class="col">
                <div class="p-3">
                    <i class="bi bi-hand-thumbs-up-fill text-primary" style="font-size: 2rem;"></i>
                    <h4 class="fw-bold mt-2">{{ $stats['classifications']['fair'] }}</h4>
                    <small class="text-muted">Khá (7.0-7.9)</small>
                </div>
            </div>
            <div class="col">
                <div class="p-3">
                    <i class="bi bi-dash-circle-fill text-info" style="font-size: 2rem;"></i>
                    <h4 class="fw-bold mt-2">{{ $stats['classifications']['average'] }}</h4>
                    <small class="text-muted">TB (5.5-6.9)</small>
                </div>
            </div>
            <div class="col">
                <div class="p-3">
                    <i class="bi bi-x-circle-fill text-danger" style="font-size: 2rem;"></i>
                    <h4 class="fw-bold mt-2">{{ $stats['classifications']['weak'] }}</h4>
                    <small class="text-muted">Yếu (<5.5)</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header bg-light">
        <h6 class="mb-0"><i class="bi bi-funnel me-2"></i>Bộ lọc</h6>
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
                        <button type="submit" class="btn btn-primary btn-sm flex-fill">
                            <i class="bi bi-search me-1"></i>Lọc
                        </button>
                        <a href="{{ route('admin.reports.grades') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Projects Table -->
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #198754 0%, #146c43 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-list me-2"></i>Danh sách Điểm ({{ $projects->total() }})
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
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
                                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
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
