@extends('layouts.admin_dashboard')

@section('page-title', 'Báo cáo Sinh viên')
@section('nav-reports-students', 'active')

@section('dashboard-content')

<div class="text-center mb-5">
    <h1 class="display-6 fw-bold" style="color: #6f42c1;">
        <i class="bi bi-people me-3"></i>BÁO CÁO SINH VIÊN
    </h1>
    <p class="lead text-muted">Thống kê tham gia đồ án của sinh viên</p>
</div>

<!-- Statistics -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body text-white">
                <i class="bi bi-people-fill" style="font-size: 3rem; opacity: 0.8;"></i>
                <h2 class="display-5 fw-bold mt-3">{{ $stats['total'] }}</h2>
                <p class="mb-0">Tổng sinh viên</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px; background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);">
            <div class="card-body text-white">
                <i class="bi bi-check-circle-fill" style="font-size: 3rem; opacity: 0.8;"></i>
                <h2 class="display-5 fw-bold mt-3">{{ $stats['with_project'] }}</h2>
                <p class="mb-0">Có đồ án</p>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card border-0 shadow-sm text-center" style="border-radius: 15px; background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
            <div class="card-body text-white">
                <i class="bi bi-exclamation-circle-fill" style="font-size: 3rem; opacity: 0.8;"></i>
                <h2 class="display-5 fw-bold mt-3">{{ $stats['without_project'] }}</h2>
                <p class="mb-0">Chưa có đồ án</p>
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
                <div class="col-md-4">
                    <label class="form-label small">Tìm kiếm</label>
                    <input type="text" name="search" class="form-control form-control-sm" 
                           placeholder="Tên, MSSV, Email..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Trạng thái</label>
                    <select name="status" class="form-select form-select-sm">
                        <option value="">Tất cả</option>
                        <option value="has_project" {{ request('status') == 'has_project' ? 'selected' : '' }}>Có đồ án</option>
                        <option value="no_project" {{ request('status') == 'no_project' ? 'selected' : '' }}>Chưa có đồ án</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary btn-sm flex-fill">
                            <i class="bi bi-search me-1"></i>Tìm
                        </button>
                        <a href="{{ route('admin.reports.students') }}" class="btn btn-outline-secondary btn-sm">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Students Table -->
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #6f42c1 0%, #5a32a3 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-list me-2"></i>Danh sách Sinh viên ({{ $students->total() }})
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th width="15%">MSSV</th>
                        <th width="20%">Họ tên</th>
                        <th width="20%">Email</th>
                        <th width="25%">Đồ án</th>
                        <th width="10%">Trạng thái</th>
                        <th width="10%">Thao tác</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td><strong>{{ $student->username }}</strong></td>
                            <td>{{ $student->display_name ?? 'N/A' }}</td>
                            <td><small>{{ $student->email }}</small></td>
                            <td>
                                @if($student->projects)
                                    <div>
                                        <small class="fw-semibold">{{ Str::limit($student->projects->title, 30) }}</small>
                                        <br><small class="text-muted">{{ $student->projects->code }}</small>
                                    </div>
                                @else
                                    <small class="text-muted">Chưa có đồ án</small>
                                @endif
                            </td>
                            <td>
                                @if($student->projects)
                                    <span class="badge bg-success">Có đồ án</span>
                                @else
                                    <span class="badge bg-secondary">Chưa có</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.users.show', $student->id) }}" 
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="bi bi-eye"></i>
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
    @if($students->hasPages())
        <div class="card-footer bg-light">
            <div class="d-flex justify-content-center">
                {{ $students->appends(request()->query())->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>

@endsection
