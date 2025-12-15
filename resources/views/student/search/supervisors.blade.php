@extends('layouts.student_layout')

@section('page-title', 'Tìm kiếm giảng viên - Sinh viên')
@section('nav-supervisors', 'active')

@section('dashboard-content')

<div class="page-header">
    <h1><i class="bi bi-person-video2 me-2"></i>Tìm kiếm giảng viên</h1>
    <p class="text-muted mb-0">Tìm hiểu thông tin và kinh nghiệm của các giảng viên</p>
    <hr>
</div>

<!-- Search & Filters -->
<div class="card-clean mb-4">
    <div class="card-header-clean">
        <i class="bi bi-funnel me-2"></i>Bộ lọc
    </div>
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-5">
                <input type="text" name="q" class="form-control" 
                       value="{{ request('q') }}" 
                       placeholder="Tìm theo tên giảng viên...">
            </div>
            <div class="col-md-4">
                <select name="department" class="form-select">
                    <option value="">Tất cả khoa/phòng ban</option>
                    @foreach($departments as $dept)
                        <option value="{{ $dept }}" {{ request('department') == $dept ? 'selected' : '' }}>
                            {{ $dept }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary-clean flex-fill">
                        <i class="bi bi-search"></i> Tìm
                    </button>
                    <a href="{{ route('student.search.supervisors') }}" class="btn btn-secondary-clean">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Results -->
@if($supervisors->count() > 0)
    <div class="row g-4">
        @foreach($supervisors as $supervisor)
            @php
                $allProjects = $supervisor->getAllSupervisedProjectsAttribute();
                $totalProjects = $allProjects->count();
                $completedProjects = $allProjects->where('status', 'completed')->count();
                $avgGrade = $allProjects->whereNotNull('final_grade')->avg('final_grade');
            @endphp
            
            <div class="col-md-6 col-lg-4">
                <div class="card-clean h-100">
                    <div class="card-body p-4 text-center">
                        <i class="bi bi-person-fill text-primary icon-3rem d-block mb-2"></i>
                        
                        <h6 class="fw-bold mb-2">{{ $supervisor->display_name ?? $supervisor->username }}</h6>
                        <p class="text-muted small mb-3">{{ $supervisor->department ?? 'Khoa Công nghệ thông tin' }}</p>
                        
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <div class="bg-light rounded p-2">
                                    <div class="fw-bold text-primary">{{ $totalProjects }}</div>
                                    <div class="small text-muted">Đồ án</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="bg-light rounded p-2">
                                    <div class="fw-bold text-success">{{ $completedProjects }}</div>
                                    <div class="small text-muted">Hoàn thành</div>
                                </div>
                            </div>
                        </div>
                        
                        @if($avgGrade)
                            <div class="mb-3">
                                <span class="badge bg-warning text-dark">
                                    Điểm TB: {{ number_format($avgGrade, 1) }}
                                </span>
                            </div>
                        @endif
                        
                        <a href="{{ route('student.search.supervisor-detail', $supervisor->id) }}" 
                           class="btn btn-secondary-clean btn-sm w-100">
                            <i class="bi bi-eye me-1"></i> Xem chi tiết
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    
    <div class="mt-4">
        {{ $supervisors->links() }}
    </div>
@else
    <div class="text-center py-5">
        <i class="bi bi-person-x text-muted icon-3rem"></i>
        <h5 class="mt-3 text-muted">Không tìm thấy giảng viên nào</h5>
        <p class="text-muted">Thử thay đổi từ khóa tìm kiếm</p>
    </div>
@endif

@endsection
