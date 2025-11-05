@extends('layouts.admin_layout')

@section('page-title', 'Báo cáo Sinh viên')
@section('nav-reports-students', 'active')

@section('dashboard-content')

<div class="page-header">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="mb-1"><i class="bi bi-people me-2 text-purple"></i>Báo cáo Sinh viên</h1>
            <div class="breadcrumb-text">Thống kê tham gia đồ án của sinh viên</div>
        </div>
    </div>
 </div>

<!-- Statistics -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="icon-3rem text-purple"><i class="bi bi-people-fill"></i></div>
            <div class="h3 fw-bold mt-2 mb-0">{{ $stats['total'] }}</div>
            <div class="text-muted">Tổng sinh viên</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="icon-3rem text-success"><i class="bi bi-check-circle-fill"></i></div>
            <div class="h3 fw-bold mt-2 mb-0">{{ $stats['with_project'] }}</div>
            <div class="text-muted">Có đồ án</div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card text-center">
            <div class="icon-3rem text-warning"><i class="bi bi-exclamation-circle-fill"></i></div>
            <div class="h3 fw-bold mt-2 mb-0">{{ $stats['without_project'] }}</div>
            <div class="text-muted">Chưa có đồ án</div>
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
                        <button type="submit" class="btn btn-primary-clean btn-sm flex-fill">
                            <i class="bi bi-search me-1"></i>Tìm
                        </button>
                        <a href="{{ route('admin.reports.students') }}" class="btn btn-secondary-clean btn-sm">
                            <i class="bi bi-x-lg"></i>
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Students Table -->
<div class="card-clean">
    <div class="card-header-clean">
        <div class="section-title"><i class="bi bi-list me-2"></i>Danh sách Sinh viên ({{ $students->total() }})</div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover table-clean mb-0">
                <thead>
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
                                              class="btn btn-secondary-clean btn-sm">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-inbox icon-4rem d-block mx-auto mb-2"></i>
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
