@extends('layouts.admin_dashboard')

@section('page-title', 'Báo cáo Thư viện Công khai')
@section('nav-reports-public', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #20c997;">
        <i class="bi bi-building me-3"></i>BÁO CÁO THƯ VIỆN CÔNG KHAI
    </h1>
    <p class="lead text-muted">Thống kê các đồ án được công khai</p>
</div>

<!-- Statistics -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-archive text-success" style="font-size: 2.5rem;"></i>
                <h3 class="fw-bold mt-2">{{ $stats['total'] }}</h3>
                <small class="text-muted">Đồ án công khai</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-download text-primary" style="font-size: 2.5rem;"></i>
                <h3 class="fw-bold mt-2">{{ $stats['total_downloads'] }}</h3>
                <small class="text-muted">Lượt tải xuống</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-eye text-info" style="font-size: 2.5rem;"></i>
                <h3 class="fw-bold mt-2">{{ $stats['total_views'] }}</h3>
                <small class="text-muted">Lượt xem</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px;">
            <div class="card-body">
                <i class="bi bi-star text-warning" style="font-size: 2.5rem;"></i>
                <h3 class="fw-bold mt-2">{{ number_format($stats['avg_grade'], 2) }}</h3>
                <small class="text-muted">Điểm TB</small>
            </div>
        </div>
    </div>
</div>

<!-- By Year Chart -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header bg-light">
        <h6 class="mb-0"><i class="bi bi-bar-chart me-2"></i>Phân bố theo Năm</h6>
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
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header bg-light">
        <h6 class="mb-0"><i class="bi bi-funnel me-2"></i>Bộ lọc</h6>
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
                        <button type="submit" class="btn btn-primary btn-sm flex-fill">
                            <i class="bi bi-search me-1"></i>Lọc
                        </button>
                        <a href="{{ route('admin.reports.public-library') }}" class="btn btn-outline-secondary btn-sm">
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
    <div class="card-header" style="background: linear-gradient(135deg, #20c997 0%, #17a2b8 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-list me-2"></i>Danh sách Đồ án ({{ $projects->total() }})
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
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
