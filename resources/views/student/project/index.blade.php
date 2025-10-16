@extends('layouts.student_dashboard')

@section('page-title', 'Đồ án của tôi - Sinh viên')
@section('nav-project', 'active')

@section('dashboard-content')

<div class="text-center mb-4">
    <h1 class="display-6 fw-bold" style="color: #003087;">
        <i class="bi bi-diagram-3 me-3"></i>ĐỒ ÁN CỦA TÔI
    </h1>
    <p class="lead text-muted">Theo dõi chi tiết tiến độ và thông tin dự án tốt nghiệp</p>
</div>

<!-- Project Overview Card -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #003087 0%, #0047b3 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-info-circle me-2"></i>Thông tin tổng quan dự án
        </h5>
    </div>
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-8">
                <h4 class="text-primary mb-3">{{ $project->title }}</h4>
                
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
                            <span class="badge bg-primary fs-6">
                                {{ ucfirst($project->status) }}
                            </span>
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
                    <div class="text-center p-4 bg-light rounded-3 mb-4">
                        <div class="display-4 fw-bold text-success mb-2">
                            {{ number_format($project->final_grade, 1) }}
                        </div>
                        <div class="h5 mb-2">{{ number_format($project->final_grade, 2) }}/10</div>
                        <div class="small text-muted mb-3">Đã chấm điểm</div>
                        
                        @if($project->final_grade >= 5.0)
                            <div class="badge bg-success fs-6">
                                <i class="bi bi-check-circle me-1"></i>ĐẠT YÊU CẦU
                            </div>
                        @else
                            <div class="badge bg-danger fs-6">
                                <i class="bi bi-x-circle me-1"></i>CHƯA ĐẠT
                            </div>
                        @endif
                    </div>
                @else
                    <div class="text-center p-4 bg-warning bg-opacity-10 rounded-3 mb-4">
                        <div class="display-4 text-warning mb-2">
                            <i class="bi bi-hourglass-split"></i>
                        </div>
                        <div class="h6 text-warning">Chưa chấm điểm</div>
                        <div class="small text-muted">Tiến độ: {{ $projectStats['completion_rate'] }}%</div>
                    </div>
                @endif

                <!-- Project Statistics -->
                <div class="row g-2">
                    <div class="col-6">
                        <div class="bg-primary bg-opacity-10 rounded p-3 text-center">
                            <div class="fw-bold text-primary">{{ $projectStats['total_submissions'] }}</div>
                            <small class="text-muted">Bài đã nộp</small>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="bg-success bg-opacity-10 rounded p-3 text-center">
                            <div class="fw-bold text-success">{{ $projectStats['completion_rate'] }}%</div>
                            <small class="text-muted">Hoàn thành</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="border-top pt-3 mt-4">
            <div class="d-flex gap-2 flex-wrap">
                @if($project->status === 'draft')
                    <a href="{{ route('student.project.edit') }}" class="btn btn-warning btn-sm">
                        <i class="bi bi-pencil me-1"></i>Chỉnh sửa thông tin
                    </a>
                @endif
                
                <a href="{{ route('student.submissions.index') }}" class="btn btn-primary btn-sm">
                    <i class="bi bi-upload me-1"></i>Quản lý nộp bài
                </a>
                
                <a href="{{ route('student.supervisors.index') }}" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-person-video2 me-1"></i>Liên hệ GVHD
                </a>
                
                @if(count($projectStats['missing_submissions']) > 0)
                    <span class="badge bg-warning align-self-center">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        Thiếu {{ count($projectStats['missing_submissions']) }} bài nộp
                    </span>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Timeline -->
@if($milestones->count() > 0)
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #003087 0%, #0047b3 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-clock-history me-2"></i>Lộ trình thực hiện
        </h5>
    </div>
    <div class="card-body">
        <div class="row">
            @foreach($milestones->take(6) as $milestone)
                <div class="col-md-4 mb-3">
                    <div class="card border-info">
                        <div class="card-body text-center p-3">
                            <h6 class="card-title">{{ $milestone->name }}</h6>
                            <p class="card-text small">{{ $milestone->description }}</p>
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
