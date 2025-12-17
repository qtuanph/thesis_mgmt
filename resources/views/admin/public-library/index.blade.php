@extends('layouts.admin_layout')

@section('page-title', 'Quản lý Thư viện Công khai - Admin')
@section('nav-public-library', 'active')

@section('dashboard-content')

    <div class="page-header">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1 class="mb-1"><i class="bi bi-globe me-2 text-danger"></i>Thư viện Công khai</h1>
                <div class="breadcrumb-text">Quản lý các đồ án được công khai</div>
            </div>
        </div>
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mt-3 mb-0" role="alert">
                {!! session('success') !!}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show mt-3 mb-0" role="alert">
                {!! session('error') !!}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    </div>

    <!-- Filters -->
    <div class="card-clean mb-4">
        <div class="card-header-clean">
            <div class="section-title"><i class="bi bi-funnel me-2"></i>Bộ lọc</div>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.public-library.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Tìm kiếm</label>
                    <input type="text" name="search" class="form-control" placeholder="Tên đề tài, sinh viên..."
                        value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Năm học</label>
                    <select name="year" class="form-select">
                        <option value="">Tất cả</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label">Điểm tối thiểu</label>
                    <input type="number" name="min_grade" class="form-control" min="0" max="10" step="0.1" placeholder="7.0"
                        value="{{ request('min_grade') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">&nbsp;</label>
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary-clean">
                            <i class="bi bi-search me-1"></i>Tìm kiếm
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card text-center">
                <div class="h4 fw-bold mb-1 text-primary">{{ $publicProjects->total() }}</div>
                <div class="text-muted">Tổng số đồ án</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card text-center">
                <div class="h4 fw-bold mb-1 text-success">{{ $publicProjects->sum('downloads_count') }}</div>
                <div class="text-muted">Lượt tải xuống</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card text-center">
                <div class="h4 fw-bold mb-1 text-info">{{ $publicProjects->sum('views_count') }}</div>
                <div class="text-muted">Lượt xem</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card text-center">
                <div class="h4 fw-bold mb-1 text-warning">{{ number_format($publicProjects->avg('final_grade'), 2) }}</div>
                <div class="text-muted">Điểm TB</div>
            </div>
        </div>
    </div>

    <!-- Projects List -->
    <div class="card-clean">
        <div class="card-header-clean">
            <div class="section-title"><i class="bi bi-list-ul me-2"></i>Danh sách đồ án công khai
                ({{ $publicProjects->total() }})</div>
        </div>
        <div class="card-body p-0">
            @if($publicProjects->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover table-clean mb-0">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Đề tài</th>
                                <th>Sinh viên</th>
                                <th>Năm</th>
                                <th>Điểm</th>
                                <th>Lượt xem</th>
                                <th>Tải xuống</th>
                                <th>Ngày thêm</th>
                                <th class="text-center">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($publicProjects as $project)
                                <tr>
                                    <td>{{ $project->id }}</td>
                                    <strong>{{ Str::limit($project->title, 50) }}</strong>
                                    <br><small class="text-muted">{{ $project->major }} - {{ $project->student_class }}</small>
                                    </td>
                                    <td>{{ $project->student_name }}</td>
                                    <td>{{ $project->year }}</td>
                                    <td>
                                        <span class="badge bg-{{ $project->grade_color }}">
                                            {{ $project->final_grade }}/10
                                        </span>
                                    </td>
                                    <td>{{ $project->views_count }}</td>
                                    <td>{{ $project->downloads_count }}</td>
                                    <td>{{ $project->added_at->format('d/m/Y') }}</td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.public-library.show', $project->id) }}"
                                                class="btn btn-secondary-clean btn-sm" title="Xem chi tiết">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.public-library.edit', $project->id) }}"
                                                class="btn btn-secondary-clean btn-sm" title="Chỉnh sửa">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                            <form method="POST" action="{{ route('admin.public-library.destroy', $project->id) }}"
                                                class="d-inline"
                                                onsubmit="return confirm('Xóa dự án này khỏi thư viện công khai?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-secondary-clean btn-sm" title="Xóa">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="card-footer bg-white">
                    {{ $publicProjects->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="bi bi-inbox text-muted icon-4rem"></i>
                    <p class="text-muted mt-3">Chưa có dự án công khai nào</p>
                </div>
            @endif
        </div>
    </div>

@endsection