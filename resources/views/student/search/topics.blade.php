@extends('layouts.student_dashboard')

@section('page-title', 'Tìm kiếm đồ án công khai')
@section('nav-topics', 'active')

@section('dashboard-content')

<style>
    .project-card {
        border: none;
        border-radius: 15px;
        transition: all 0.3s ease;
        overflow: hidden;
        height: 100%;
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
    }
    
    .filter-card {
        background: linear-gradient(135deg, #f8f9ff 0%, #e6f0ff 100%);
        border: none;
        border-radius: 15px;
    }
</style>

<div class="text-center mb-4">
    <h1 class="display-6 fw-bold" style="color: #003087;">
        <i class="bi bi-search me-3"></i>THƯ VIỆN ĐỒ ÁN CÔNG KHAI
    </h1>
    <p class="lead text-muted">Tìm kiếm và tham khảo các đồ án tốt nghiệp xuất sắc</p>
</div>

<!-- Filters -->
<div class="card filter-card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" 
                       value="{{ request('search') }}" 
                       placeholder="Tìm kiếm đề tài, sinh viên, GVHD...">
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
                    <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Mới nhất</option>
                    <option value="grade_high" {{ request('sort') == 'grade_high' ? 'selected' : '' }}>Điểm cao</option>
                    <option value="title" {{ request('sort') == 'title' ? 'selected' : '' }}>Tên đề tài</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="bi bi-search"></i> Tìm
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
                <div class="card project-card shadow-sm">
                    <div class="card-body p-4 position-relative">
                        <!-- Grade Badge -->
                        <div class="grade-badge bg-{{ $project->grade_color }} text-white">
                            {{ $project->final_grade }}/10
                        </div>
                        
                        <!-- Project Info -->
                        <h5 class="card-title text-primary fw-bold mb-3" style="line-height: 1.3; min-height: 60px;">
                            {{ Str::limit($project->title, 60) }}
                        </h5>
                        
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="bi bi-person me-1"></i>{{ $project->student_name }}
                            </small><br>
                            <small class="text-muted">
                                <i class="bi bi-person-video2 me-1"></i>{{ $project->supervisor1_name }}
                                @if($project->supervisor2_name)
                                    , {{ $project->supervisor2_name }}
                                @endif
                            </small><br>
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
                        <div class="d-flex justify-content-between align-items-center text-muted small mb-3">
                            <span><i class="bi bi-eye me-1"></i>{{ $project->views_count }} lượt xem</span>
                            <span><i class="bi bi-download me-1"></i>{{ $project->downloads_count }} tải về</span>
                        </div>
                        
                        <!-- Actions -->
                        <div class="d-flex gap-2">
                            <a href="{{ route('student.search.topic-detail', $project->id) }}" 
                               class="btn btn-outline-primary btn-sm flex-fill">
                                <i class="bi bi-eye me-1"></i>Xem chi tiết
                            </a>
                            @if($project->file_path)
                                <a href="{{ route('student.search.download', $project->id) }}" 
                                   class="btn btn-success btn-sm">
                                    <i class="bi bi-download"></i>
                                </a>
                            @endif
                        </div>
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
    <!-- Empty State -->
    <div class="text-center py-5">
        <i class="bi bi-search text-muted" style="font-size: 4rem;"></i>
        <h4 class="mt-3 text-muted">Không tìm thấy đồ án nào</h4>
        <p class="text-muted">Thử thay đổi từ khóa tìm kiếm hoặc bộ lọc</p>
        <a href="{{ route('student.search.topics') }}" class="btn btn-primary">
            <i class="bi bi-arrow-left me-2"></i>Xem tất cả đồ án
        </a>
    </div>
@endif

@endsection
