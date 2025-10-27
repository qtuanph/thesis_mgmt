@extends('layouts.admin_dashboard')

@section('page-title', 'Quản lý Thư viện Công khai - Admin')
@section('nav-public-library', 'active')

@section('dashboard-content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="display-6 fw-bold text-danger">
        <i class="bi bi-globe me-3"></i>Thư viện Công khai
    </h1>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {!! session('success') !!}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        {!! session('error') !!}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Filters -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-body p-4">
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
                <input type="number" name="min_grade" class="form-control" min="0" max="10" step="0.1" 
                       placeholder="7.0" value="{{ request('min_grade') }}">
            </div>
            
            <div class="col-md-3">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">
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
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-body text-center">
                <h3 class="text-primary">{{ $publicProjects->total() }}</h3>
                <p class="text-muted mb-0">Tổng số dự án</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-body text-center">
                <h3 class="text-success">{{ $publicProjects->sum('downloads_count') }}</h3>
                <p class="text-muted mb-0">Lượt tải xuống</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-body text-center">
                <h3 class="text-info">{{ $publicProjects->sum('views_count') }}</h3>
                <p class="text-muted mb-0">Lượt xem</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm" style="border-radius: 15px;">
            <div class="card-body text-center">
                <h3 class="text-warning">{{ number_format($publicProjects->avg('final_grade'), 2) }}</h3>
                <p class="text-muted mb-0">Điểm TB</p>
            </div>
        </div>
    </div>
</div>

<!-- Projects List -->
<div class="card border-0 shadow-sm" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-list-ul me-2"></i>Danh sách dự án công khai ({{ $publicProjects->total() }})
        </h5>
    </div>
    <div class="card-body p-0">
        @if($publicProjects->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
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
                                <td>
                                    <strong>{{ Str::limit($project->title, 50) }}</strong>
                                    <br><small class="text-muted">{{ $project->department }}</small>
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
                                           class="btn btn-sm btn-info" title="Xem chi tiết">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="{{ route('admin.public-library.edit', $project->id) }}" 
                                           class="btn btn-sm btn-warning" title="Chỉnh sửa">
                                            <i class="bi bi-pencil"></i>
                                        </a>
                                        <form method="POST" action="{{ route('admin.public-library.destroy', $project->id) }}" 
                                              class="d-inline" onsubmit="return confirm('Xóa dự án này khỏi thư viện công khai?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Xóa">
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
                <i class="bi bi-inbox display-1 text-muted"></i>
                <p class="text-muted mt-3">Chưa có dự án công khai nào</p>
            </div>
        @endif
    </div>
</div>

@endsection
