@extends('layouts.layout')

@section('title', $project->title . ' - Thư viện Đồ án')

@section('content')

<style>
    body {
        background: #f8f9fa;
    }

    .detail-header {
        background: linear-gradient(135deg, #003087 0%, #0047b3 100%);
        color: white;
        padding: 2rem;
        border-radius: 20px 20px 0 0;
    }

    .detail-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .info-item {
        background: #f8f9fa;
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 1rem;
        border-left: 4px solid #003087;
    }

    .related-card {
        border: none;
        border-radius: 12px;
        transition: all 0.3s ease;
    }

    .related-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }
</style>

<!-- Navbar - SỬ DỤNG COMPONENT CHUNG -->
@include('components.guest-navbar')

<div class="container my-5">
    <!-- Back Button -->
    <div class="mb-4">
        <a href="{{ route('guest.library') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Quay lại thư viện
        </a>
    </div>

    <!-- Main Detail Card -->
    <div class="detail-card">
        <div class="detail-header">
            <div class="row">
                <div class="col-lg-8">
                    <h1 class="h3 fw-bold mb-3">{{ $project->title }}</h1>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <i class="bi bi-person me-2"></i>{{ $project->student_name }}
                        </div>
                        <div class="col-md-6">
                            <i class="bi bi-calendar me-2"></i>{{ $project->year }}
                        </div>
                        <div class="col-md-6">
                            <i class="bi bi-person-video2 me-2"></i>{{ $project->supervisor1_name }}
                        </div>
                        @if($project->supervisor2_name)
                            <div class="col-md-6">
                                <i class="bi bi-person-video3 me-2"></i>{{ $project->supervisor2_name }}
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-lg-4 text-center">
                    <div style="background: rgba(255,255,255,0.2); padding: 1rem; border-radius: 15px;">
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
                <h5 class="fw-bold text-primary mb-3">Mô tả đề tài</h5>
                <p class="lead text-muted">{{ $project->description }}</p>
            </div>
            
            <!-- Info Grid -->
            <div class="row g-3 mb-4">
                @if($project->department)
                    <div class="col-md-6">
                        <div class="info-item">
                            <small class="text-muted">Khoa/Phòng ban</small>
                            <div class="fw-bold">{{ $project->department }}</div>
                        </div>
                    </div>
                @endif
                <div class="col-md-6">
                    <div class="info-item">
                        <small class="text-muted">Lượt xem</small>
                        <div class="fw-bold">{{ $project->views_count }} lượt</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-item">
                        <small class="text-muted">Lượt tải về</small>
                        <div class="fw-bold">{{ $project->downloads_count }} lượt</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-item">
                        <small class="text-muted">Ngày công khai</small>
                        <div class="fw-bold">
                            {{-- FIX: CHECK IF added_at IS DATETIME OBJECT --}}
                            @if($project->added_at)
                                {{ $project->added_at instanceof \Carbon\Carbon ? $project->added_at->format('d/m/Y') : date('d/m/Y', strtotime($project->added_at)) }}
                            @else
                                Chưa rõ
                            @endif
                        </div>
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
                    <a href="{{ route('guest.project.download', $project->id) }}" 
                       class="btn btn-success btn-lg">
                        <i class="bi bi-cloud-download me-2"></i>Tải về đồ án
                    </a>
                </div>
            @else
                <div class="text-center p-4 bg-light rounded-3">
                    <i class="bi bi-file-x text-muted" style="font-size: 3rem;"></i>
                    <p class="text-muted mt-3">Chưa có file tài liệu</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Related Projects -->
    @if($relatedProjects->count() > 0)
        <div class="mt-5">
            <h4 class="fw-bold mb-4">
                <i class="bi bi-collection me-2"></i>Đồ án liên quan
            </h4>
            <div class="row g-3">
                @foreach($relatedProjects as $related)
                    <div class="col-md-6">
                        <div class="card related-card">
                            <div class="card-body">
                                <h6 class="fw-bold text-primary">
                                    <a href="{{ route('guest.project.detail', $related->id) }}" class="text-decoration-none">
                                        {{ Str::limit($related->title, 60) }}
                                    </a>
                                </h6>
                                <small class="text-muted d-block">{{ $related->student_name }} • {{ $related->year }}</small>
                                <span class="badge bg-{{ $related->grade_color }} mt-2">{{ $related->final_grade }}/10</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>

@endsection
