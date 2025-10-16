@extends('layouts.student_dashboard')

@section('page-title', 'Tìm kiếm giảng viên - Sinh viên')
@section('nav-supervisors', 'active')

@section('dashboard-content')

<div class="text-center mb-4">
    <h1 class="display-6 fw-bold" style="color: #003087;">
        <i class="bi bi-person-video2 me-3"></i>TÌM KIẾM GIẢNG VIÊN
    </h1>
    <p class="lead text-muted">Tìm hiểu thông tin và kinh nghiệm của các giảng viên</p>
</div>

<!-- Search & Filters -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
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
                    <button type="submit" class="btn btn-primary flex-fill">
                        <i class="bi bi-search"></i> Tìm
                    </button>
                    <a href="{{ route('student.search.supervisors') }}" class="btn btn-outline-secondary">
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
                <div class="card border-0 shadow-sm h-100" style="border-radius: 15px;">
                    <div class="card-body p-4 text-center">
                        <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center text-white mx-auto mb-3" 
                             style="width: 60px; height: 60px; font-size: 1.5rem; font-weight: bold;">
                            {{ strtoupper(substr($supervisor->display_name ?? $supervisor->username, 0, 1)) }}
                        </div>
                        
                        <h6 class="fw-bold mb-2">{{ $supervisor->display_name ?? $supervisor->username }}</h6>
                        <p class="text-muted small mb-3">{{ $supervisor->department ?? 'Khoa Công nghệ thông tin' }}</p>
                        
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <div class="bg-light rounded p-2">
                                    <div class="fw-bold text-primary">{{ $totalProjects }}</div>
                                    <div class="small text-muted">Dự án</div>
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
                           class="btn btn-outline-primary btn-sm w-100">
                            <i class="bi bi-eye me-1"></i>Xem chi tiết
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
        <i class="bi bi-person-x text-muted" style="font-size: 3rem;"></i>
        <h5 class="mt-3 text-muted">Không tìm thấy giảng viên nào</h5>
        <p class="text-muted">Thử thay đổi từ khóa tìm kiếm</p>
    </div>
@endif

@endsection
