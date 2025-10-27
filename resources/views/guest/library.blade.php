@extends('layouts.layout')

@section('title', 'Thư viện Đồ án Công khai - CSE')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #cce0ff 0%, #e6f0ff 100%);
        min-height: 100vh;
    }

    .navbar {
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .library-header {
        background: linear-gradient(135deg, #003087 0%, #0047b3 100%);
        color: white;
        padding: 3rem 0;
        margin-bottom: 2rem;
    }

    .project-card {
        border: none;
        border-radius: 15px;
        transition: all 0.3s ease;
        overflow: hidden;
        height: 100%;
        background: white;
    }

    .project-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 35px rgba(0,0,0,0.15);
    }

    .grade-badge {
        position: absolute;
        top: 15px;
        right: 15px;
        padding: 8px 12px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.9rem;
        background: white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .filter-card {
        background: white;
        border: none;
        border-radius: 15px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }

    .stats-card {
        background: linear-gradient(135deg, #003087 0%, #0047b3 100%);
        color: white;
        border-radius: 15px;
        padding: 1.5rem;
        text-align: center;
    }

    .footer {
        background: #003087;
        color: white;
        padding: 2rem 0;
        margin-top: 3rem;
    }
</style>

<!-- Navbar - SỬ DỤNG COMPONENT CHUNG -->
@include('components.guest-navbar')

<!-- Header -->
<div class="library-header">
    <div class="container text-center">
        <h1 class="display-4 fw-bold mb-3">
            <i class="bi bi-book me-3"></i>THƯ VIỆN ĐỒ ÁN CÔNG KHAI
        </h1>
        <p class="lead">Tham khảo các đồ án tốt nghiệp xuất sắc của sinh viên Khoa Công nghệ Thông tin</p>
    </div>
</div>

<div class="container mb-5">
    <!-- Statistics -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stats-card">
                <h3 class="mb-0">{{ $stats['total'] }}</h3>
                <small>Tổng đồ án</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3 class="mb-0">{{ $stats['excellent'] }}</h3>
                <small>Điểm xuất sắc (≥9.0)</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3 class="mb-0">{{ $stats['this_year'] }}</h3>
                <small>Đồ án năm nay</small>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <h3 class="mb-0">{{ $stats['downloads'] }}</h3>
                <small>Lượt tải về</small>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card filter-card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" 
                           value="{{ request('search') }}" 
                           placeholder="Tìm theo tên đề tài, sinh viên...">
                </div>
                <div class="col-md-2">
                    <select name="year" class="form-select">
                        <option value="">Tất cả năm</option>
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="min_grade" class="form-select">
                        <option value="">Tất cả điểm</option>
                        <option value="9" {{ request('min_grade') == '9' ? 'selected' : '' }}>≥ 9.0</option>
                        <option value="8" {{ request('min_grade') == '8' ? 'selected' : '' }}>≥ 8.0</option>
                        <option value="7" {{ request('min_grade') == '7' ? 'selected' : '' }}>≥ 7.0</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="sort" class="form-select">
                        <option value="newest">Mới nhất</option>
                        <option value="grade_high" {{ request('sort') == 'grade_high' ? 'selected' : '' }}>Điểm cao</option>
                        <option value="popular" {{ request('sort') == 'popular' ? 'selected' : '' }}>Phổ biến</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> Tìm kiếm
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Projects Grid -->
    @if($projects->count() > 0)
        <div class="row g-4">
            @foreach($projects as $project)
                <div class="col-lg-4 col-md-6">
                    <div class="card project-card shadow">
                        <div class="card-body p-4 position-relative">
                            <!-- Grade Badge -->
                            <div class="grade-badge text-{{ $project->grade_color }}">
                                <i class="bi bi-star-fill me-1"></i>{{ $project->final_grade }}/10
                            </div>
                            
                            <!-- Project Info -->
                            <h5 class="card-title text-primary fw-bold mb-3" style="min-height: 60px;">
                                {{ Str::limit($project->title, 70) }}
                            </h5>
                            
                            <div class="mb-3">
                                <small class="text-muted d-block">
                                    <i class="bi bi-person me-1"></i>{{ $project->student_name }}
                                </small>
                                <small class="text-muted d-block">
                                    <i class="bi bi-person-video2 me-1"></i>{{ $project->supervisor1_name }}
                                </small>
                                <small class="text-muted">
                                    <i class="bi bi-calendar me-1"></i>{{ $project->year }}
                                    @if($project->department)
                                        • {{ $project->department }}
                                    @endif
                                </small>
                            </div>
                            
                            <p class="card-text text-muted small" style="min-height: 60px;">
                                {{ Str::limit($project->description, 120) }}
                            </p>
                            
                            <!-- Stats -->
                            <div class="d-flex justify-content-between text-muted small mb-3">
                                <span><i class="bi bi-eye me-1"></i>{{ $project->views_count }}</span>
                                <span><i class="bi bi-download me-1"></i>{{ $project->downloads_count }}</span>
                            </div>
                            
                            <!-- Actions -->
                            <a href="{{ route('guest.project.detail', $project->id) }}" 
                               class="btn btn-primary w-100">
                                <i class="bi bi-eye me-1"></i>Xem chi tiết
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-5">
            {{ $projects->appends(request()->query())->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
            <h4 class="mt-3 text-muted">Không tìm thấy đồ án nào</h4>
            <p class="text-muted">Thử thay đổi từ khóa tìm kiếm hoặc bộ lọc</p>
        </div>
    @endif
</div>

<!-- Footer -->
<div class="footer">
    <div class="container text-center">
        <p class="mb-2"><strong>Khoa Công nghệ Thông tin - Trường Đại học ABC</strong></p>
        <p class="small mb-0">Địa chỉ: 123 Đường ABC, Quận XYZ, TP.HCM | Email: cse@university.edu.vn | SĐT: 028-1234-5678</p>
    </div>
</div>

@endsection
