@extends('layouts.student_layout')

@section('page-title', 'Chi tiết bài nộp - Sinh viên')
@section('nav-submissions', 'active')

@section('dashboard-content')

<div class="page-header">
    <h1><i class="bi bi-file-earmark-text me-2"></i>Chi tiết bài nộp</h1>
    <p class="text-muted mb-0">Xem thông tin chi tiết và phản hồi từ giảng viên</p>
    <div class="page-actions">
        <a href="{{ route('student.submissions.index') }}" class="btn btn-secondary-clean">
            <i class="bi bi-arrow-left me-1"></i> Quay lại danh sách
        </a>
    </div>
    <hr>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Submission Details -->
<div class="card-clean mb-4">
    <div class="card-header-clean">
        <i class="bi bi-info-circle me-2"></i>Thông tin bài nộp
    </div>
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-8">
                <h5 class="mb-3">{{ $submission->title }}</h5>
                
                <div class="row g-3 mb-4">
                    <div class="col-sm-6">
                        <label class="form-label small text-muted fw-bold">MILESTONE</label>
                        <div class="p-2 bg-light rounded">
                            <span class="badge-simple bg-info">{{ $submission->milestone->name }}</span>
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
                            @if($submission->feedback)
                                <span class="badge bg-success">Đã phản hồi</span>
                            @else
                                <span class="badge bg-warning">Chờ phản hồi</span>
                            @endif
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small text-muted fw-bold">FILE</label>
                        <div class="p-2 bg-light rounded">
                            <a href="{{ route('student.submissions.download', $submission->id) }}" 
                               class="btn btn-secondary-clean btn-sm">
                                <i class="bi bi-download me-1"></i> {{ $submission->file_name }}
                            </a>
                        </div>
                    </div>
                </div>

                @if($submission->description)
                    <div class="mb-4">
                        <label class="form-label small text-muted fw-bold">MÔ TẢ</label>
                        <div class="p-3 bg-light rounded text-prewrap">
                            {{ $submission->description }}
                        </div>
                    </div>
                @endif
            </div>

            <div class="col-md-4 text-center">
                @php $project = $submission->project; @endphp
                <div class="p-3 bg-light rounded-3 mb-3">
                    @if($project && $project->final_grade !== null)
                        <div class="h1 fw-bold text-{{ $project->grade_color }}">{{ number_format($project->final_grade, 2) }}</div>
                        <div class="small text-muted">Điểm đồ án / 10</div>
                        <div class="small text-muted mt-1">{{ $project->grade_description }}</div>
                    @else
                        <div class="h1 text-secondary"><i class="bi bi-file-earmark-text"></i></div>
                        <div class="small text-muted mt-1">Chưa có điểm đồ án</div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Feedback Section - FIX: PROPER IF-ELSE STRUCTURE -->
@if($submission->feedback)
    <div class="card-clean mb-4">
        <div class="card-header-clean">
            <i class="bi bi-chat-text me-2"></i>Phản hồi từ giảng viên
        </div>
        <div class="card-body">
            <div class="p-3 bg-light rounded-3 text-prewrap">
                <p class="mb-0">{!! nl2br(e($submission->feedback)) !!}</p>
            </div>
        </div>
    </div>
@else
    <div class="card-clean mb-4">
        <div class="card-header-clean">
            <i class="bi bi-clock me-2"></i>Chờ phản hồi
        </div>
        <div class="card-body text-center py-4">
            <i class="bi bi-hourglass-split text-muted icon-2rem"></i>
            <h6 class="mt-3 text-muted">Chưa có phản hồi</h6>
            <p class="text-muted small mb-0">Giảng viên sẽ kiểm tra và phản hồi trong thời gian sớm nhất</p>
        </div>
    </div>
@endif

@endsection
