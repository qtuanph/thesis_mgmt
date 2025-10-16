@extends('layouts.student_dashboard')

@section('page-title', 'Chi tiết bài nộp - Sinh viên')
@section('nav-submissions', 'active')

@section('dashboard-content')

<div class="text-center mb-4">
    <h1 class="display-6 fw-bold" style="color: #003087;">
        <i class="bi bi-file-earmark-text me-3"></i>CHI TIẾT BÀI NỘP
    </h1>
    <p class="lead text-muted">Xem thông tin chi tiết và phản hồi từ giảng viên</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Back Button -->
<div class="mb-4">
    <a href="{{ route('student.submissions.index') }}" class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-2"></i>Quay lại danh sách
    </a>
</div>

<!-- Submission Details -->
<div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
    <div class="card-header" style="background: linear-gradient(135deg, #003087 0%, #0047b3 100%); border-radius: 15px 15px 0 0;">
        <h5 class="card-title text-white mb-0">
            <i class="bi bi-info-circle me-2"></i>Thông tin bài nộp
        </h5>
    </div>
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-8">
                <h4 class="text-primary mb-3">{{ $submission->title }}</h4>
                
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <label class="form-label small text-muted fw-bold">MILESTONE</label>
                        <div class="p-2 bg-light rounded">
                            <span class="badge bg-info">{{ $submission->milestone->name }}</span>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small text-muted fw-bold">NGÀY NỘP</label>
                        <div class="p-2 bg-light rounded">
                            {{ $submission->submitted_at->format('d/m/Y H:i') }}
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small text-muted fw-bold">TRẠNG THÁI</label>
                        <div class="p-2 bg-light rounded">
                            @if($submission->grade !== null)
                                <span class="badge bg-success">Đã chấm điểm</span>
                            @else
                                <span class="badge bg-warning">Chờ chấm điểm</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small text-muted fw-bold">FILE</label>
                        <div class="p-2 bg-light rounded">
                            <a href="{{ route('student.submissions.download', $submission->id) }}" 
                               class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-download me-1"></i>{{ $submission->file_name }}
                            </a>
                        </div>
                    </div>
                </div>

                @if($submission->description)
                    <div class="mb-4">
                        <label class="form-label small text-muted fw-bold">MÔ TẢ</label>
                        <div class="p-3 bg-light rounded">
                            {{ $submission->description }}
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-md-4 text-center">
                @if($submission->grade !== null)
                    <div class="bg-success bg-opacity-10 rounded-3 p-3 mb-3">
                        <div class="display-4 fw-bold text-success">{{ $submission->grade }}</div>
                        <div class="h6 text-success">/ 10 điểm</div>
                    </div>
                @else
                    <div class="bg-warning bg-opacity-10 rounded-3 p-3 mb-3">
                        <i class="bi bi-clock text-warning" style="font-size: 3rem;"></i>
                        <div class="h6 text-warning mt-2">Chờ chấm điểm</div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Feedback Section - FIX: PROPER IF-ELSE STRUCTURE -->
@if($submission->feedback)
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
        <div class="card-header" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); border-radius: 15px 15px 0 0;">
            <h5 class="card-title text-white mb-0">
                <i class="bi bi-chat-text me-2"></i>Phản hồi từ giảng viên
            </h5>
        </div>
        <div class="card-body">
            <div class="p-3 bg-light rounded-3">
                <p class="mb-0">{!! nl2br(e($submission->feedback)) !!}</p>
            </div>
        </div>
    </div>
@else
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 15px;">
        <div class="card-header" style="background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%); border-radius: 15px 15px 0 0;">
            <h5 class="card-title text-dark mb-0">
                <i class="bi bi-clock me-2"></i>Chờ phản hồi
            </h5>
        </div>
        <div class="card-body text-center py-4">
            <i class="bi bi-hourglass-split text-muted" style="font-size: 2rem;"></i>
            <h6 class="mt-3 text-muted">Chưa có phản hồi</h6>
            <p class="text-muted small mb-0">Giảng viên sẽ kiểm tra và phản hồi trong thời gian sớm nhất</p>
        </div>
    </div>
@endif

@endsection
