@extends('layouts.admin_layout')

@section('page-title', 'Báo cáo Thư viện Công khai')
@section('nav-reports-public', 'active')

@section('dashboard-content')

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-1"><i class="bi bi-building me-2 text-success"></i>Báo cáo Thư viện Công khai</h1>
            <div class="breadcrumb-text">Thống kê các đồ án được công khai</div>
        </div>
    </div>
</div>

<!-- Statistics -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="icon-3rem text-success"><i class="bi bi-archive"></i></div>
            <div class="h4 fw-bold mt-2 mb-0">{{ $stats['total'] }}</div>
            <div class="text-muted">Đồ án công khai</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="icon-3rem text-primary"><i class="bi bi-download"></i></div>
            <div class="h4 fw-bold mt-2 mb-0">{{ $stats['total_downloads'] }}</div>
            <div class="text-muted">Lượt tải xuống</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="icon-3rem text-info"><i class="bi bi-eye"></i></div>
            <div class="h4 fw-bold mt-2 mb-0">{{ $stats['total_views'] }}</div>
            <div class="text-muted">Lượt xem</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card text-center">
            <div class="icon-3rem text-warning"><i class="bi bi-star"></i></div>
            <div class="h4 fw-bold mt-2 mb-0">{{ number_format($stats['avg_grade'], 2) }}</div>
            <div class="text-muted">Điểm TB</div>
        </div>
    </div>
</div>

<!-- By Year Chart -->
<div class="card-clean mb-4">
    <div class="card-header-clean">
        <div class="section-title"><i class="bi bi-bar-chart me-2"></i>Phân bố theo Năm</div>
    </div>
    <div class="card-body">
        <div class="row text-center">
            @foreach($stats['by_year'] as $year => $count)
                <div class="col-md-2">
                    <div class="p-3">
                        <h4 class="fw-bold">{{ $count }}</h4>
                        <small class="text-muted">Năm {{ $year }}</small>
                    </div>
                </div>
            @endforeach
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
                <div class="col-md-2">
                    <label class="form-label small">Năm</label>
                    <select name="year" class="form-select form-select-sm">
                        <option value="">Tất cả</option>
                        @foreach($stats['by_year']->keys() as $year)
                            <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Điểm tối thiểu</label>
                    <input type="number" name="grade_from" step="0.1" min="0" max="10" 
                           class="form-control form-control-sm" value="{{ request('grade_from') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Sắp xếp</label>
                    <select name="sort_by" class="form-select form-select-sm">
                        <option value="added_at" {{ request('sort_by') == 'added_at' ? 'selected' : '' }}>Mới nhất</option>
                        <option value="downloads_count" {{ request('sort_by') == 'downloads_count' ? 'selected' : '' }}>Lượt tải</option>
                        <option value="views_count" {{ request('sort_by') == 'views_count' ? 'selected' : '' }}>Lượt xem</option>
                        <option value="final_grade" {{ request('sort_by') == 'final_grade' ? 'selected' : '' }}>Điểm số</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary-clean btn-sm flex-fill">
                            <i class="bi bi-search me-1"></i>Lọc
                        </button>
                        <a href="{{ route('admin.reports.public-library') }}" class="btn btn-secondary-clean btn-sm">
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
        <div class="section-title"><i class="bi bi-list me-2"></i>Danh sách Đồ án ({{ $projects->total() }})</div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-clean mb-0">
                <thead>
                    <tr>
                        <th width="30%">Đồ án</th>
                        <th width="15%">Sinh viên</th>
                        <th width="10%">Năm</th>
                        <th width="10%">Điểm</th>
                        <th width="10%">Lượt xem</th>
                        <th width="10%">Lượt tải</th>
                        <th width="15%">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $publicProject)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ Str::limit($publicProject->title, 40) }}</div>
                                <small class="text-muted">{{ $publicProject->project->code ?? 'N/A' }}</small>
                            </td>
                            <td>
                                <small>{{ $publicProject->student_name }}</small>
                            </td>
                            <td>
                                <span class="badge bg-secondary">{{ $publicProject->year }}</span>
                            </td>
                            <td>
                                <span class="badge bg-primary">{{ number_format($publicProject->final_grade, 2) }}</span>
                            </td>
                            <td>
                                <i class="bi bi-eye text-info"></i> {{ $publicProject->views_count }}
                            </td>
                            <td>
                                <i class="bi bi-download text-success"></i> {{ $publicProject->downloads_count }}
                            </td>
                            <td>
                                <div class="btn-group btn-group-sm">
                                    <a href="{{ route('admin.public-library.show', $publicProject->id) }}" 
                                       class="btn btn-outline-primary btn-sm" title="Xem">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.public-library.download', $publicProject->id) }}" 
                                       class="btn btn-outline-success btn-sm" title="Tải">
                                        <i class="bi bi-download"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-5">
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
