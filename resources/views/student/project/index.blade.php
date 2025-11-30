@extends('layouts.student_layout')

@section('page-title', 'Đồ án của tôi - Sinh viên')
@section('nav-project', 'active')

@section('dashboard-content')

<div class="page-header">
    <h1><i class="bi bi-diagram-3 me-2"></i>Đồ án của tôi</h1>
    <p class="text-muted mb-0">Theo dõi tiến độ và thông tin đồ án tốt nghiệp của bạn</p>
    <div class="page-actions">
        <a href="{{ route('student.submissions.index') }}" class="btn btn-primary-clean">
            <i class="bi bi-upload me-1"></i> Quản lý nộp bài
        </a>
        <a href="{{ route('student.supervisors.index') }}" class="btn btn-secondary-clean">
            <i class="bi bi-person-video2 me-1"></i> Liên hệ GVHD
        </a>
    </div>
    @if(count($projectStats['missing_submissions']) > 0)
        <span class="badge badge-simple bg-warning mt-2">
            <i class="bi bi-exclamation-triangle me-1"></i>
            Thiếu {{ count($projectStats['missing_submissions']) }} bài nộp
        </span>
    @endif
    <hr>
    
</div>

<!-- Project Overview -->
<div class="card-clean mb-4">
    <div class="card-header-clean">
        <i class="bi bi-info-circle me-2"></i>Thông tin tổng quan dự án
    </div>
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-8">
                <h5 class="mb-3">{{ $project->title }}</h5>
                
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <label class="form-label small text-muted fw-bold">MÃ DỰ ÁN</label>
                        <div class="p-2 bg-light rounded">
                            <code class="text-primary">{{ $project->code }}</code>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small text-muted fw-bold">TRẠNG THÁI</label>
                        <div class="p-2 bg-light rounded">
                            <span class="badge bg-primary">{{ ucfirst($project->status) }}</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small text-muted fw-bold">ĐỢT ĐỒ ÁN</label>
                        <div class="p-2 bg-light rounded">
                            {{ $project->batch->name ?? 'Chưa xác định' }}
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small text-muted fw-bold">HỌC KỲ</label>
                        <div class="p-2 bg-light rounded">
                            {{ $project->batch->semester->name ?? 'Chưa xác định' }}
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small text-muted fw-bold">MÔ TẢ ĐỀ TÀI</label>
                    <div class="p-3 bg-light rounded">
                        {{ $project->description }}
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label small text-muted fw-bold">GIẢNG VIÊN HƯỚNG DẪN</label>
                    <div class="p-3 bg-light rounded">
                        @if($project->supervisor1)
                            <div class="mb-2">
                                <i class="bi bi-person-check me-2 text-success"></i>
                                <strong>GVHD 1:</strong> {{ $project->supervisor1->display_name ?? $project->supervisor1->username }}
                                @if($project->supervisor1->email)
                                    <br><small class="text-muted ms-4">📧 {{ $project->supervisor1->email }}</small>
                                @endif
                            </div>
                        @endif
                        
                        @if($project->supervisor2)
                            <div>
                                <i class="bi bi-person-check me-2 text-info"></i>
                                <strong>GVHD 2:</strong> {{ $project->supervisor2->display_name ?? $project->supervisor2->username }}
                                @if($project->supervisor2->email)
                                    <br><small class="text-muted ms-4">📧 {{ $project->supervisor2->email }}</small>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <!-- Grade Display -->
                @if($project->final_grade !== null)
                    <div class="text-center p-3 bg-light rounded-3 mb-4">
                        <div class="h2 fw-bold text-success mb-1">{{ number_format($project->final_grade, 1) }}</div>
                        <div class="small text-muted mb-2">{{ number_format($project->final_grade, 2) }}/10 • Đã chấm điểm</div>
                        @if($project->final_grade >= 5.0)
                            <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>Đạt yêu cầu</span>
                        @else
                            <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>Chưa đạt</span>
                        @endif
                    </div>
                @else
                    <div class="text-center p-3 bg-light rounded-3 mb-4">
                        <div class="h2 text-warning mb-1"><i class="bi bi-hourglass-split"></i></div>
                        <div class="small text-muted">Chưa chấm điểm • Tiến độ {{ $projectStats['completion_rate'] }}%</div>
                    </div>
                @endif

                <!-- Project Statistics -->
                <div class="row g-3">
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="stat-value">{{ $projectStats['total_submissions'] }}</div>
                            <div class="stat-label">Bài đã nộp</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card">
                            <div class="stat-value">{{ $projectStats['completion_rate'] }}%</div>
                            <div class="stat-label">Hoàn thành</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Timeline -->
@if($milestones->count() > 0)
<div class="card-clean mb-4">
    <div class="card-header-clean">
        <i class="bi bi-clock-history me-2"></i>Lộ trình thực hiện
    </div>
    <div class="card-body">
        <div class="row">
            @foreach($milestones->take(6) as $milestone)
                <div class="col-md-4 mb-3">
                    <div class="card-clean h-100">
                        <div class="card-body p-3 text-center">
                            <h6 class="mb-1">{{ $milestone->name }}</h6>
                            <p class="small text-muted mb-2 text-prewrap">{{ $milestone->description }}</p>
                            <small class="text-muted">
                                {{ \Carbon\Carbon::parse($milestone->start_date)->format('d/m') }} - 
                                {{ \Carbon\Carbon::parse($milestone->end_date)->format('d/m/Y') }}
                            </small>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@endsection
