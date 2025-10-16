@extends('layouts.student_dashboard')

@section('page-title', 'Chi tiết đồ án')
@section('nav-topics', 'active')

@section('dashboard-content')

<style>
    .detail-card {
        border: none;
        border-radius: 20px;
        overflow: hidden;
    }
    
    .detail-header {
        background: linear-gradient(135deg, #003087 0%, #0047b3 100%);
        padding: 2rem;
        color: white;
    }
    
    .grade-display {
        background: rgba(255,255,255,0.2);
        padding: 1rem;
        border-radius: 15px;
        text-align: center;
    }
    
    .info-item {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 10px;
        border-left: 4px solid #003087;
    }
</style>

<!-- Back Button -->
<div class="mb-4">
    <a href="{{ route('student.search.topics') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
    </a>
</div>

<!-- Main Project Detail -->
<div class="card detail-card shadow-lg mb-4">
    <div class="detail-header">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="h3 fw-bold mb-3">{{ $project->title }}</h1>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div><i class="bi bi-person me-2"></i><strong>Sinh viên:</strong> {{ $project->student_name }}</div>
                    </div>
                    <div class="col-md-6">
                        <div><i class="bi bi-calendar me-2"></i><strong>Năm:</strong> {{ $project->year }}</div>
                    </div>
                    <div class="col-md-6">
                        <div><i class="bi bi-person-video2 me-2"></i><strong>GVHD 1:</strong> {{ $project->supervisor1_name }}</div>
                    </div>
                    @if($project->supervisor2_name)
                        <div class="col-md-6">
                            <div><i class="bi bi-person-video3 me-2"></i><strong>GVHD 2:</strong> {{ $project->supervisor2_name }}</div>
                        </div>
                    @endif
                </div>
            </div>
            <div class="col-lg-4 text-center">
                <div class="grade-display">
                    <div class="display-4 fw-bold">{{ $project->final_grade }}</div>
                    <div class="h6">/ 10 điểm</div>
                    <div class="small">{{ $project->grade_description }}</div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="card-body p-4">
        <!-- Description -->
        <div class="mb-4">
            <h5 class="fw-bold text-primary mb-3">
                <i class="bi bi-file-text me-2"></i>Mô tả đề tài
            </h5>
            <p class="lead text-muted" style="line-height: 1.8;">
                {{ $project->description }}
            </p>
        </div>
        
        <!-- Project Info -->
        <div class="row g-3 mb-4">
            @if($project->department)
                <div class="col-md-6">
                    <div class="info-item">
                        <div class="small text-muted">KHOA/PHÒNG BAN</div>
                        <div class="fw-bold">{{ $project->department }}</div>
                    </div>
                </div>
            @endif
            <div class="col-md-6">
                <div class="info-item">
                    <div class="small text-muted">LƯỢT XEM</div>
                    <div class="fw-bold">{{ $project->views_count }} lượt</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-item">
                    <div class="small text-muted">LƯỢT TẢI VỀ</div>
                    <div class="fw-bold">{{ $project->downloads_count }} lượt</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="info-item">
                    <div class="small text-muted">NGÀY THÊM VÀO THƯ VIỆN</div>
                    <div class="fw-bold">{{ $project->added_at->format('d/m/Y') }}</div>
                </div>
            </div>
        </div>
        
        <!-- Download Section -->
        @if($project->file_path)
            <div class="text-center p-4 bg-light rounded-3">
                <h5 class="text-primary mb-3">
                    <i class="bi bi-download me-2"></i>Tải về tài liệu
                </h5>
                <p class="text-muted mb-3">Tài liệu đồ án hoàn chỉnh của sinh viên</p>
                <a href="{{ route('student.search.download', $project->id) }}" 
                   class="btn btn-success btn-lg">
                    <i class="bi bi-cloud-download me-2"></i>Tải về đồ án
                </a>
                <div class="small text-muted mt-2">
                    File sẽ được tải về với tên: {{ $project->student_name }}_{{ Str::slug($project->title) }}.zip
                </div>
            </div>
        @else
            <div class="text-center p-4 bg-light rounded-3">
                <i class="bi bi-file-x text-muted" style="font-size: 3rem;"></i>
                <h5 class="text-muted mt-3">Chưa có file tài liệu</h5>
                <p class="text-muted">File đồ án chưa được upload hoặc đã bị xóa</p>
            </div>
        @endif
    </div>
</div>

<!-- Related Projects -->
@if($relatedProjects->count() > 0)
    <div class="card border-0 shadow-sm" style="border-radius: 15px;">
        <div class="card-header bg-light">
            <h5 class="mb-0">
                <i class="bi bi-collection me-2 text-primary"></i>Đồ án liên quan
            </h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach($relatedProjects as $related)
                    <div class="col-md-6">
                        <div class="card border-0 bg-light">
                            <div class="card-body p-3">
                                <h6 class="fw-bold text-primary mb-2">
                                    <a href="{{ route('student.search.topic-detail', $related->id) }}" 
                                       class="text-decoration-none">
                                        {{ Str::limit($related->title, 50) }}
                                    </a>
                                </h6>
                                <div class="small text-muted">
                                    <div>{{ $related->student_name }} • {{ $related->year }}</div>
                                    <div>{{ $related->supervisor1_name }}</div>
                                    <span class="badge bg-{{ $related->grade_color }} mt-1">
                                        {{ $related->final_grade }}/10
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif

@endsection
